?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show($order)
    {
        if (is_numeric($order)) {
            $order = Order::findOrFail($order);
        }
        $this->authorize('view', $order);
        return view('orders.show', compact('order'));
    }

    /**
     * Process cart checkout and create order with multiple items.
     * Uses database transactions for atomicity and error recovery.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeFromCart(Request $request)
    {
        // Validate checkout form data
        $validated = $request->validate([
            'customer_name' => 'required|string|min:2|max:150',
            'phone' => 'required|regex:/^[0-9\-\+\(\)\s]{7,25}$/|string',
            'address' => 'required|string|min:10|max:1000',
            'terms' => 'accepted',
        ], [
            'customer_name.required' => 'Please enter your full name.',
            'customer_name.min' => 'Name must be at least 2 characters.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Please enter a valid phone number (7-25 characters).',
            'address.required' => 'Delivery address is required.',
            'address.min' => 'Address must be at least 10 characters.',
            'terms.accepted' => 'You must accept the terms and conditions to proceed.',
        ]);

        // Get cart from session
        $cart = session()->get('cart', []);

        // Validate cart is not empty
        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty. Please add items before checkout.');
        }

        try {
            // Start database transaction for atomicity
            DB::beginTransaction();

            // Get all products from cart with pessimistic locking to prevent race conditions
            $productIds = array_keys($cart);
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Validate all products still exist
            foreach ($cart as $itemId => $item) {
                if (!isset($products[$itemId])) {
                    throw new \Exception("Product '{$item['name']}' is no longer available in our catalog.");
                }
            }

            // Validate stock availability for each item
            foreach ($cart as $productId => $item) {
                $product = $products[$productId];
                $requestedQty = (int)$item['qty'];

                if ($requestedQty > $product->stock) {
                    throw new \Exception(
                        "Insufficient stock for '{$product->name}'. " .
                        "You requested {$requestedQty}, but only {$product->stock} available."
                    );
                }
            }

            // Create the main order record
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'status' => 'pending',
            ]);

            // Process each cart item: create order items and reduce stock
            foreach ($cart as $productId => $item) {
                $product = $products[$productId];
                $quantity = (int)$item['qty'];

                // Create order item record with current product price
                $order->items()->create([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);

                // Reduce product stock by requested quantity
                $product->decrement('stock', $quantity);

                Log::info('Stock reduced', [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'remaining_stock' => $product->stock - $quantity,
                ]);
            }

            // Commit transaction - all or nothing
            DB::commit();

            // Clear cart session only after successful order creation
            session()->forget('cart');

            // Log successful order
            Log::info('Order placed successfully', [
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'total_items' => count($cart),
            ]);

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully! Your order #' . $order->id . ' is being processed.');

        } catch (\Exception $e) {
            // Transaction automatically rolls back on exception
            DB::rollBack();

            Log::error('Order creation failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'cart_items' => count($cart),
            ]);

            return redirect()
                ->route('cart.checkout')
                ->withInput($request->except('_token'))
                ->with('error', 'Order failed: ' . $e->getMessage());
        }
    }

    /**
     * Process single product checkout (legacy support).
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $rules = [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000',
            'customer_name' => 'required|string|min:2|max:150',
            'phone' => 'required|string|min:7|max:25',
            'address' => 'required|string|min:10|max:1000',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($validated['product_id']);

            if ($validated['quantity'] > $product->stock) {
                throw new \Exception("Requested quantity exceeds available stock.");
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'status' => 'pending',
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $product->price,
            ]);

            $product->decrement('stock', $validated['quantity']);

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Single product order failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('_token'))
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Update order status.
     */
    public function update(Request $request, $order)
    {
        if (is_numeric($order)) {
            $order = Order::findOrFail($order);
        }
        $this->authorize('update', $order);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,complete,cancelled',
        ]);

        try {
            DB::beginTransaction();

            // If cancelling order, restore stock
            if ($validated['status'] === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                    Log::info('Stock restored due to cancellation', [
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                    ]);
                }
            }

            $order->update($validated);
            DB::commit();

            return back()->with('success', 'Order status updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order update failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to update order: ' . $e->getMessage());
        }
    }

    /**
     * Delete order and restore stock.
     */
    public function destroy($order)
    {
        if (is_numeric($order)) {
            $order = Order::findOrFail($order);
        }
        $this->authorize('delete', $order);

        try {
            DB::beginTransaction();

            // Restore stock for each deleted order item
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $order->delete();
            DB::commit();

            return back()->with('success', 'Order deleted successfully and stock has been restored!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order deletion failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }
}
