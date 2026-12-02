<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateOrCreate(['id' => 1], [
            'name' => 'Daniel Efegoma',
            'title' => 'Platform Engineer',
            'positioning' => 'I build marketplace, fintech, and blockchain platforms — and ship them to iOS and Android as one product.',
            // Leave cta_url empty to use the prefilled mailto fallback on the
            // SiteSetting model. Paste a booking URL here (or in /admin) to switch.
            'cta_label' => 'Book a project scoping call',
            'cta_url' => null,
            'location' => 'Nigeria',
            'tagline' => 'Platform Engineer',
            'hero_intro' => 'Multi-surface products — API, dashboard and mobile app — designed, built and shipped end to end. One React + TypeScript codebase, wrapped with Capacitor or written in React Native where the device APIs demand it, then signed and submitted to both stores. Founders and funded teams bring me in when the thing they need is a platform, not a website.',
            'about_bio' => "I'm Daniel Efegoma, a platform engineer based in Nigeria. I build the kind of software that has moving parts: marketplaces with two sides to balance, fintech systems where the rules have to be enforced rather than trusted, and blockchain products where key management is the hard problem.\n\nThat usually means more than one surface — a Laravel or FastAPI backend, a web dashboard in Next.js, and a React Native or Capacitor app — designed as one system rather than three disconnected projects. I've taken products through this end to end, including as technical founder, so I think about architecture, delivery and the trade-offs in between.\n\n\"Shipping to the stores\" is where most projects asking for \"an app\" stall, so I keep that part in scope too: the wrapper decision, signing, a submission that actually clears review, and device features like camera, audio and biometrics rather than a website in a WebView.",
            'hero_image' => '/images/daniel-hero.png',
            'about_image' => '/images/daniel-about.png',
            'cv_path' => null,
            'stat_projects' => '50+',
            'stat_clients' => '30+',
            'stat_experience' => '5+',
            'email' => 'ovidtech007@gmail.com',
            'phone' => '+234 905 671 9522',
            'whatsapp' => '+234 905 671 9522',
            'address' => 'Nigeria',
            'socials' => [
                ['platform' => 'GitHub', 'url' => 'https://github.com/Ovidhub'],
                ['platform' => 'LinkedIn', 'url' => 'https://www.linkedin.com/'],
                ['platform' => 'Twitter', 'url' => 'https://twitter.com/'],
                ['platform' => 'WhatsApp', 'url' => 'https://wa.me/'],
            ],
            'meta_title' => 'Daniel Efegoma — web apps to iOS & Android | marketplace, fintech and blockchain platforms',
            'meta_description' => 'Platform engineer building marketplace, fintech and blockchain products end to end — Laravel and FastAPI backends, Next.js dashboards, and React + TypeScript apps shipped to iOS and Android with Capacitor or React Native, through to store submission. Book a project scoping call.',
            'meta_keywords' => 'marketplace platform developer, fintech developer, blockchain developer, Laravel developer, FastAPI developer, Next.js developer, React Native developer, Capacitor developer, web app to mobile app developer, App Store submission, Google Play submission, Supabase developer, mobile video app developer, MVP development, technical founder, Daniel Efegoma',
            'og_image' => '/images/daniel-about.png',
        ]);
    }
}
