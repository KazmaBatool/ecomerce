<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create regular test user
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Create admin test user
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        \App\Models\Admin::create([
            'user_id' => $adminUser->id,
            'name' => $adminUser->name,
            'email' => $adminUser->email,
        ]);

        // Create additional test users
        User::factory(5)->create();

        // Seed sample products for storefront
        \App\Models\Product::create([
            'name' => 'Women Maroon Embroidered Kurta Set',
            'slug' => 'women-maroon-embroidered-kurta-set',
            'description' => 'Festive maroon kurta set with fine thread embroidery and a soft matching dupatta.',
            'price' => 4990.00,
            'stock' => 24,
            'image_url' => 'https://images.unsplash.com/photo-1583391733981-8498401540f5?auto=format&fit=crop&w=1000&q=80',
        ]);

        \App\Models\Product::create([
            'name' => 'Men Sand Linen Shalwar Kameez',
            'slug' => 'men-sand-linen-shalwar-kameez',
            'description' => 'Breathable premium linen outfit tailored for everyday comfort and formal evenings.',
            'price' => 3890.00,
            'stock' => 18,
            'image_url' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=1000&q=80',
        ]);

        \App\Models\Product::create([
            'name' => 'Kids Lavender Eid Kurti',
            'slug' => 'kids-lavender-eid-kurti',
            'description' => 'Lightweight cotton kids kurti in lavender with printed motifs and comfort fit.',
            'price' => 2490.00,
            'stock' => 30,
            'image_url' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=1000&q=80',
        ]);

        \App\Models\Product::create([
            'name' => 'Women Beige Silk Saree',
            'slug' => 'women-beige-silk-saree',
            'description' => 'Elegant silk saree with a subtle zari border for formal dinners and weddings.',
            'price' => 7990.00,
            'stock' => 14,
            'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1000&q=80',
        ]);
    }
}
