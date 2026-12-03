<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\CannedReply;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use App\Services\SiteSettings;
use App\Support\EnglishContent;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@imanarabi.local'],
            [
                'name' => 'ایمان عربی',
                'password' => 'Iman-Arabi#2026',
                'role' => Role::Admin,
            ]
        );

        if ($admin->wasRecentlyCreated) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }

        foreach (SiteSettings::defaults() as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $skills = [
            ['name' => 'Python', 'level' => 100, 'sort_order' => 1],
            ['name' => 'Lua', 'level' => 100, 'sort_order' => 2],
            ['name' => 'HTML', 'level' => 100, 'sort_order' => 3],
            ['name' => 'CSS', 'level' => 100, 'sort_order' => 4],
            ['name' => 'PHP', 'level' => 90, 'sort_order' => 5],
        ];

        foreach ($skills as $skill) {
            Skill::query()->firstOrCreate(
                ['name' => $skill['name']],
                $skill + ['is_visible' => true]
            );
        }

        $projects = EnglishContent::portfolios();

        foreach ($projects as $project) {
            Portfolio::query()->firstOrCreate(
                ['slug' => $project['slug']],
                $project + ['is_published' => true]
            );
        }

        foreach (EnglishContent::pages() as $slug => $page) {
            Page::query()->firstOrCreate(['slug' => $slug], $page);
        }

        $replies = [
            ['title' => 'دریافت شد', 'body' => "پیام‌تان را دیدم.\nبررسی می‌کنم و نتیجه را همین‌جا می‌نویسم.", 'sort_order' => 1],
            ['title' => 'نیاز به جزئیات', 'body' => "برای ادامه به این‌ها نیاز دارم:\n- نتیجه مورد انتظار\n- چیزی که الان اتفاق می‌افتد\n- اگر ممکن است یک تصویر یا نمونه ورودی", 'sort_order' => 2],
            ['title' => 'انجام شد', 'body' => "این مورد انجام شد.\nاگر هنوز چیزی مانده، در همین تیکت بنویسید تا دوباره بازش کنم.", 'sort_order' => 3],
        ];

        foreach ($replies as $reply) {
            CannedReply::query()->firstOrCreate(['title' => $reply['title']], $reply);
        }
    }
}
