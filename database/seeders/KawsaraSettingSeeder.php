<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class KawsaraSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // General Settings
        DB::table('general_settings')->updateOrInsert(
            ['id' => 1],
            [
                'site_name' => 'MinWax By LMD',
                'layout' => 'LTR',
                'contact_email' => 'contact@kawsara-sn.com',
                'contact_phone' => '+221 33 123 45 67',
                'contact_address' => 'Dakar, Senegal',
                'map' => '',
                'currency_name' => 'Senegal CFA Franc',
                'time_zone' => 'Africa/Dakar',
                'currency_icon' => 'XOF '
            ]
        );

        // Logo Settings
        DB::table('logo_settings')->updateOrInsert(
            ['id' => 1],
            [
                'logo' => 'uploads/logo.svg',
                'favicon' => 'public/backend/assets/img/favicon.ico'
            ]
        );

        // Footer Info
        DB::table('footer_infos')->updateOrInsert(
            ['id' => 1],
            [
                'logo' => 'uploads/logo.svg',
                'phone' => '+221 33 123 45 67',
                'email' => 'contact@minwaxbylmd.com',
                'address' => 'Dakar, Senegal',
                'copyright' => '© 2024 MinWax By LMD. All Rights Reserved.'
            ]
        );

        // Footer Title
        DB::table('footer_titles')->updateOrInsert(
            ['id' => 1],
            [
                'footer_grid_two_title' => 'Quick Links',
                'footer_grid_three_title' => 'Help & Support'
            ]
        );

        // Email Configuration (for development)
        DB::table('email_configurations')->updateOrInsert(
            ['id' => 1],
            [
                'driver' => 'smtp',
                'host' => 'smtp.mailtrap.io',
                'port' => '2525',
                'encryption' => 'tls',
                'username' => '',
                'password' => '',
                'from_address' => 'noreply@kawsara-sn.com',
                'from_name' => 'Kawsara'
            ]
        );

        // Pusher Settings (placeholder)
        DB::table('pusher_settings')->updateOrInsert(
            ['id' => 1],
            [
                'pusher_key' => '',
                'pusher_secret' => '',
                'pusher_app_id' => '',
                'pusher_cluster' => 'mt1',
                'status' => 0
            ]
        );

        // Payment Settings - Stripe
        DB::table('stripe_settings')->updateOrInsert(
            ['id' => 1],
            [
                'status' => 0,
                'currency' => 'xof',
                'stripe_key' => '',
                'stripe_secret' => ''
            ]
        );

        // Payment Settings - PayPal
        DB::table('paypal_settings')->updateOrInsert(
            ['id' => 1],
            [
                'status' => 0,
                'currency' => 'xof',
                'client_id' => '',
                'secret_key' => '',
                'mode' => 'sandbox'
            ]
        );

        // Payment Settings - Razorpay
        DB::table('razorpay_settings')->updateOrInsert(
            ['id' => 1],
            [
                'status' => 0,
                'currency' => 'xof',
                'razorpay_key' => '',
                'razorpay_secret' => ''
            ]
        );

        // Cash On Delivery
        DB::table('cod_settings')->updateOrInsert(
            ['id' => 1],
            [
                'status' => 1
            ]
        );

        // Default Categories
        $categories = [
            ['id' => 1, 'name' => 'Fashion', 'slug' => 'fashion', 'status' => 1, 'serial' => 1],
            ['id' => 2, 'name' => 'Electronics', 'slug' => 'electronics', 'status' => 1, 'serial' => 2],
            ['id' => 3, 'name' => 'Home & Living', 'slug' => 'home-living', 'status' => 1, 'serial' => 3],
            ['id' => 4, 'name' => 'Beauty & Health', 'slug' => 'beauty-health', 'status' => 1, 'serial' => 4],
            ['id' => 5, 'name' => 'Sports & Outdoors', 'slug' => 'sports-outdoors', 'status' => 1, 'serial' => 5],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(['id' => $category['id']], $category);
        }

        // Footer Socials
        $socials = [
            ['id' => 1, 'icon' => 'fab fa-facebook-f', 'url' => 'https://facebook.com/kawsara', 'status' => 1],
            ['id' => 2, 'icon' => 'fab fa-instagram', 'url' => 'https://instagram.com/kawsara', 'status' => 1],
            ['id' => 3, 'icon' => 'fab fa-twitter', 'url' => 'https://twitter.com/kawsara', 'status' => 1],
            ['id' => 4, 'icon' => 'fab fa-youtube', 'url' => 'https://youtube.com/kawsara', 'status' => 1],
        ];

        foreach ($socials as $social) {
            DB::table('footer_socials')->updateOrInsert(['id' => $social['id']], $social);
        }

        // Footer Grid Two Links
        $footerGridTwo = [
            ['id' => 1, 'name' => 'About Us', 'url' => '/about', 'status' => 1, 'serial' => 1],
            ['id' => 2, 'name' => 'Contact Us', 'url' => '/contact', 'status' => 1, 'serial' => 2],
            ['id' => 3, 'name' => 'Terms & Conditions', 'url' => '/terms-and-condition', 'status' => 1, 'serial' => 3],
            ['id' => 4, 'name' => 'Privacy Policy', 'url' => '#', 'status' => 1, 'serial' => 4],
        ];

        foreach ($footerGridTwo as $link) {
            DB::table('footer_grid_twos')->updateOrInsert(['id' => $link['id']], $link);
        }

        // Footer Grid Three Links
        $footerGridThree = [
            ['id' => 1, 'name' => 'My Account', 'url' => '/dashboard', 'status' => 1, 'serial' => 1],
            ['id' => 2, 'name' => 'Shopping Cart', 'url' => '/cart', 'status' => 1, 'serial' => 2],
            ['id' => 3, 'name' => 'Wishlist', 'url' => '/wishlist', 'status' => 1, 'serial' => 3],
            ['id' => 4, 'name' => 'Track Order', 'url' => '/track-order', 'status' => 1, 'serial' => 4],
        ];

        foreach ($footerGridThree as $link) {
            DB::table('footer_grid_threes')->updateOrInsert(['id' => $link['id']], $link);
        }

        // Vendor Conditions
        DB::table('vendor_conditions')->updateOrInsert(
            ['id' => 1],
            [
                'content' => 'Welcome to Kawsara Vendor Program! To become a vendor, you must agree to our terms and conditions. Our platform provides you with tools to manage your online store effectively.'
            ]
        );

        // About Page
        DB::table('abouts')->updateOrInsert(
            ['id' => 1],
            [
                'title' => 'Welcome to Kawsara',
                'description' => 'Kawsara is Senegal\'s premier online marketplace, connecting buyers and sellers across the country. We offer a wide range of products at competitive prices with secure payment options and reliable delivery.',
                'image' => 'uploads/about.jpg'
            ]
        );

        // Terms and Conditions
        DB::table('terms_and_conditions')->updateOrInsert(
            ['id' => 1],
            [
                'content' => 'By using Kawsara, you agree to our terms and conditions. Please read them carefully before making any purchases.'
            ]
        );

        echo "Kawsara settings seeded successfully!\n";
    }
}