<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function ensureSeedProducts(): void
    {
        $products = [
            [
                'name' => 'Women Maroon Embroidered Kurta Set',
                'slug' => 'women-maroon-embroidered-kurta-set',
                'description' => 'Festive maroon kurta set with fine thread embroidery and a soft matching dupatta.',
                'price' => 4990.00,
                'stock' => 24,
                'image_url' => 'https://images.unsplash.com/photo-1583391733981-8498401540f5?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'name' => 'Men Sand Linen Shalwar Kameez',
                'slug' => 'men-sand-linen-shalwar-kameez',
                'description' => 'Breathable premium linen outfit tailored for everyday comfort and formal evenings.',
                'price' => 3890.00,
                'stock' => 18,
                'image_url' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'name' => 'Kids Lavender Eid Kurti',
                'slug' => 'kids-lavender-eid-kurti',
                'description' => 'Lightweight cotton kids kurti in lavender with printed motifs and comfort fit.',
                'price' => 2490.00,
                'stock' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'name' => 'Women Beige Silk Saree',
                'slug' => 'women-beige-silk-saree',
                'description' => 'Elegant silk saree with a subtle zari border for formal dinners and weddings.',
                'price' => 7990.00,
                'stock' => 14,
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'name' => 'Men Black Formal Waistcoat',
                'slug' => 'men-black-formal-waistcoat',
                'description' => 'Slim-fit black waistcoat with structured cut for wedding and festive wear.',
                'price' => 4590.00,
                'stock' => 12,
                'image_url' => 'https://images.unsplash.com/photo-1593032465171-8bd5f6f2b5a6?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'name' => 'Women Rose Pink Pret Shirt',
                'slug' => 'women-rose-pink-pret-shirt',
                'description' => 'Everyday pret shirt in breathable lawn fabric with clean minimal detailing.',
                'price' => 2990.00,
                'stock' => 28,
                'image_url' => 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=1000&q=80',
            ],
            [
                'name' => 'Girls Mint Party Frock',
                'slug' => 'girls-mint-party-frock',
                'description' => 'Layered party frock with lightweight lining and pearl trim for special occasions.',
                'price' => 3290.00,
                'stock' => 16,
                'image_url' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1000&q=80',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }

        Product::query()
            ->whereNull('description')
            ->orWhere('description', '')
            ->update(['description' => 'Premium quality clothing designed for comfort, style, and everyday wear.']);

        Product::query()
            ->whereNull('image_url')
            ->orWhere('image_url', '')
            ->update(['image_url' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80']);
    }

    public function front()
    {
        $this->ensureSeedProducts();
        $products = Product::query()
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->latest()
            ->take(8)
            ->get();

        if ($products->isEmpty()) {
            $products = Product::latest()->take(8)->get();
        }

        return view('welcome', compact('products'));
    }

    public function index()
    {
        $this->ensureSeedProducts();

        $search = trim((string) request('q', ''));
        $category = trim((string) request('category', ''));
        $sort = trim((string) request('sort', 'latest'));

        $productsQuery = Product::query();

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($category !== '') {
            $productsQuery->where(function ($query) use ($category) {
                $query->where('name', 'like', '%' . $category . '%')
                    ->orWhere('description', 'like', '%' . $category . '%');
            });
        }

        if ($sort === 'price_asc') {
            $productsQuery->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $productsQuery->orderByDesc('price');
        } else {
            $productsQuery->latest();
        }

        $products = $productsQuery->paginate(12)->appends(request()->query());
        return view('products.index', compact('products'));
    }

    public function collections()
    {
        $this->ensureSeedProducts();

        $products = Product::latest()->get();
        $collections = [
            'Women Festive Wear' => $products->filter(fn ($product) => stripos($product->name, 'women') !== false)->take(4)->values(),
            'Men New Arrivals' => $products->filter(fn ($product) => stripos($product->name, 'men') !== false)->take(4)->values(),
            'Kids Collection' => $products->filter(fn ($product) => stripos($product->name, 'kids') !== false || stripos($product->name, 'girls') !== false)->take(4)->values(),
        ];

        return view('collections', compact('collections'));
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function checkout(Product $product)
    {
        return view('checkout', compact('product'));
    }
}
