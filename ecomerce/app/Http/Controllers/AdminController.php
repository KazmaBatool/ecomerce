<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Contact;
use App\Models\Product;
use App\Models\OrderItem;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role != 'admin') {
                return redirect('/dashboard')->with('error', 'Unauthorized access');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_admins' => Admin::count(),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_order_items' => OrderItem::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_messages' => Contact::count(),
        ];

        return view('admin', compact('stats'));
    }

    public function productsData()
    {
        return DataTables::of(Product::query())
            ->addColumn('description', function ($product) {
                return \Illuminate\Support\Str::limit($product->description, 50);
            })
            ->addColumn('price', function ($product) {
                return 'Rs ' . number_format($product->price, 2);
            })
            ->addColumn('actions', function ($product) {
                return '<a href="/products/'.$product->id.'" class="btn btn-sm btn-primary">View</a>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function ordersData()
    {
        return DataTables::of(Order::with(['user', 'items']))
            ->addColumn('customer', function ($order) {
                return $order->user ? $order->user->name : 'Guest';
            })
            ->addColumn('product_name', function ($order) {
                return $order->product_name ?: ($order->items->first() ? $order->items->first()->product->name : 'N/A');
            })
            ->addColumn('items', function ($order) {
                return $order->items->sum('quantity');
            })
            ->addColumn('actions', function ($order) {
                return '<a href="/orders/'.$order->id.'" class="btn btn-sm btn-info">View</a>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function orderItemsData()
    {
        return DataTables::of(OrderItem::with(['order', 'product']))
            ->addColumn('order', function ($item) {
                return $item->order ? '#'.$item->order->id : '-';
            })
            ->addColumn('product', function ($item) {
                return $item->product ? $item->product->name : 'Deleted product';
            })
            ->addColumn('price', function ($item) {
                return 'Rs ' . number_format($item->price, 2);
            })
            ->make(true);
    }

    public function usersData()
    {
        return DataTables::of(User::withCount(['orders', 'contacts'])->where('role', 'user'))
            ->addColumn('joined', function ($user) {
                return $user->created_at->format('Y-m-d');
            })
            ->addColumn('actions', function ($user) {
                return '<a href="#" class="btn btn-sm btn-secondary" disabled>View</a>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function adminsData()
    {
        return DataTables::of(Admin::with('user'))
            ->addColumn('name', function ($admin) {
                return $admin->name;
            })
            ->addColumn('email', function ($admin) {
                return $admin->email;
            })
            ->addColumn('orders_count', function ($admin) {
                return $admin->user ? $admin->user->orders()->count() : 0;
            })
            ->addColumn('joined', function ($admin) {
                return $admin->created_at->format('Y-m-d');
            })
            ->addColumn('actions', function ($admin) {
                return '<span class="badge bg-warning">Admin</span>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function updateOrderStatus(Request $req, $order)
    {
        if (is_numeric($order)) {
            $order = Order::findOrFail($order);
        }
        
        $validated = $req->validate([
            'status' => 'required|in:pending,confirmed,shipped,complete,cancelled',
        ]);

        $order->update($validated);

        return back()->with('success', 'Order status updated successfully!');
    }

    public function deleteOrder($order)
    {
        if (is_numeric($order)) {
            $order = Order::findOrFail($order);
        }
        $order->delete();
        return back()->with('success', 'Order deleted successfully!');
    }

    public function deleteContact($contact)
    {
        if (is_numeric($contact)) {
            $contact = Contact::findOrFail($contact);
        }
        $contact->delete();
        return back()->with('success', 'Message deleted successfully!');
    }

    public function deleteUser($user)
    {
        if (is_numeric($user)) {
            $user = User::findOrFail($user);
        }
        
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Cannot delete your own account!');
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }
}