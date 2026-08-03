<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Live demo URLs ("link") and private-repo code links ("github") are left
        // as '#' so the UI doesn't render dead links.
        //
        // NOTE: this seeder runs on every container start on Render's free tier and
        // uses updateOrCreate keyed on slug, so it OVERWRITES admin-panel edits.
        // Fill in real case-study details HERE and commit them — not in /admin.
        $projects = [
            /*
            |------------------------------------------------------------------
            | Case studies — the three flagship platforms (sort_order 0-2)
            |------------------------------------------------------------------
            */
            [
                'title' => 'FarmBux',
                'is_case_study' => true,
                'description' => 'A Nigerian farm-to-consumer agriculture marketplace connecting farms directly to the people buying from them, across web and mobile.',
                'role' => 'CEO / CTO — led the full technical build',
                'problem' => "Produce in Nigeria reaches consumers through a chain of intermediaries, and every layer adds cost and distance between the farm and the person eating the food. Neither side has visibility into the other.\n\nFarmBux collapses that chain into a single marketplace: farms list what they have, consumers order directly, and both sides transact in one system rather than through informal networks.",
                'status' => 'In active development',
                'status_detail' => 'The React Native customer app runs end to end through browsing, product detail, cart and accounts. The Laravel API and Next.js operations dashboard are still in progress.',
                'stack' => [
                    ['group' => 'Backend', 'items' => ['Laravel 11']],
                    ['group' => 'Dashboard', 'items' => ['Next.js']],
                    ['group' => 'Customer app', 'items' => ['React Native', 'Expo']],
                ],
                'tags' => ['Laravel 11', 'Next.js', 'React Native', 'Marketplace'],
                'icon' => 'shopping-cart',
                'color' => 'from-emerald-500 to-lime-600',
                'image' => '/images/projects/farmbux/home.jpeg',
                'screenshots' => [
                    [
                        'path' => '/images/projects/farmbux/onboarding.jpeg',
                        'caption' => 'Onboarding. The proposition is the whole thesis — buy direct from verified farmers, no middlemen — with a guest browsing path so the store is never behind a signup wall.',
                    ],
                    [
                        'path' => '/images/projects/farmbux/home.jpeg',
                        'caption' => 'Storefront. Search, categories and best sellers, with a verified badge and the originating farm on every listing.',
                    ],
                    [
                        'path' => '/images/projects/farmbux/product-detail.jpeg',
                        'caption' => 'Product detail. Price per kg in Naira, live stock, and the selling farm named and located — Bello Green Fields, Asaba.',
                    ],
                    [
                        'path' => '/images/projects/farmbux/cart.jpeg',
                        'caption' => 'Cart. Delivery and service fees are itemised before checkout rather than surfacing at the last step.',
                    ],
                    [
                        'path' => '/images/projects/farmbux/account.jpeg',
                        'caption' => 'Account. Orders, wishlist, wallet, and a device and session list so a customer can see where their account is signed in.',
                    ],
                ],
                // No demo is published yet, so the "Try it yourself" block stays
                // hidden. Paste a URL into any entry below to switch it on.
                //   Web: deploy the Expo web build + the Laravel API, as Nexiae does.
                //   Android APK: npx eas-cli build -p android --profile preview
                //   iOS: Expo Go link (free) or TestFlight (Apple Developer, $99/yr).
                'demo_links' => [
                    [
                        'platform' => 'web',
                        'label' => 'Open the web demo',
                        'url' => '',
                        'note' => 'Browse the store in a browser, no install needed.',
                    ],
                    [
                        'platform' => 'android',
                        'label' => 'Download for Android',
                        'url' => 'https://expo.dev/artifacts/eas/j8oYSF-q0F-KQHigYMLSKbK3GAAZMYFP2bjhm6bF7ho.apk',
                        'note' => 'Installable APK, 100 MB. Runs against the live FarmBux API, so the catalogue and prices are real.',
                    ],
                    [
                        'platform' => 'ios',
                        'label' => 'Open on iPhone',
                        'url' => '',
                        'note' => 'Runs through Expo Go — install Expo Go from the App Store, then open this link.',
                    ],
                ],
                'demo_steps' => [
                    'Browse the store as a guest — the catalogue is not behind a signup wall.',
                    'Open any product. The price is per kg in Naira, stock is live, and the farm selling it is named and located.',
                    'Add it to the cart. Delivery and the service fee are itemised up front rather than appearing at the last step.',
                    'Open Account to see orders, the wallet, and a device and session list showing everywhere the account is signed in.',
                ],
                'link' => '#',
                'github' => '#',
            ],
            [
                'title' => 'RiskLock AI',
                'is_case_study' => true,
                'description' => 'A fintech risk-enforcement platform that connects investors, traders and account managers through MT5 — and enforces risk rules automatically instead of relying on trust.',
                'role' => 'Architect and lead developer',
                'problem' => "When an investor funds a trader, the risk mandate is usually just an agreement — a maximum drawdown, a daily loss cap, a position limit written down somewhere. Nothing technically prevents a trader from breaching it, and the investor typically finds out after the damage is done.\n\nRiskLock AI turns those rules into enforcement. It connects investors, traders and account managers through MT5, monitors accounts against the configured limits — max drawdown, daily loss, position size — and automatically disables trading the moment a rule is breached.",
                'status' => 'In active development',
                'status_detail' => 'Backend scaffold built. The FastAPI service and MetaApi integration are in place; the platform is not yet live.',
                'stack' => [
                    ['group' => 'Backend', 'items' => ['Python', 'FastAPI']],
                    ['group' => 'Data', 'items' => ['PostgreSQL']],
                    ['group' => 'Integrations', 'items' => ['MetaApi', 'MT5']],
                ],
                'tags' => ['Python', 'FastAPI', 'PostgreSQL', 'Fintech'],
                'icon' => 'bar-chart',
                'color' => 'from-blue-600 to-indigo-700',
                'image' => null,
                'screenshots' => [],
                'link' => '#',
                'github' => '#',
            ],
            [
                // Details taken from the Ovidhub/demo_wallet repo (private).
                // NOTE: recovery is a standard BIP-39 12-word mnemonic — there is no
                // MPC in the codebase. Do not re-add an MPC claim unless it ships.
                'title' => 'Nexiae — Non-Custodial Crypto Wallet',
                'slug' => 'nexiae-wallet',
                'is_case_study' => true,
                'description' => 'A non-custodial BNB Smart Chain wallet built as a working proof of concept — on-device key generation, biometric locking and real mainnet transactions behind deliberate safety ceilings.',
                'role' => 'Sole developer — architecture, security model and UI',
                'problem' => "Self-custody asks people to personally secure a private key, and most wallets hand that problem straight to the user: here is a seed phrase, do not lose it, do not show it to anyone. The security model is sound and the user experience is not, which is why most people still leave their assets on an exchange.\n\nNexiae is a proof of concept for the other side of that trade-off — keys generated and stored on the device, unlocked with the fingerprint or face scan people already use, and a send flow built so that the irreversible action is deliberately hard to take by accident. It runs against BNB Smart Chain mainnet with real funds, because a wallet that only works on a testnet proves very little.",
                'status' => 'Live demo — proof of concept',
                'status_detail' => 'Running on BNB Smart Chain mainnet with a 0.01 BNB send ceiling. Clickable web preview is live; Android APK ships via EAS. Built as a demonstrator, not a place to store funds.',
                'body' => "Keys are generated on-device with ethers v6 (BIP-39 12-word mnemonic, BIP-44 derivation) seeded from the OS CSPRNG. The private key lives in expo-secure-store — iOS Keychain and Android Keystore-encrypted storage — is excluded from device backups, and is read only at the moment a transaction is signed. The mnemonic is shown exactly once at creation and never persisted.\n\nAccess is gated by Face ID or fingerprint through expo-local-authentication on device, WebAuthn (Windows Hello / Touch ID) on the web preview, with a PIN fallback where neither exists. While locked, the wallet UI is not mounted at all rather than merely hidden.\n\nBecause mainnet transactions are irreversible, the send path is built around friction in the right places: address checksum validation, a mandatory review step showing the full recipient, gas estimate and total before anything is signed, and a hard ceiling on a single send. Signing is blocked outright in the browser build, since a browser cannot store a key securely — the hosted preview is read-only by design.\n\nOn top of that sits a bottom-tab dashboard with live USD portfolio valuation, tracked BEP-20 balances, a QR receive screen, local transaction history linked through to BscScan, and a PancakeSwap V2 swap flow including the approve-then-swap sequence.",
                'stack' => [
                    ['group' => 'Mobile', 'items' => ['React Native', 'Expo', 'TypeScript']],
                    ['group' => 'Blockchain', 'items' => ['ethers v6', 'BNB Smart Chain', 'PancakeSwap V2']],
                    ['group' => 'Security', 'items' => ['expo-secure-store', 'Biometrics', 'WebAuthn']],
                    ['group' => 'Delivery', 'items' => ['EAS Build', 'Vercel']],
                ],
                'tags' => ['React Native', 'Expo', 'TypeScript', 'Web3'],
                'icon' => 'smartphone',
                'color' => 'from-violet-600 to-fuchsia-600',
                'image' => '/images/projects/nexiae/dashboard.jpeg',
                'screenshots' => [
                    [
                        'path' => '/images/projects/nexiae/dashboard.jpeg',
                        'caption' => 'Dashboard on the Android build. Live USD valuation over real BNB and BEP-20 balances, with the standing reminder that this build moves real funds.',
                    ],
                    [
                        'path' => '/images/projects/nexiae/settings.jpeg',
                        'caption' => 'Settings. The chain is hard-wired to mainnet rather than switchable, and the per-transaction ceiling is stated rather than buried.',
                    ],
                    [
                        'path' => '/images/projects/nexiae/swap.jpeg',
                        'caption' => 'Swap via PancakeSwap. Irreversibility and slippage are spelled out on the screen where the decision is actually made.',
                    ],
                    [
                        'path' => '/images/projects/nexiae/history.jpeg',
                        'caption' => 'History. Every transaction links out to BscScan, so nothing has to be taken on the app\'s word.',
                    ],
                    [
                        'path' => '/images/projects/nexiae/bscscan-swap.jpeg',
                        'caption' => 'The same swap confirmed on-chain. A wallet is only credible if its transactions are independently verifiable.',
                    ],
                ],
                // Entries with an empty url are filtered out of the view, so pasting
                // a build URL below is all it takes to publish that download.
                //   Android APK: npx eas-cli build -p android --profile preview
                //   iOS: needs an Apple Developer account ($99/yr) for TestFlight,
                //        or publish an Expo Go link, which is free on both platforms.
                'demo_links' => [
                    [
                        'platform' => 'web',
                        'label' => 'Open the web demo',
                        'url' => 'https://demo-wallet-eta.vercel.app',
                        'note' => 'Runs in the browser, no install. Signing is disabled here by design.',
                    ],
                    [
                        'platform' => 'android',
                        'label' => 'Download for Android',
                        'url' => 'https://expo.dev/artifacts/eas/Z5rwHwUAe-xTUIoQZpv9anVZ2QoVFOEmp4eaFYBEfYw.apk',
                        'note' => 'Installable APK, 35 MB — the full build, including signing. It runs on BNB mainnet and moves real funds, capped at 0.01 BNB per send.',
                    ],
                    [
                        'platform' => 'ios',
                        'label' => 'Open on iPhone',
                        'url' => '',
                        'note' => 'Runs through Expo Go — install Expo Go from the App Store, then open this link.',
                    ],
                ],
                'demo_steps' => [
                    'Create a new wallet. The 12-word phrase appears exactly once and is never stored — this is a demo wallet, so write it down or discard it.',
                    'Close and reopen it. The wallet locks behind a fingerprint or face scan on Android, Windows Hello or Touch ID in the browser. While locked the UI is not mounted at all, not merely hidden.',
                    'On the dashboard, refresh the balance — the USD valuation is live, over real on-chain balances.',
                    'Open Receive. The QR code is generated on the device rather than fetched from a server.',
                    'Open History and follow any transaction out to BscScan — the app never asks you to take its word for a balance.',
                    'In the browser demo, try Send: it refuses to sign, because a browser cannot store a key securely. Sending works only in the Android build.',
                ],
                'link' => 'https://demo-wallet-eta.vercel.app',
                'github' => '#', // private repo
            ],

            /*
            |------------------------------------------------------------------
            | Other work
            |------------------------------------------------------------------
            */
            [
                'title' => 'REIGNITE — Sales Funnel Landing Page',
                'description' => 'A high-converting, single-page book/course sales funnel — hero with a 3D book mockup, social proof, chapter previews, pricing tiers, a 60-day guarantee and a live countdown. Built and hosted right here on this site.',
                'body' => "A complete sales-funnel landing page designed to turn cold traffic into buyers. It carries a visitor from a bold hero and social proof, through \"is this for you\" objections, chapter previews and reviews, into clear pricing tiers, a risk-reversal guarantee, an FAQ, and an urgency-driven countdown CTA.\n\nServer-rendered for speed and SEO with Laravel and Blade, styled with Tailwind CSS, and made interactive (accordions, mobile nav, live countdown) with Alpine.js — no heavy JavaScript framework. Every piece of copy is configurable.",
                'tags' => ['Laravel', 'Blade', 'Tailwind CSS', 'Alpine.js'],
                'icon' => 'layout',
                'color' => 'from-amber-400 to-orange-500',
                'image' => '/images/projects/funnel.jpg',
                'link' => '/funnel',
                'github' => '#',
            ],
            [
                'title' => 'Esusu — Digital Savings & Cooperative Platform',
                'description' => 'A digital esusu and cooperative savings platform that automates group contributions, scheduled payouts and member management for thrift groups.',
                'body' => "Esusu is a digital take on the traditional African rotating-savings scheme. Members join a savings group, contribute on a set schedule, and receive automated payouts in turn — all tracked transparently in one place.\n\nBuilt with Laravel and TypeScript, the platform handles member onboarding, contribution tracking, automated payout rotation, wallet balances and an admin dashboard for managing groups and reconciling payments. It replaces error-prone manual record-keeping with a secure, auditable system.",
                'tags' => ['Laravel', 'PHP', 'TypeScript', 'Fintech'],
                'icon' => 'database',
                'color' => 'from-emerald-500 to-teal-500',
                'image' => '/images/projects/esusu.jpg',
                'link' => 'https://safemonic.com/',
                'github' => '#', // private repo
            ],
            [
                'title' => 'Material Tools E-Commerce Store',
                'description' => 'A full e-commerce store for building materials and hardware tools, with a product catalogue, cart, secure checkout and an admin dashboard.',
                'body' => "An online store built for selling building materials and hardware tools. Customers browse a categorised catalogue, search products, manage a cart and check out securely, while the business manages stock and orders from an admin dashboard.\n\nThe frontend is built with TypeScript for a fast, type-safe experience, backed by a Laravel API for products, orders and inventory. It is fully responsive and optimised to perform well on mobile, where most shoppers browse.",
                'tags' => ['TypeScript', 'Laravel', 'Blade', 'E-Commerce'],
                'icon' => 'shopping-cart',
                'color' => 'from-purple-500 to-pink-500',
                'image' => '/images/projects/material-tools.jpg',
                'link' => 'https://hechimaterial.online/',
                'github' => '#',
            ],
            [
                'title' => 'Hair Salon & Beauty Store',
                'description' => 'A modern online hair and beauty shop where customers can browse styles and products and place orders through a clean storefront.',
                'body' => "An e-commerce storefront for a hair salon and beauty brand. It showcases hairstyles, products and services with a clean, modern design that builds trust and encourages customers to buy online or get in touch.\n\nBuilt as a fast, responsive front-end, the site focuses on strong visual presentation and an easy browsing experience across phones, tablets and desktops.",
                'tags' => ['HTML', 'CSS', 'JavaScript', 'Responsive'],
                'icon' => 'palette',
                'color' => 'from-pink-500 to-rose-500',
                'image' => '/images/projects/hair-salon.jpg',
                'link' => 'https://ovidhub.github.io/Hair-Salon/',
                'github' => '#',
            ],
            [
                'title' => 'Cleaning Service Website',
                'description' => 'A conversion-focused marketing website for a professional cleaning company, designed to showcase services and generate booking enquiries.',
                'body' => "A marketing website for a professional cleaning company. It presents the company's services, builds credibility and makes it easy for visitors to request a quote or book a cleaning.\n\nThe site is responsive and fast, with a clear layout and strong calls to action that guide visitors toward getting in touch.",
                'tags' => ['HTML', 'CSS', 'JavaScript', 'Web Design'],
                'icon' => 'layout',
                'color' => 'from-sky-500 to-blue-500',
                'image' => '/images/projects/cleaning-service.jpg',
                'link' => 'https://ovidhub.github.io/cleaning-Service/',
                'github' => '#',
            ],
            [
                'title' => 'RubiVest — Investment Platform',
                'description' => 'An investment platform where users register, fund accounts, choose plans and track their returns from a personal dashboard.',
                'body' => "RubiVest is an online investment platform that lets users sign up, fund their accounts, select investment plans and monitor their returns from a personal dashboard. An admin back office manages users, plans, deposits and withdrawals.\n\nBuilt with Laravel and PHP, it focuses on secure authentication, clear reporting and a smooth experience for managing investments online.",
                'tags' => ['Laravel', 'PHP', 'JavaScript', 'Fintech'],
                'icon' => 'bar-chart',
                'color' => 'from-amber-500 to-orange-500',
                'image' => '/images/projects/rubivest.jpg',
                'link' => 'https://rubivest.com/',
                'github' => '#', // private repo
            ],
            [
                'title' => 'Corporate Company Profile Website',
                'description' => 'A professional company profile website presenting a business\'s services, portfolio and contact details with a polished, SEO-friendly design.',
                'body' => "A corporate website that presents a company's brand, services and portfolio in a professional, trustworthy way. It is structured for clarity and SEO so the business is easy to find and easy to contact.\n\nBuilt with a modern stack, it loads quickly, looks sharp on every device, and gives the company a strong online presence.",
                'tags' => ['Laravel', 'TypeScript', 'HTML', 'SEO'],
                'icon' => 'code',
                'color' => 'from-slate-600 to-slate-800',
                'image' => '/images/projects/company-profile.jpg',
                'link' => 'https://eymonkgroup.co.uk/',
                'github' => '#',
            ],
        ];

        foreach ($projects as $i => $project) {
            // An explicit slug wins, so a case study can keep a stable URL while its
            // title is still a placeholder.
            $slug = $project['slug'] ?? Str::slug($project['title']);

            $defaults = [
                'is_case_study' => false,
                'published' => true,
                'featured' => true,
            ];

            Project::updateOrCreate(
                ['slug' => $slug],
                array_merge($defaults, $project, [
                    'slug' => $slug,
                    'sort_order' => $i,
                ]),
            );
        }
    }
}
