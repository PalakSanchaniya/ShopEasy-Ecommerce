<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use Illuminate\Support\Str;

class ShopEasySeeder extends Seeder
{
    public function run()
    {
        // =========================
        // ELECTRONICS
        // =========================

        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Latest electronic products and accessories.',
            'image' => 'categories/electronics.jpg',
            'status' => true,
        ]);

        $laptops = Subcategory::create([
            'category_id' => $electronics->id,
            'name' => 'Laptops',
            'slug' => 'laptops',
            'image' => 'subcategories/laptops.jpg',
            'status' => true,
        ]);

        $mobiles = Subcategory::create([
            'category_id' => $electronics->id,
            'name' => 'Mobiles',
            'slug' => 'mobiles',
            'image' => 'subcategories/mobiles.jpg',
            'status' => true,
        ]);

        $headphones = Subcategory::create([
            'category_id' => $electronics->id,
            'name' => 'Headphones',
            'slug' => 'headphones',
            'image' => 'subcategories/headphones.jpg',
            'status' => true,
        ]);

        // Laptops
        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $laptops->id,
            'name' => 'HP Pavilion 15',
            'slug' => 'hp-pavilion-15',
            'brand' => 'HP',
            'description' => 'Powerful laptop for work, study and entertainment.',
            'price' => 58999,
            'old_price' => 64999,
            'stock' => 15,
            'image' => 'products/hp-pavilion-15.jpg',
            'rating' => 4.5,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $laptops->id,
            'name' => 'Dell Inspiron 15',
            'slug' => 'dell-inspiron-15',
            'brand' => 'Dell',
            'description' => 'Reliable performance with modern design.',
            'price' => 62999,
            'old_price' => 69999,
            'stock' => 12,
            'image' => 'products/dell-inspiron-15.jpg',
            'rating' => 4.6,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $laptops->id,
            'name' => 'Lenovo IdeaPad Slim 3',
            'slug' => 'lenovo-ideapad-slim-3',
            'brand' => 'Lenovo',
            'description' => 'Slim and lightweight laptop for everyday use.',
            'price' => 47999,
            'old_price' => 52999,
            'stock' => 18,
            'image' => 'products/lenovo-ideapad-slim-3.jpg',
            'rating' => 4.4,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $laptops->id,
            'name' => 'ASUS VivoBook 15',
            'slug' => 'asus-vivobook-15',
            'brand' => 'ASUS',
            'description' => 'Stylish and powerful laptop for students and professionals.',
            'price' => 54999,
            'old_price' => 59999,
            'stock' => 10,
            'image' => 'products/asus-vivobook-15.jpg',
            'rating' => 4.5,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $laptops->id,
            'name' => 'Apple MacBook Air M3',
            'slug' => 'apple-macbook-air-m3',
            'brand' => 'Apple',
            'description' => 'Premium laptop with powerful Apple Silicon performance.',
            'price' => 99999,
            'old_price' => 109999,
            'stock' => 8,
            'image' => 'products/macbook-air-m3.jpg',
            'rating' => 4.8,
            'status' => true,
        ]);

        // Mobiles
        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $mobiles->id,
            'name' => 'Samsung Galaxy S25',
            'slug' => 'samsung-galaxy-s25',
            'brand' => 'Samsung',
            'description' => 'Premium smartphone with powerful performance.',
            'price' => 74999,
            'old_price' => 79999,
            'stock' => 20,
            'image' => 'products/samsung-galaxy-s25.jpg',
            'rating' => 4.7,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $mobiles->id,
            'name' => 'iPhone 17',
            'slug' => 'iphone-17',
            'brand' => 'Apple',
            'description' => 'Premium Apple smartphone with advanced features.',
            'price' => 79999,
            'old_price' => 84999,
            'stock' => 10,
            'image' => 'products/iphone-17.jpg',
            'rating' => 4.9,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $mobiles->id,
            'name' => 'OnePlus 13',
            'slug' => 'oneplus-13',
            'brand' => 'OnePlus',
            'description' => 'Fast and smooth smartphone experience.',
            'price' => 64999,
            'old_price' => 69999,
            'stock' => 14,
            'image' => 'products/oneplus-13.jpg',
            'rating' => 4.6,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $mobiles->id,
            'name' => 'Xiaomi 15',
            'slug' => 'xiaomi-15',
            'brand' => 'Xiaomi',
            'description' => 'Feature-rich smartphone at a competitive price.',
            'price' => 49999,
            'old_price' => 54999,
            'stock' => 16,
            'image' => 'products/xiaomi-15.jpg',
            'rating' => 4.4,
            'status' => true,
        ]);

        // Headphones
        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $headphones->id,
            'name' => 'Sony WH-1000XM6',
            'slug' => 'sony-wh-1000xm6',
            'brand' => 'Sony',
            'description' => 'Premium wireless headphones with noise cancellation.',
            'price' => 29999,
            'old_price' => 34999,
            'stock' => 10,
            'image' => 'products/sony-wh-1000xm6.jpg',
            'rating' => 4.8,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $headphones->id,
            'name' => 'JBL Tune 770NC',
            'slug' => 'jbl-tune-770nc',
            'brand' => 'JBL',
            'description' => 'Comfortable wireless headphones with deep bass.',
            'price' => 6999,
            'old_price' => 8999,
            'stock' => 25,
            'image' => 'products/jbl-tune-770nc.jpg',
            'rating' => 4.5,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $headphones->id,
            'name' => 'boAt Rockerz 550',
            'slug' => 'boat-rockerz-550',
            'brand' => 'boAt',
            'description' => 'Affordable wireless headphones for everyday entertainment.',
            'price' => 1999,
            'old_price' => 2999,
            'stock' => 30,
            'image' => 'products/boat-rockerz-550.jpg',
            'rating' => 4.3,
            'status' => true,
        ]);


        // =========================
        // CLOTHING
        // =========================

        $clothing = Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
            'description' => 'Trendy and comfortable clothing.',
            'image' => 'categories/clothing.jpg',
            'status' => true,
        ]);

        $tshirts = Subcategory::create([
            'category_id' => $clothing->id,
            'name' => 'T-Shirts',
            'slug' => 't-shirts',
            'image' => 'subcategories/t-shirts.jpg',
            'status' => true,
        ]);

        $jeans = Subcategory::create([
            'category_id' => $clothing->id,
            'name' => 'Jeans',
            'slug' => 'jeans',
            'image' => 'subcategories/jeans.jpg',
            'status' => true,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'subcategory_id' => $tshirts->id,
            'name' => 'Classic Cotton T-Shirt',
            'slug' => 'classic-cotton-t-shirt',
            'brand' => 'Roadster',
            'description' => 'Comfortable cotton T-shirt for everyday wear.',
            'price' => 799,
            'old_price' => 1199,
            'stock' => 40,
            'image' => 'products/classic-cotton-tshirt.jpg',
            'rating' => 4.3,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'subcategory_id' => $tshirts->id,
            'name' => 'Oversized Premium T-Shirt',
            'slug' => 'oversized-premium-t-shirt',
            'brand' => 'H&M',
            'description' => 'Modern oversized fit with premium fabric.',
            'price' => 999,
            'old_price' => 1499,
            'stock' => 35,
            'image' => 'products/oversized-tshirt.jpg',
            'rating' => 4.5,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'subcategory_id' => $jeans->id,
            'name' => 'Slim Fit Blue Jeans',
            'slug' => 'slim-fit-blue-jeans',
            'brand' => 'Levis',
            'description' => 'Classic slim-fit jeans with comfortable fabric.',
            'price' => 1999,
            'old_price' => 2999,
            'stock' => 25,
            'image' => 'products/slim-fit-jeans.jpg',
            'rating' => 4.4,
            'status' => true,
        ]);


        // =========================
        // HOME & KITCHEN
        // =========================

        $home = Category::create([
            'name' => 'Home & Kitchen',
            'slug' => 'home-kitchen',
            'description' => 'Useful products for your home and kitchen.',
            'image' => 'categories/home-kitchen.jpg',
            'status' => true,
        ]);

        $kitchen = Subcategory::create([
            'category_id' => $home->id,
            'name' => 'Kitchen Appliances',
            'slug' => 'kitchen-appliances',
            'image' => 'subcategories/kitchen-appliances.jpg',
            'status' => true,
        ]);

        Product::create([
            'category_id' => $home->id,
            'subcategory_id' => $kitchen->id,
            'name' => 'Philips Air Fryer',
            'slug' => 'philips-air-fryer',
            'brand' => 'Philips',
            'description' => 'Modern air fryer for healthier cooking.',
            'price' => 5999,
            'old_price' => 7499,
            'stock' => 15,
            'image' => 'products/philips-air-fryer.jpg',
            'rating' => 4.6,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $home->id,
            'subcategory_id' => $kitchen->id,
            'name' => 'Prestige Mixer Grinder',
            'slug' => 'prestige-mixer-grinder',
            'brand' => 'Prestige',
            'description' => 'Powerful mixer grinder for everyday kitchen needs.',
            'price' => 3499,
            'old_price' => 4499,
            'stock' => 20,
            'image' => 'products/prestige-mixer-grinder.jpg',
            'rating' => 4.4,
            'status' => true,
        ]);


        // =========================
        // SPORTS
        // =========================

        $sports = Category::create([
            'name' => 'Sports',
            'slug' => 'sports',
            'description' => 'Sports and fitness products.',
            'image' => 'categories/sports.jpg',
            'status' => true,
        ]);

        $fitness = Subcategory::create([
            'category_id' => $sports->id,
            'name' => 'Fitness',
            'slug' => 'fitness',
            'image' => 'subcategories/fitness.jpg',
            'status' => true,
        ]);

        Product::create([
            'category_id' => $sports->id,
            'subcategory_id' => $fitness->id,
            'name' => 'Premium Yoga Mat',
            'slug' => 'premium-yoga-mat',
            'brand' => 'Boldfit',
            'description' => 'Comfortable non-slip yoga mat for workouts.',
            'price' => 899,
            'old_price' => 1299,
            'stock' => 35,
            'image' => 'products/premium-yoga-mat.jpg',
            'rating' => 4.5,
            'status' => true,
        ]);

        Product::create([
            'category_id' => $sports->id,
            'subcategory_id' => $fitness->id,
            'name' => 'Adjustable Dumbbells',
            'slug' => 'adjustable-dumbbells',
            'brand' => 'Lifelong',
            'description' => 'Adjustable dumbbells for home workouts.',
            'price' => 2499,
            'old_price' => 3499,
            'stock' => 20,
            'image' => 'products/adjustable-dumbbells.jpg',
            'rating' => 4.3,
            'status' => true,
        ]);
    }
}