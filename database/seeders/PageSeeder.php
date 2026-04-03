<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Terms and Conditions
        Page::updateOrCreate(
            ['slug' => 'terms-and-conditions'],
            [
                'title' => 'Terms and Conditions',
                'content' => '<p>Insert your Terms and Conditions content here.</p>',
                'type' => 'legal',
                'status' => 'published',
                'meta_title' => 'Terms and Conditions',
                'meta_description' => 'Terms and Conditions',
                'show_in_menu' => false,
                'sort_order' => 0,
            ]
        );

        // Privacy Policy
        Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => '<p>Insert your Privacy Policy content here.</p>',
                'type' => 'legal',
                'status' => 'published',
                'meta_title' => 'Privacy Policy',
                'meta_description' => 'Privacy Policy',
                'show_in_menu' => false,
                'sort_order' => 1,
            ]
        );
    }
}


