<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PriceReport;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@rasd.local'],
            [
                'name' => 'Rasd Admin',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
            ]
        );

        $reporter = User::updateOrCreate(
            ['email' => 'user@rasd.local'],
            [
                'name' => 'Market Reporter',
                'password' => Hash::make('User@12345'),
                'role' => 'user',
            ]
        );

        $groceries = Category::updateOrCreate(
            ['name' => 'المواد الغذائية الأساسية'],
            ['description' => 'الأرز، الزيت، السكر، الطحين والبقوليات']
        );

        $dairy = Category::updateOrCreate(
            ['name' => 'الألبان والأجبان'],
            ['description' => 'الحليب، اللبن، الجبن والبيض']
        );

        $rice = Product::updateOrCreate(
            ['name' => 'أرز بسمتي', 'unit' => 'كغم'],
            [
                'category_id' => $groceries->id,
                'current_price' => 8.50,
            ]
        );

        $milk = Product::updateOrCreate(
            ['name' => 'حليب طازج', 'unit' => 'لتر'],
            [
                'category_id' => $dairy->id,
                'current_price' => 6.00,
            ]
        );

        PriceReport::firstOrCreate(
            [
                'product_id' => $rice->id,
                'reported_by_user_id' => $reporter->id,
                'region' => 'gaza',
                'reported_price' => 9.00,
            ],
            [
                'store_name' => 'سوبرماركت النور',
                'notes' => 'سعر تجريبي للمراجعة',
                'status' => 'pending',
            ]
        );

        PriceReport::firstOrCreate(
            [
                'product_id' => $milk->id,
                'reported_by_user_id' => $reporter->id,
                'region' => 'middle',
                'reported_price' => 6.00,
            ],
            [
                'store_name' => 'متجر الوسط',
                'notes' => 'مطابق للسعر المرجعي',
                'status' => 'approved',
                'reviewed_by_admin_id' => $admin->id,
                'reviewed_at' => now(),
            ]
        );
    }
}