<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DemoOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        if ($products->isEmpty()) {
            $this->call(DemoStoreSeeder::class);
            $products = Product::all();
        }

        $samples = [
            ['number' => 'DB-10482', 'name' => 'রাশেদ করিম', 'phone' => '01711223344', 'address' => 'মিরপুর ১০, ঢাকা-১২১৬', 'zone' => 'inside_dhaka', 'charge' => 60, 'status' => 'with_courier', 'source' => 'website', 'pay' => 'unpaid', 'inc' => false, 'courier' => 'Steadfast', 'tracking' => 'ST-88412', 'days_ago' => 1, 'idx' => 0, 'qty' => 1],
            ['number' => 'DB-10481', 'name' => 'সাদিয়া ইসলাম', 'phone' => '01811223344', 'address' => 'আগ্রাবাদ, চট্টগ্রাম', 'zone' => 'outside_dhaka', 'charge' => 120, 'status' => 'pending', 'source' => 'facebook', 'pay' => 'pending_verification', 'inc' => false, 'courier' => null, 'tracking' => null, 'days_ago' => 0, 'idx' => 3, 'qty' => 1],
            ['number' => 'DB-10480', 'name' => 'তানভীর আহমেদ', 'phone' => '01712345678', 'address' => 'ধানমন্ডি ৭, ঢাকা', 'zone' => 'inside_dhaka', 'charge' => 60, 'status' => 'delivered', 'source' => 'website', 'pay' => 'paid', 'inc' => false, 'courier' => 'Steadfast', 'tracking' => 'ST-88390', 'days_ago' => 3, 'idx' => 2, 'qty' => 1],
            ['number' => 'DB-10479', 'name' => 'নুসরাত জাহান', 'phone' => '01911223344', 'address' => 'পাঁচলাইশ, চট্টগ্রাম', 'zone' => 'outside_dhaka', 'charge' => 120, 'status' => 'delivered', 'source' => 'whatsapp', 'pay' => 'paid', 'inc' => false, 'courier' => 'Pathao', 'tracking' => 'PT-77211', 'days_ago' => 5, 'idx' => 1, 'qty' => 1],
            ['number' => 'DB-10478', 'name' => 'মাহমুদুল হাসান', 'phone' => '01611223344', 'address' => 'জিন্দাবাজার, সিলেট', 'zone' => 'outside_dhaka', 'charge' => 120, 'status' => 'processing', 'source' => 'phone', 'pay' => 'unpaid', 'inc' => false, 'courier' => null, 'tracking' => null, 'days_ago' => 2, 'idx' => 4, 'qty' => 2],
            ['number' => 'DB-10477', 'name' => 'ফাহিম চৌধুরী', 'phone' => '01755667788', 'address' => 'উত্তরা সেক্টর ৭, ঢাকা', 'zone' => 'inside_dhaka', 'charge' => 60, 'status' => 'confirmed', 'source' => 'website', 'pay' => 'unpaid', 'inc' => false, 'courier' => null, 'tracking' => null, 'days_ago' => 1, 'idx' => 5, 'qty' => 1],
            ['number' => 'DB-10476', 'name' => 'রুবিনা আক্তার', 'phone' => '01855667788', 'address' => 'সাভার বাজার, ঢাকা', 'zone' => 'around_dhaka', 'charge' => 100, 'status' => 'pending', 'source' => 'website', 'pay' => 'unpaid', 'inc' => false, 'courier' => null, 'tracking' => null, 'days_ago' => 0, 'idx' => 6, 'qty' => 1],
            ['number' => 'DB-10475', 'name' => 'কামরুল ইসলাম', 'phone' => '01955667788', 'address' => 'গাজীপুর চৌরাস্তা', 'zone' => 'around_dhaka', 'charge' => 100, 'status' => 'cancelled', 'source' => 'facebook', 'pay' => 'unpaid', 'inc' => false, 'courier' => null, 'tracking' => null, 'days_ago' => 6, 'idx' => 7, 'qty' => 1],
            ['number' => 'DB-10474', 'name' => 'ফারজানা হক', 'phone' => '01799887766', 'address' => 'বনানী, ঢাকা', 'zone' => 'inside_dhaka', 'charge' => 60, 'status' => 'returned', 'source' => 'website', 'pay' => 'refunded', 'inc' => false, 'courier' => 'Steadfast', 'tracking' => 'ST-88201', 'days_ago' => 8, 'idx' => 8, 'qty' => 1],
            ['number' => 'DB-10473', 'name' => 'আসিফ রহমান', 'phone' => '01899887766', 'address' => 'রাজশাহী সদর', 'zone' => 'outside_dhaka', 'charge' => 120, 'status' => 'delivered', 'source' => 'phone', 'pay' => 'paid', 'inc' => false, 'courier' => 'Steadfast', 'tracking' => 'ST-88155', 'days_ago' => 10, 'idx' => 9, 'qty' => 2],
            ['number' => 'DB-10472', 'name' => 'মেহেদী হাসান', 'phone' => '01733445566', 'address' => 'মোহাম্মদপুর, ঢাকা', 'zone' => 'inside_dhaka', 'charge' => 60, 'status' => 'pending', 'source' => 'website', 'pay' => 'unpaid', 'inc' => false, 'courier' => null, 'tracking' => null, 'days_ago' => 2, 'idx' => 0, 'qty' => 2],
            ['number' => 'DB-10471', 'name' => 'তাসনিম জাহান', 'phone' => '01633445566', 'address' => 'নারায়ণগঞ্জ সদর', 'zone' => 'around_dhaka', 'charge' => 100, 'status' => 'with_courier', 'source' => 'whatsapp', 'pay' => 'unpaid', 'inc' => false, 'courier' => 'Pathao', 'tracking' => 'PT-77089', 'days_ago' => 4, 'idx' => 2, 'qty' => 1],
            ['number' => 'DB-INC-01', 'name' => 'সাজিদ হাসান', 'phone' => '01744001122', 'address' => 'খিলগাঁও, ঢাকা', 'zone' => 'inside_dhaka', 'charge' => 60, 'status' => 'pending', 'source' => 'website', 'pay' => 'unpaid', 'inc' => true, 'courier' => null, 'tracking' => null, 'days_ago' => 1, 'idx' => 1, 'qty' => 1],
            ['number' => 'DB-INC-02', 'name' => 'নাফিসা রহমান', 'phone' => '01844001122', 'address' => 'হালিশহর, চট্টগ্রাম', 'zone' => 'outside_dhaka', 'charge' => 120, 'status' => 'pending', 'source' => 'website', 'pay' => 'unpaid', 'inc' => true, 'courier' => null, 'tracking' => null, 'days_ago' => 2, 'idx' => 4, 'qty' => 1],
        ];

        foreach ($samples as $row) {
            $product = $products[$row['idx'] % $products->count()];
            $subtotal = (int) $product->price * (int) $row['qty'];
            $total = $subtotal + (int) $row['charge'];
            $createdAt = now()->subDays($row['days_ago'])->setHour(10 + ($row['days_ago'] % 9))->setMinute(15);

            $order = Order::updateOrCreate(
                ['order_number' => $row['number']],
                [
                    'customer_name' => $row['name'],
                    'customer_phone' => $row['phone'],
                    'delivery_address' => $row['address'],
                    'delivery_zone' => $row['zone'],
                    'delivery_charge' => $row['charge'],
                    'subtotal' => $subtotal,
                    'total' => $total,
                    'payment_method' => 'cod',
                    'order_source' => $row['source'],
                    'payment_status' => $row['pay'],
                    'status' => $row['status'],
                    'is_incomplete' => $row['inc'],
                    'courier_name' => $row['courier'],
                    'tracking_code' => $row['tracking'],
                    'items_snapshot' => [[
                        'product_id' => $product->id,
                        'name_bn' => $product->name_bn,
                        'name_en' => $product->name_en,
                        'qty' => $row['qty'],
                        'price' => (int) $product->price,
                    ]],
                ]
            );

            $order->timestamps = false;
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();

            if ($order->statusHistories()->count() === 0) {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'from_status' => null,
                    'to_status' => $row['status'],
                    'note' => 'Order created via '.ucfirst($row['source']),
                ]);
            }
        }

        // Seed realistic product reviews for dashboard pending reviews count
        if (Review::count() === 0 && $products->isNotEmpty()) {
            Review::create([
                'product_id' => $products[0]->id,
                'customer_name' => 'রাকিবুল ইসলাম',
                'customer_location' => 'মিরপুর, ঢাকা',
                'rating' => 5,
                'comment' => 'অসাধারণ সাউন্ড কোয়ালিটি এবং দ্রুত ডেলিভারি।',
                'status' => 'approved',
                'is_verified' => true,
            ]);
            Review::create([
                'product_id' => $products[1]->id ?? $products[0]->id,
                'customer_name' => 'সুমাইয়া আক্তার',
                'customer_location' => 'উত্তরা, ঢাকা',
                'rating' => 4,
                'comment' => 'প্যাকেজিং ভালো ছিল, ব্যবহার করে সন্তুষ্ট।',
                'status' => 'pending',
                'is_verified' => true,
            ]);
        }
    }
}
