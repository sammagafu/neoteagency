<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (filled($adminEmail) && filled($adminPassword)) {
            User::query()->updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => env('ADMIN_NAME', 'Neote Admin'),
                    'password' => Hash::make($adminPassword),
                    'email_verified_at' => now(),
                ]
            );
        }

        SiteSetting::setMany([
            'site_name' => 'Neotelabs',
            'tagline' => 'We innovate',
            'hero_headline' => 'We bridge the gap between products and customers',
            'hero_subheadline' => 'A digital growth partner turning brand ambition into experiences that convert.',
            'about_blurb' => 'We are a young and creative team dedicated to raise the bar of your product just a bit higher to the top position in the market.',
            'email' => 'info@neotelabs.co.tz',
            'phone' => '+255 788 419 991',
            'address' => '4th floor, Tiger Tower, Kinondoni Manyanya, Dar es Salaam — Tanzania',
            'twitter' => 'https://twitter.com',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'linkedin' => 'https://linkedin.com',
        ]);

        // Replace legacy service set with company-profile capabilities
        Service::query()->delete();

        $services = [
            [
                'title' => 'Strategy',
                'description' => 'Market clarity, positioning, and growth systems that set direction before craft begins.',
                'items' => [
                    'Market Research and Analysis',
                    'Marketing Strategy Development',
                    'Consumer Behavior Insights',
                    'Product Positioning',
                    'Value Proposition / USP',
                    'Customer Road Map',
                    'Online Marketing Strategy',
                ],
                'sort_order' => 1,
            ],
            [
                'title' => 'Branding & Design',
                'description' => 'Brand systems and experiences that feel inevitable across every touchpoint.',
                'items' => [
                    'Marketing Collateral',
                    'Branding Materials',
                    'Packaging Design',
                    'Advertisements',
                    'UI & UX Design',
                    'Customer Experience Design',
                ],
                'sort_order' => 2,
            ],
            [
                'title' => 'Technology',
                'description' => 'Full-stack builds, prototypes, and platforms engineered for performance and scale.',
                'items' => [
                    'Technical Strategy',
                    'Full-Stack Development',
                    'Quality Assurance',
                    'Interactive Prototyping',
                    'Tech Support and Maintenance',
                    'Applications Development',
                    'Cloud Computing & Cybersecurity',
                ],
                'sort_order' => 3,
            ],
            [
                'title' => 'Content Creation',
                'description' => 'Stories, video, and channels that earn attention and keep audiences coming back.',
                'items' => [
                    'Video Content Creation',
                    'Scriptwriting',
                    'Editing and Post-production',
                    'Animations',
                    'Content Strategy',
                    'Podcasts',
                ],
                'sort_order' => 4,
            ],
            [
                'title' => 'Events & Experience',
                'description' => 'Live and virtual moments designed for engagement, promotion, and lasting impact.',
                'items' => [
                    'Webinar Planning and Execution',
                    'Virtual Event Management',
                    'Promotion and Audience Engagement',
                    'Event Management',
                ],
                'sort_order' => 5,
            ],
            [
                'title' => 'Public Relations',
                'description' => 'Reputation, media, and narrative systems that keep brands trusted and visible.',
                'items' => [
                    'Media Relations',
                    'Press Releases',
                    'Crisis Communication',
                    'Event Promotion',
                    'Reputation Management',
                ],
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($service['title'])],
                array_merge($service, ['is_active' => true])
            );
        }

        $uiux = ProjectCategory::query()->firstOrCreate(['name' => 'UI/UX']);
        $product = ProjectCategory::query()->firstOrCreate(['name' => 'Product']);
        $branding = ProjectCategory::query()->firstOrCreate(['name' => 'Branding']);
        $illustration = ProjectCategory::query()->firstOrCreate(['name' => 'Illustration']);

        $tasklyClient = Client::query()->updateOrCreate(
            ['email' => 'hello@taskly.example'],
            ['name' => 'Amina Okello', 'company' => 'Taskly', 'phone' => '+255700000001', 'is_active' => true]
        );
        $cityArtsClient = Client::query()->updateOrCreate(
            ['email' => 'ops@cityarts.example'],
            ['name' => 'James Mushi', 'company' => 'City Arts', 'phone' => '+255700000002', 'is_active' => true]
        );

        $projects = [
            [
                'title' => 'Taskly Dashboard',
                'client' => 'Taskly',
                'client_id' => $tasklyClient->id,
                'skills' => 'UI/UX, Product Design',
                'cover' => 'images/portfolio/work-1.png',
                'categories' => [$uiux->id],
                'featured' => true,
                'weekly' => true,
                'monthly' => true,
                'progress' => 72,
                'status' => 'In progress',
                'summary' => 'Shipped the analytics widgets and tightened mobile navigation. Next: onboarding flow QA.',
                'excerpt' => 'Turning a complex productivity suite into a calm, decisive command center for modern teams.',
                'headline' => 'Helping a fast-growing productivity brand turn complexity into clarity — and give every team a dashboard that feels inevitable.',
                'challenge' => 'Taskly had outgrown its first product UI. Power users loved the depth, but new teams bounced. The brand needed a product experience that felt premium without burying the workflows that made Taskly valuable.',
                'approach' => 'We audited the product end-to-end, mapped jobs-to-be-done with real teams, and rebuilt the information architecture around outcomes — not features. A new visual system, denser data patterns, and a guided onboarding flow shipped together.',
                'quote' => 'You don’t rebuild a product people already love. You find the friction and give the craft room to breathe.',
                'quote_author' => 'Amina Okello, Head of Product · Taskly',
                'content' => '<h2>Product design and systems, in sync</h2><p>We partnered with Taskly to redefine how teams see work. Research informed every milestone — from navigation to analytics widgets — while a shared design system kept engineering and design moving in lockstep.</p><h3>Clarity over clutter</h3><p>We reduced cognitive load with progressive disclosure, stronger hierarchy, and empty states that teach. The result is a product experience that feels intentional: clear for customers, distinctive in market, and ready to scale.</p><h3>Built for the next chapter</h3><p>Mobile navigation, onboarding QA, and performance budgets were treated as first-class work — not afterthoughts — so the launch could grow without rework.</p>',
                'results' => [
                    ['value' => '+38%', 'label' => 'Task completion'],
                    ['value' => '2.1×', 'label' => 'Weekly active use'],
                    ['value' => '-27%', 'label' => 'Support tickets'],
                    ['value' => '4.8', 'label' => 'NPS after launch'],
                ],
            ],
            [
                'title' => 'Film & Art Festival',
                'client' => 'City Arts',
                'client_id' => $cityArtsClient->id,
                'skills' => 'Product, Branding',
                'cover' => 'images/portfolio/work-2.png',
                'categories' => [$product->id],
                'featured' => true,
                'weekly' => true,
                'monthly' => false,
                'progress' => 55,
                'status' => 'Design review',
                'summary' => 'Festival landing page and ticketing UX locked. Content migration starts next week.',
                'excerpt' => 'A digital front door for culture — built to convert curiosity into tickets.',
                'headline' => 'Giving a city arts festival a digital presence as ambitious as the program itself.',
                'challenge' => 'City Arts needed a festival platform that could carry brand, program, and ticketing without feeling like three different websites stitched together.',
                'approach' => 'We unified brand and product into one narrative system: expressive typography for the story, a frictionless ticket path for the conversion, and content patterns that scale across venues and years.',
                'quote' => 'Culture deserves a product experience that feels like an event — not a form.',
                'quote_author' => 'James Mushi, Operations · City Arts',
                'content' => '<h2>Brand, program, and tickets as one story</h2><p>We designed a festival experience that starts with atmosphere and ends with a confirmed seat. Editorial layouts showcase films and installations; modular ticket flows keep mobile conversion sharp.</p><h3>A familiar rhythm for launches</h3><p>Program drops, artist spotlights, and venue guides share one design language — so the festival can publish weekly without reinventing the page each time.</p>',
                'results' => [
                    ['value' => '+64%', 'label' => 'Ticket conversions'],
                    ['value' => '18k', 'label' => 'Unique visitors'],
                    ['value' => '3.4×', 'label' => 'Social shares'],
                    ['value' => '92%', 'label' => 'Mobile sessions'],
                ],
            ],
            [
                'title' => 'Dark Wishky Wine',
                'client' => 'Wishky',
                'client_id' => null,
                'skills' => 'Branding, Packaging',
                'cover' => 'images/portfolio/work-3.png',
                'categories' => [$branding->id],
                'featured' => true,
                'weekly' => false,
                'monthly' => false,
                'progress' => 100,
                'status' => 'Launched',
                'summary' => 'Brand system delivered and signed off.',
                'excerpt' => 'A premium spirits system built for shelf impact and lasting recognition.',
                'headline' => 'Repositioning a spirits brand for the premium shelf — with packaging that stops the hand mid-reach.',
                'challenge' => 'Wishky wanted to step into a more premium tier without losing the nocturnal, rebellious energy that defined the brand.',
                'approach' => 'We rebuilt the brand system from mark to materials: a darker palette, tactile print finishes, and packaging architecture that scales across SKUs while staying unmistakably Wishky.',
                'quote' => 'Premium isn’t louder. It’s more certain.',
                'quote_author' => 'Creative Direction · Neotelabs',
                'content' => '<h2>Identity and packaging, developed together</h2><p>Brand and product development moved in parallel so hang tags, labels, and secondary packaging spoke the same language from day one.</p><h3>Designed for the shelf and the story</h3><p>Photography guidelines, typography rules, and a short brand book equipped the Wishky team to extend the system across campaigns without dilution.</p>',
                'results' => [
                    ['value' => '+51%', 'label' => 'Shelf recognition'],
                    ['value' => '3 SKUs', 'label' => 'Packaging system'],
                    ['value' => '+22%', 'label' => 'Premium price mix'],
                    ['value' => '12', 'label' => 'Retail placements'],
                ],
            ],
            [
                'title' => 'Swiss Style Poster',
                'client' => 'Studio Swiss',
                'client_id' => null,
                'skills' => 'Illustration',
                'cover' => 'images/portfolio/work-4.png',
                'categories' => [$illustration->id],
                'featured' => false,
                'weekly' => false,
                'monthly' => false,
                'progress' => 40,
                'status' => 'In progress',
                'summary' => null,
                'excerpt' => 'A modular poster language for exhibitions that travel.',
                'headline' => 'Crafting a Swiss-inspired poster system that stays sharp across cities and formats.',
                'challenge' => 'Studio Swiss needed a visual system flexible enough for touring exhibitions without losing the precision of classic Swiss design.',
                'approach' => 'We built a modular grid, type hierarchy, and illustration kit that can recompose for each city while remaining instantly recognizable.',
                'quote' => 'Constraint is not the enemy of expression — it is the instrument.',
                'quote_author' => 'Studio Swiss',
                'content' => '<h2>A system that travels</h2><p>Twenty-four poster variants, six cities, one disciplined visual language. Print QA and on-brand production standards kept every drop exhibition-ready.</p>',
                'results' => [
                    ['value' => '24', 'label' => 'Poster variants'],
                    ['value' => '6', 'label' => 'Exhibition cities'],
                    ['value' => '100%', 'label' => 'On-brand print QA'],
                ],
            ],
            [
                'title' => 'Liarch Architecture Firm',
                'client' => 'Liarch',
                'client_id' => null,
                'skills' => 'UI/UX, Web',
                'cover' => 'images/portfolio/work-5.png',
                'categories' => [$uiux->id],
                'featured' => false,
                'weekly' => false,
                'monthly' => false,
                'progress' => 30,
                'status' => 'Discovery',
                'summary' => null,
                'excerpt' => 'A digital portfolio that sells space the way architects talk about light.',
                'headline' => 'Building a digital presence for an architecture practice that treats the website like a gallery — and a sales engine.',
                'challenge' => 'Liarch’s previous site buried the work. Prospects needed to feel the projects — and still find a clear path to inquire.',
                'approach' => 'We designed a project-led experience with cinematic imagery, precise typography, and a performance-first build so the gallery loads as beautifully on mobile as it does on desktop.',
                'quote' => 'Architecture is experienced in sequence. The site should be too.',
                'quote_author' => 'Principal Architect · Liarch',
                'content' => '<h2>Gallery first, conversion always</h2><p>Case study templates, inquiry flows, and a ruthless performance budget turned the portfolio into a quiet but effective growth channel.</p>',
                'results' => [
                    ['value' => '+45%', 'label' => 'Inquiry rate'],
                    ['value' => '1.8s', 'label' => 'LCP on mobile'],
                    ['value' => '3×', 'label' => 'Project views'],
                    ['value' => '40%', 'label' => 'Bounce reduction'],
                ],
            ],
            [
                'title' => 'FG Print Brand',
                'client' => 'FG Print',
                'client_id' => null,
                'skills' => 'Branding, Motion',
                'cover' => 'images/portfolio/work-6.png',
                'categories' => [$branding->id],
                'featured' => false,
                'weekly' => false,
                'monthly' => false,
                'progress' => 20,
                'status' => 'Kickoff',
                'summary' => null,
                'excerpt' => 'Motion-led branding for a print house ready to look like the future.',
                'headline' => 'Giving a print studio a brand system that moves — literally — across screens and paper.',
                'challenge' => 'FG Print’s craft was world-class; the brand still looked like a local shop. They needed identity and motion that matched the quality of the work.',
                'approach' => 'We authored a bold mark, type system, and motion language that translates from social drops to packaging proofs without losing energy.',
                'quote' => 'Print is physical. The brand should feel that way even when it moves.',
                'quote_author' => 'Founder · FG Print',
                'content' => '<h2>Identity with a pulse</h2><p>Eight motion assets, a campaign toolkit, and brand guidelines now keep FG Print consistent from pitch to press check.</p>',
                'results' => [
                    ['value' => '+33%', 'label' => 'Brand recall'],
                    ['value' => '8', 'label' => 'Motion assets'],
                    ['value' => '2×', 'label' => 'Campaign reach'],
                ],
            ],
        ];

        foreach ($projects as $index => $item) {
            $project = Project::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['title'])],
                [
                    'title' => $item['title'],
                    'client' => $item['client'],
                    'client_id' => $item['client_id'],
                    'skills' => $item['skills'],
                    'cover' => $item['cover'],
                    'excerpt' => $item['excerpt'],
                    'headline' => $item['headline'],
                    'challenge' => $item['challenge'],
                    'approach' => $item['approach'],
                    'quote' => $item['quote'],
                    'quote_author' => $item['quote_author'],
                    'results' => $item['results'],
                    'content' => $item['content'],
                    'is_featured' => $item['featured'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                    'published_at' => now()->subDays(30 - $index),
                    'auto_weekly_report' => $item['weekly'],
                    'auto_monthly_report' => $item['monthly'],
                    'progress_percent' => $item['progress'],
                    'report_status' => $item['status'],
                    'report_summary' => $item['summary'],
                ]
            );
            $project->categories()->sync($item['categories']);
        }

        $growth = InsightCategory::query()->firstOrCreate(['name' => 'Growth']);
        $design = InsightCategory::query()->firstOrCreate(['name' => 'Design']);
        $tech = InsightCategory::query()->firstOrCreate(['name' => 'Technology']);

        $insights = [
            [
                'title' => 'Closing the gap between product and customer',
                'excerpt' => 'Why the strongest digital products begin with audience truth — not feature lists.',
                'cover' => 'images/portfolio/work-1.png',
                'categories' => [$growth->id],
            ],
            [
                'title' => 'Design systems that survive real teams',
                'excerpt' => 'How to keep brand consistency without slowing product velocity.',
                'cover' => 'images/portfolio/work-2.png',
                'categories' => [$design->id],
            ],
            [
                'title' => 'Building for cPanel without compromising craft',
                'excerpt' => 'A practical look at shipping modern Laravel experiences on shared hosting.',
                'cover' => 'images/portfolio/work-3.png',
                'categories' => [$tech->id],
            ],
        ];

        foreach ($insights as $index => $item) {
            $insight = Insight::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['title'])],
                [
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'cover' => $item['cover'],
                    'content' => '<p>'.$item['excerpt'].'</p><p>At Neotelabs we treat insight as a working tool — something that shapes briefs, critiques, and launches. This piece captures how we think about the problem and the moves that tend to work in market.</p>',
                    'is_published' => true,
                    'published_at' => now()->subDays(10 - $index),
                ]
            );
            $insight->categories()->sync($item['categories']);
        }

        $team = [
            ['name' => 'Stephan Bowie', 'role' => 'Designer', 'photo' => 'images/team/team-1-m.png', 'sort_order' => 1],
            ['name' => 'Robert Downey Jr', 'role' => 'Developer', 'photo' => 'images/team/team-2-m.png', 'sort_order' => 2],
            ['name' => 'Laura Cox', 'role' => 'Strategy Lead', 'photo' => 'images/team/team-3-m.png', 'sort_order' => 3],
            ['name' => 'Alex Rivera', 'role' => 'Product Designer', 'photo' => 'images/team/team-4-m.png', 'sort_order' => 4],
        ];

        foreach ($team as $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                array_merge($member, [
                    'bio' => 'Part of the Neotelabs crew — creative, go-getter, results-obsessed.',
                    'is_active' => true,
                ])
            );
        }
    }
}
