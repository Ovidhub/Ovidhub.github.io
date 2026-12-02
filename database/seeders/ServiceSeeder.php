<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['icon' => 'code', 'title' => 'Web Development', 'description' => 'Custom, responsive websites and web applications built with React, Next.js, Laravel and Node.js — fast, secure and ready to scale with your business.'],
            ['icon' => 'layout', 'title' => 'E-Commerce Development', 'description' => 'Online stores with secure payments (Paystack, Flutterwave, Stripe), inventory management and analytics that turn browsers into paying customers.'],
            ['icon' => 'box', 'title' => 'Web App → iOS & Android', 'description' => 'Your React and TypeScript web app shipped as real native builds — wrapped with Capacitor, or React Native where the device APIs demand it. Signing, store submission, OTA updates and device audio and video wired in properly.'],
            ['icon' => 'code', 'title' => 'API Development', 'description' => 'Robust RESTful and GraphQL APIs with authentication, rate limiting and clear documentation to power your web and mobile products.'],
            ['icon' => 'palette', 'title' => 'SEO & Performance', 'description' => 'Technical SEO, Core Web Vitals and speed optimisation so your site ranks higher on Google and delivers a great user experience.'],
            ['icon' => 'layout', 'title' => 'UI/UX Design', 'description' => 'Clean, modern, conversion-focused interfaces designed around your users and your brand, from wireframes to a polished final product.'],
        ];

        foreach ($services as $i => $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                array_merge($service, ['sort_order' => $i]),
            );
        }
    }
}
