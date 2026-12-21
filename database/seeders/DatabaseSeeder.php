<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account: admin@gmail.com / admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Sarfraz Admin',
                'password' => Hash::make('admin'),
                'is_admin' => true,
            ]
        );

        // Site Settings (No fake jobs, tasks, or team members seeded)
        $settings = [
            'site_name' => 'Test Web',
            'brand_subtitle' => 'RemoteGhar AI • Testing Edition',
            'logo_file' => 'Logo.jfif',
            'ticker_text' => '✨ Welcome to Test Web (RemoteGhar AI Testing Portal) • Explore Live Projects, Upcoming Tasks & Vendor Onboarding • Need Help? WhatsApp +91 8228847398 • Follow @remotegharai',
            'whatsapp_number' => '8228847398',
            'instagram_handle' => 'remotegharai',
            'support_email' => 'mdsarfraz.remoteghar.com',
            'footer_text' => 'Testing Website 2026 • India',
            'testing_notice' => 'Testing Environment • RemoteGhar AI 2026',
            'hero_slide_1_title' => 'RemoteGhar AI — Test Web Portal',
            'hero_slide_1_desc' => 'A unified workspace to track live projects, deadlines, upcoming tasks, and dedicated WhatsApp communities across India.',
            'hero_slide_2_title' => 'Apply as a Verified Vendor Partner',
            'hero_slide_2_desc' => 'Submit your team size, experience, and skills on our Vendor page and track your approval status in real time.',
            'hero_slide_3_title' => 'Direct Support on WhatsApp, Instagram & Mail',
            'hero_slide_3_desc' => 'Need help with a project or task? Reach our team instantly on WhatsApp, post a query, or connect via Instagram and Email.',
            'google_sheet_webhook_url' => 'https://script.google.com/macros/s/AKfycbx_46Jiqe97BysW8KptK6lBqAKPDkhJV5__ytbL5y-UmMtwkC4kzyj4BWB2veTJUfFaPQ/exec',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
