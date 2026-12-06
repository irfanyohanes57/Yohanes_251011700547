<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password disimpan dalam bentuk Hash)
        $admin = User::updateOrCreate(
            ['email' => SeedData::ADMIN_EMAIL],
            [
                'name'     => SeedData::ADMIN_NAME,
                'password' => Hash::make(SeedData::ADMIN_PASSWORD),
            ]
        );

        foreach (SeedData::settings() as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach (SeedData::profiles() as [$title, $category, $content, $order]) {
            CompanyProfile::updateOrCreate(
                ['title' => $title],
                ['category' => $category, 'content' => $content, 'sort_order' => $order, 'is_active' => true]
            );
        }

        foreach (SeedData::products() as [$name, $category, $description, $price, $unit]) {
            Product::updateOrCreate(
                ['name' => $name],
                ['category' => $category, 'description' => $description, 'price' => $price, 'price_unit' => $unit, 'is_active' => true]
            );
        }

        foreach (SeedData::articles() as [$title, $slug, $excerpt, $content, $status]) {
            Article::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id'      => $admin->id,
                    'title'        => $title,
                    'excerpt'      => $excerpt,
                    'content'      => $content,
                    'status'       => $status,
                    'published_at' => $status === 'published' ? now() : null,
                ]
            );
        }
    }
}
