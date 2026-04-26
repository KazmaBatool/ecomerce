# Checkout API Quick Reference

## Key Methods

### OrderController::storeFromCart()
**Purpose:** Process cart checkout and create order  
**Route:** `POST /checkout/process` (named: `checkout.store`)  
**Input:**
```php
[
    'customer_name' => 'string|required|min:2|max:150',
    'phone' => 'string|required|regex:/^[0-9\-\+\(\)\s]{7,25}$/',
    'address' => 'string|required|min:10|max:1000',
    'terms' => 'required|accepted',
]
```
**Returns:**
- On success: Redirect to `orders.show` with success message
- On error: Redirect back with error message and preserved cart

**Features:**
- Database transaction with rollback
- Pessimistic locking on products
- Stock validation and reduction
- Cart clearing
- Comprehensive logging

---

### CartController::checkout()
**Purpose:** Display checkout form  
**Route:** `GET /cart/checkout` (named: `cart.checkout`)  
**Returns:** `cart-checkout.blade.php` view with cart and products data

**Validations:**
- Cart not empty
- Products exist in database
- Products are still available

---

### OrderController::update()
**Purpose:** Update order status  
**Route:** `PUT /orders/{order}` (named: `orders.update`)  
**Input:**
```php
[
    'status' => 'required|in:pending,confirmed,shipped,complete,cancelled',
]
```
**Features:**
- Authorization check
- Auto-restores stock if cancelling order
- Transaction-wrapped

---

### OrderController::destroy()
**Purpose:** Delete order and restore stock  
**Route:** `DELETE /orders/{order}` (named: `orders.destroy`)  
**Features:**
- Authorization check
- Restores stock for all order items
- Transaction-wrapped

---

## Key Models

### Order Model
```php
// Attributes
$order->id              // Order ID
$order->user_id         // User who placed order
$order->customer_name   // Delivery name
$order->phone           // Delivery phone
$order->address         // Delivery address
$order->status          // pending|confirmed|shipped|complete|cancelled
$order->created_at      // Order date

// Relationships
$order->user()          // Order owner
$order->items()         // OrderItem collection

// Accessors
$order->total           // Sum of all items (qty * price)
$order->formatted_total // "Rs X,XXX.XX"

// Methods
$order->isCancellable() // Check if can be cancelled
```

### OrderItem Model
```php
// Attributes
$item->id           // Item ID
$item->order_id     // Parent order
$item->product_id   // Product
$item->quantity     // Qty ordered
$item->price        // Price snapshot at order time

// Relationships
$item->order()      // Parent order
$item->product()    // Product details
```

---

## Session Data Structure

### Cart Session
```php
session('cart') // Returns:
[
    'product_id_1' => [
        'id' => 1,
        'name' => 'Product Name',
        'price' => 999.99,
        'image_url' => '/path/to/image.jpg',
        'qty' => 2,
    ],
    'product_id_2' => [
        'id' => 2,
        'name' => 'Another Product',
        'price' => 499.99,
        'image_url' => '/path/to/image.jpg',
        'qty' => 1,
    ],
]

// Total items: sum of all qty values
// Grand total: sum of (price * qty)
```

---

## Common Code Snippets

### Get Order Total (in Blade)
```blade
<h3>Order Total: {{ $order->formatted_total }}</h3>
```

### Redirect to Checkout
```php
return redirect()->route('cart.checkout');
```

### Redirect to Order
```php
return redirect()->route('orders.show', $order->id);
```

### Clear Cart
```php
session()->forget('cart');
```

### Get Cart from Session
```php
$cart = session()->get('cart', []);
```

### Calculate Cart Total (PHP)
```php
$cart = session()->get('cart', []);
$total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
```

---

## Error Handling

### Try-Catch Pattern
```php
try {
    DB::beginTransaction();
    // ... operations
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack();
    Log::error('Error: ' . $e->getMessage());
    return back()->with('error', 'Operation failed');
}
```

### Validation Errors
```php
// In controller
$validated = $request->validate($rules);

// In blade
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

// Get specific error
@error('phone')
    <span class="error">{{ $message }}</span>
@enderror
```

---

## Performance Tips

1. **Use Pessimistic Locking in Transactions**
   ```php
   Product::whereIn('id', $productIds)->lockForUpdate()->get();
   ```

2. **Log Important Operations**
   ```php
   Log::info('Order created', ['order_id' => $order->id]);
   ```

3. **Cache Product Data**
   ```php
   $products = Cache::remember('products', 3600, function() {
       return Product::all();
   });
   ```

4. **Lazy Load Relationships**
   ```php
   $orders = Order::with('items', 'user')->paginate(10);
   ```

---

## Testing Routes

```bash
# Test routes exist
php artisan route:list | grep checkout

# Test transaction rollback
php artisan tinker
> DB::transaction(function() { throw new Exception('test'); })

# Test validation
php artisan make:test CheckoutTest

# Test authorization
php artisan make:test OrderAuthorizationTest
```

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Cart not persisting | Check session driver in `.env` (file/database/redis) |
| Stock not reducing | Check if transaction is committing |
| Authorization failing | Verify OrderPolicy exists and is registered |
| Emails not sending | Check mail configuration in `config/mail.php` |
| Orders not creating | Check fillable fields in Order model |

---

## Database Queries for Debugging

```sql
-- View all orders
SELECT * FROM orders ORDER BY created_at DESC;

-- View order items
SELECT oi.*, p.name, p.stock 
FROM order_items oi 
JOIN products p ON oi.product_id = p.id;

-- View product stock
SELECT id, name, stock FROM products;

-- Check pending orders
SELECT * FROM orders WHERE status = 'pending';

-- Calculate order totals
SELECT o.id, SUM(oi.quantity * oi.price) as total
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id;
```

---

## Security Checklist

- [x] CSRF tokens on all forms
- [x] Input validation on all endpoints
- [x] Authorization checks on order operations
- [x] Transaction safety for atomicity
- [x] Pessimistic locking for race conditions
- [x] Stock validation before order creation
- [x] Proper error handling without exposing sensitive data
- [x] Logging for audit trail
- [x] SQL injection prevention (Eloquent)
- [x] Session security (cart cleared after order)
