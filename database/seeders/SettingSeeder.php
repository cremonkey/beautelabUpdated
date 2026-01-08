<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'site_name' => 'BeautéLab',
            'site_title' => 'BeautéLab - French Innovation in Dermatology',
            'site_description' => 'Leading provider of French dermatological solutions in the Middle East',
            'site_email' => 'info@beautelab.fr',
            'site_phone' => '+33612638323',
            'site_address' => 'Strasbourg, France',
            'site_facebook' => 'https://facebook.com/beautelab',
            'site_twitter' => 'https://twitter.com/beautelab',
            'site_instagram' => 'https://instagram.com/beautelab',
        ]);
    }
}
