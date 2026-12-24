<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (
            [
                ['Quản trị viên', 'admin@cafe.test', User::ROLE_ADMIN],
                ['Nhân viên Tami', 'staff@cafe.test', User::ROLE_STAFF],
                ['Khách hàng Demo', 'customer@cafe.test', User::ROLE_CUSTOMER],
            ] as [$name, $email, $role]
        ) {
            $u = User::firstOrNew(['email' => $email]);
            $u->forceFill([
                'name' => $name,
                'password' => 'password',
                'role' => $role,
                'is_active' => true,
                'phone' => '0900000000',
                'address' => '12 Nguyễn Huệ, Quận 1',
                'email_verified_at' => now(),
            ])->save();
        }

        $menu = [
            ['Burger', '🍔', [
                ['Burger bò phô mai', 59000, 79000, 'Bánh mì mè, bò nướng, phô mai, rau xà lách, dưa chuột muối', 'Bò,Phô mai,Xà lách,Dưa chuột'],
                ['Burger gà giòn', 49000, null, 'Gà chiên giòn, sốt mayonnaise, rau tươi', 'Gà,Xà lách,Cà chua'],
                ['Veg Mania Burger', 45000, 62000, 'Burger chay với nhân đậu, rau củ tươi', 'Xà lách,Cà chua,Hành tím'],
            ]],
            ['Pizza', '🍕', [
                ['Pizza Thổ Nhĩ Kỳ', 129000, 159000, 'Đế mỏng, thịt xông khói, ô liu, phô mai mozzarella', 'Ô liu,Mozzarella,Cà chua'],
                ['Pizza Margherita', 99000, null, 'Cà chua, mozzarella, húng quế tươi', 'Cà chua,Mozzarella,Húng quế'],
                ['Pizza hải sản', 149000, 179000, 'Tôm, mực, thanh cua cùng sốt kem', 'Tôm,Mực,Phô mai'],
            ]],
            ['Sandwich', '🥪', [
                ['Sandwich Ý cổ điển', 55000, 69000, 'Bánh mì nướng, rau củ tươi, thảo mộc Ý', 'Cà rốt,Xà lách,Cà chua,Dưa chuột'],
                ['Sandwich Mexico', 52000, null, 'Bánh mì dài nhân patty rau củ, sốt cay', 'Xà lách,Hành tím,Dưa chuột'],
                ['Club Sandwich', 65000, 75000, 'Ba lớp bánh mì nướng, gà, trứng, bacon', 'Gà,Trứng,Bacon,Cà chua'],
            ]],
            ['Khoai tây chiên', '🍟', [
                ['Khoai tây chiên giòn', 29000, null, 'Khoai cắt sợi chiên vàng, muối biển', 'Khoai tây'],
                ['Khoai lắc phô mai', 35000, 42000, 'Khoai chiên lắc bột phô mai', 'Khoai tây,Phô mai'],
            ]],
            ['Mì ý', '🍝', [
                ['Mì Ý sốt bò bằm', 69000, null, 'Spaghetti sốt cà chua bò bằm', 'Bò,Cà chua,Phô mai'],
                ['Mì Ý kem nấm', 65000, 79000, 'Sốt kem béo với nấm tươi', 'Nấm,Kem tươi'],
            ]],
            ['Cà phê nóng', '☕', [
                ['Cà phê sữa nóng', 25000, null, 'Cà phê phin đậm vị, sữa đặc', 'Cà phê,Sữa'],
                ['Cappuccino', 39000, 45000, 'Espresso, sữa nóng, lớp bọt sữa dày', 'Espresso,Sữa'],
            ]],
            ['Trà đá', '🧋', [
                ['Trà đào cam sả', 35000, 42000, 'Trà đen, đào miếng, cam, sả', 'Đào,Cam,Sả'],
                ['Trà chanh', 22000, null, 'Trà xanh, chanh tươi, đá', 'Chanh,Trà xanh'],
            ]],
        ];

        foreach ($menu as [$catName, $icon, $products]) {
            $cat = Category::firstOrCreate(['slug' => Str::slug($catName)], ['name' => $catName, 'icon' => $icon]);
            foreach ($products as $i => [$name, $price, $old, $desc, $ing]) {
                Product::firstOrCreate(['slug' => Str::slug($name)], [
                    'category_id' => $cat->id,
                    'name' => $name,
                    'description' => $desc,
                    'ingredients' => $ing,
                    'price' => $price,
                    'old_price' => $old,
                    'stock' => 30 + ($i * 5),
                    'rating' => [4.2, 4.5, 4.8, 4.6, 4.3][($i + strlen($name)) % 5],
                    'is_featured' => $i === 0,
                    'is_active' => true,
                ]);
            }
        }

        Coupon::firstOrCreate(['code' => 'CAFE10'], ['discount_percent' => 10, 'min_order' => 100000, 'is_active' => true]);
        Coupon::firstOrCreate(['code' => 'WELCOME20'], ['discount_percent' => 20, 'min_order' => 150000, 'is_active' => true]);

        if (Order::count() === 0) {
            $customer = User::where('email', 'customer@cafe.test')->first();
            $products = Product::all();
            foreach (range(1, 14) as $n) {
                $date = now()->subDays(random_int(0, 13))->setTime(random_int(9, 21), random_int(0, 59));
                $picked = $products->random(random_int(1, 3));
                $subtotal = 0;
                $lines = [];
                foreach ($picked as $p) {
                    $qty = random_int(1, 3);
                    $subtotal += $p->price * $qty;
                    $lines[] = [$p, $qty];
                }
                $ship = $subtotal >= 200000 ? 0 : 15000;
                $status = $n <= 9 ? Order::COMPLETED : [Order::PENDING, Order::CONFIRMED, Order::DELIVERING, Order::CANCELLED][$n % 4];
                $order = Order::create([
                    'code' => 'CF' . $date->format('ymd') . strtoupper(Str::random(5)),
                    'user_id' => $customer->id,
                    'receiver_name' => $customer->name,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $ship,
                    'discount' => 0,
                    'total' => $subtotal + $ship,
                    'status' => $status,
                ]);
                $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
                foreach ($lines as [$p, $qty]) {
                    $order->items()->create([
                        'product_id' => $p->id,
                        'product_name' => $p->name,
                        'price' => $p->price,
                        'quantity' => $qty,
                    ]);
                }
            }
        }
    }
}
