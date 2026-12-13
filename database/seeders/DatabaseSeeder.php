<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@vibephone.test'],
            [
                'name'     => 'Store Admin',
                'phone'    => '012345678',
                'address'  => 'Phnom Penh',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@vibephone.test'],
            [
                'name'     => 'Fulfillment Staff',
                'phone'    => '012345679',
                'address'  => 'Phnom Penh',
                'password' => Hash::make('password123'),
                'role'     => 'staff',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@vibephone.test'],
            [
                'name'     => 'Demo Customer',
                'phone'    => '012345680',
                'address'  => 'Stueng Mean Chey, Phnom Penh',
                'password' => Hash::make('password123'),
                'role'     => 'customer',
            ]
        );

        $iphoneCat  = Category::firstOrCreate(['name' => 'iPhone']);
        $samsungCat = Category::firstOrCreate(['name' => 'Samsung']);
        $pixelCat   = Category::firstOrCreate(['name' => 'Google Pixel']);

        $iphone = Product::firstOrCreate(
            ['name' => 'iPhone 17 Pro Max 256GB'],
            [
                'category_id' => $iphoneCat->id,
                'description' => 'Titanium finish, pro camera system, all-day battery.',
                'price'       => 1299.00,
                'stock'       => 15,
                'image'       => 'products/iphone17promax.jpg',
                'status'      => 'active',
            ]
        );

        $samsung = Product::firstOrCreate(
            ['name' => 'Samsung Galaxy S26 Ultra'],
            [
                'category_id' => $samsungCat->id,
                'description' => 'Built-in S Pen, vivid AMOLED display, flagship performance.',
                'price'       => 1199.00,
                'stock'       => 12,
                'image'       => 'products/s26ultra.jpg',
                'status'      => 'active',
            ]
        );

        $pixel = Product::firstOrCreate(
            ['name' => 'Google Pixel 10 Pro'],
            [
                'category_id' => $pixelCat->id,
                'description' => 'Clean Android experience with smart AI photography.',
                'price'       => 999.00,
                'stock'       => 10,
                'image'       => 'products/pixel10pro.jpg',
                'status'      => 'active',
            ]
        );

        Review::firstOrCreate(
            ['user_id' => $customer->id, 'product_id' => $iphone->id],
            [
                'rating'  => 5,
                'comment' => 'Super fast camera and smooth display!',
            ]
        );

        $order = Order::firstOrCreate(
            ['order_number' => 'ORD-SEED001'],
            [
                'user_id'       => $customer->id,
                'customer_name' => $customer->name,
                'phone'         => $customer->phone,
                'address'       => $customer->address,
                'total_amount'  => 1299.00,
                'status'        => 'Pending',
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order->id, 'product_id' => $iphone->id],
            [
                'quantity' => 1,
                'price'    => 1299.00,
                'subtotal' => 1299.00,
            ]
        );

        Payment::firstOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method'        => 'KHQR',
                'payment_status'        => 'pending',
                'amount'                => 1299.00,
                'transaction_reference' => 'KHQR-SEED123456',
                'paid_at'               => null,
            ]
        );
    }
}