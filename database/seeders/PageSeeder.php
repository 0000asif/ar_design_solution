<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run()
    {
        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About AR Design Solution',
                'content' => 'At AR Design Solution, we specialize in providing code-compliant engineering calculations and design services.',
                'is_active' => true
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact Us',
                'content' => 'Get in touch with us for your design needs.',
                'is_active' => true
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => 'We protect your data and privacy.',
                'is_active' => true
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'terms-of-service'],
            [
                'title' => 'Terms & Conditions',
                'content' => 'Terms of using AR Design Solution services.',
                'is_active' => true
            ]
        );
    }
}