<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Job;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Voltara Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(512) 555-0100',
            ]
        );
        $admin->assignRole('admin');

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@voltaracharge.com'],
            [
                'name' => 'Priya Calderon',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0101',
            ]
        );
        $manager->assignRole('manager');

        $staff = User::query()->updateOrCreate(
            ['email' => 'crew@voltaracharge.com'],
            [
                'name' => 'Devon Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0102',
            ]
        );
        $staff->assignRole('staff');

        $images = config('brand.images');

        $services = [
            [
                'name' => 'Residential Level 2 Install',
                'slug' => 'residential-level-2-install',
                'tagline' => 'Hardwired or NEMA Level 2 overnight charging at home.',
                'summary' => 'Load calculation, permit, clean conduit runs, and app commissioning for single-family garages.',
                'body' => "Voltara sizes your circuit to the NEC, mounts a weather-appropriate Level 2 EVSE, and walks you through the manufacturer app so overnight charging just works.\n\nIdeal for Tesla, Ford, Rivian, Hyundai, and universal J1772 / NACS vehicles.\n\nIncludes optional load-management EVSE when your panel is near capacity.",
                'image_url' => $images['service_l2'],
                'starting_price' => 1295,
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Fleet & Multifamily Charging',
                'slug' => 'fleet-multifamily-charging',
                'tagline' => 'Multi-port bays for apartments, offices, and light fleets.',
                'summary' => 'Shared parking EVSE design with load management, signage, and utility coordination.',
                'body' => "When you need two to twelve ports, we design amp budgets, conduit banks, and networked chargers that property managers can monitor.\n\nGreat for HOA lots, small delivery fleets, and mixed-use Austin developments.",
                'image_url' => $images['service_fleet'],
                'starting_price' => 6800,
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Panel Upgrade & Circuit Prep',
                'slug' => 'panel-upgrade-circuit-prep',
                'tagline' => 'Right-size service before the charger goes on the wall.',
                'summary' => 'Main panel upgrades, subpanels, and dedicated 40–60A EV circuits.',
                'body' => "We inspect your existing service, quote transparent upgrade options, and schedule the utility disconnect when required.\n\nPair with a Level 2 install so the whole project is inspection-ready in one visit window.",
                'image_url' => $images['service_panel'],
                'starting_price' => 2450,
                'sort_order' => 3,
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        Post::query()->updateOrCreate(['slug' => 'level-2-vs-level-1-austin'], [
            'title' => 'Level 2 vs Level 1: What Austin Drivers Actually Need',
            'excerpt' => 'Overnight miles, garage wiring, and when a wall charger pays for itself.',
            'body' => "A standard 120V outlet (Level 1) may add only 3–5 miles per hour. Most Austin commuters want a full pack by morning—which means a dedicated 240V Level 2 circuit.\n\nVoltara maps your daily miles, panel capacity, and preferred charger brands before we drill a single hole. We also flag HOA and City of Austin permit notes early so install day stays predictable.",
            'cover_image' => $images['blog1'],
            'category' => 'planning',
            'author_name' => 'Priya Calderon',
            'published_at' => now()->subDays(12),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'load-calc-before-evse'], [
            'title' => 'Why We Run a Load Calculation Before Every EVSE',
            'excerpt' => 'Avoid nuisance trips—and failed inspections—with NEC math up front.',
            'body' => "Skipping the load calc is how chargers trip breakers or fail inspection. Voltara documents existing loads, HVAC, and kitchen circuits so your 40A or 48A EVSE shares the panel safely.\n\nIf capacity is tight, we recommend a panel upgrade or a smart EVSE with dynamic load management.",
            'cover_image' => $images['blog2'],
            'category' => 'process',
            'author_name' => 'Voltara Team',
            'published_at' => now()->subDays(5),
            'is_published' => true,
        ]);

        Post::query()->updateOrCreate(['slug' => 'garage-prep-checklist-ev'], [
            'title' => 'Garage Prep Checklist for Install Week',
            'excerpt' => 'Clear wall space, unlock gates, and know where the panel lives.',
            'body' => "Move vehicles and storage off the install wall, unlock the electrical panel, and note Wi-Fi strength if your charger needs cloud setup. We protect floors and leave the space broom-clean after commissioning.",
            'cover_image' => $images['blog3'],
            'category' => 'guides',
            'author_name' => 'Devon Hale',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        $kb = [
            [
                'title' => 'Charger won’t start after overnight install',
                'slug' => 'charger-wont-start',
                'category' => 'common_issues',
                'summary' => 'App pairing, breaker position, and pilot signal basics.',
                'body' => "Confirm the breaker is on, the EVSE LED status matches the manual, and the vehicle is unlocked for charging. Re-pair the app over Wi-Fi. If the pilot never engages, Voltara will recheck torque on terminals and GFCI / AFCI behavior.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Breaker trips when HVAC and charger overlap',
                'slug' => 'breaker-trips-hvac-overlap',
                'category' => 'common_issues',
                'summary' => 'Panel capacity issues show up as coincident loads.',
                'body' => "If trips only happen when AC and charging overlap, the panel may need load management or an upgrade. Do not upsize the EV breaker without a new calc—call Voltara for a revisit.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Step-by-step: Voltara install process',
                'slug' => 'step-by-step-voltara-install',
                'category' => 'guides',
                'summary' => 'From survey to commissioned charge.',
                'body' => "1. Site survey & load calc\n2. Permit / HOA packet\n3. Panel or circuit prep\n4. Conduit & EVSE mount\n5. Energize & app commission\n6. Punch-list walkthrough",
                'sort_order' => 1,
            ],
            [
                'title' => 'Homeowner prep checklist for install day',
                'slug' => 'homeowner-prep-install-day',
                'category' => 'guides',
                'summary' => 'Access, parking, and pets.',
                'body' => "Clear the install wall, unlock gates and the electrical panel, secure pets, and leave driveway access for our van. Wi-Fi credentials help if your EVSE needs cloud setup.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Admin manual: logging a new charger job',
                'slug' => 'admin-manual-new-job',
                'category' => 'admin_manual',
                'summary' => 'ERP steps for managers.',
                'body' => "1. Create or select Customer\n2. Add Job with status Estimate\n3. Schedule Appointment (site survey)\n4. After approval, move Job to Scheduled and assign electrician\n5. Create Invoice draft when materials are pulled\n6. Record Payments as deposits clear",
                'sort_order' => 1,
            ],
            [
                'title' => 'Admin manual: EVSE inventory reorder cues',
                'slug' => 'admin-manual-inventory',
                'category' => 'admin_manual',
                'summary' => 'Keep chargers, breakers, and wire stocked.',
                'body' => "Check Products weekly. Reorder when stock_qty falls below 4 for Level 2 EVSE units or 12 for 50A breakers. Tag low stock in notes for the next supply run.",
                'sort_order' => 2,
            ],
            [
                'title' => 'Troubleshooting: AI chat returns FAQ only',
                'slug' => 'troubleshoot-ai-faq-only',
                'category' => 'troubleshooting',
                'summary' => 'Missing API keys fall back to demo knowledge.',
                'body' => "Set OPENAI_API_KEY or GEMINI_API_KEY in .env. Until then, the chatbot answers from Voltara FAQ content—which is intentional for local demos.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Troubleshooting: invoice balance still open',
                'slug' => 'troubleshoot-invoice-balance',
                'category' => 'troubleshooting',
                'summary' => 'Payments must be logged against the invoice.',
                'body' => "Create a Payment linked to the Invoice. Update amount_paid and status to partial/paid. Jobs can complete while a balance remains—don't confuse status fields.",
                'sort_order' => 2,
            ],
        ];

        foreach ($kb as $article) {
            KnowledgeArticle::query()->updateOrCreate(['slug' => $article['slug']], $article + ['is_published' => true]);
        }

        $products = [
            ['name' => 'Level 2 EVSE 48A Hardwired', 'sku' => 'EVSE-L2-48-HW', 'category' => 'chargers', 'unit_cost' => 420, 'unit_price' => 780, 'stock_qty' => 14],
            ['name' => 'Level 2 EVSE 40A Plug-in', 'sku' => 'EVSE-L2-40-PL', 'category' => 'chargers', 'unit_cost' => 310, 'unit_price' => 590, 'stock_qty' => 18],
            ['name' => '50A Dual Pole Breaker', 'sku' => 'BRK-50-DP', 'category' => 'electrical', 'unit_cost' => 28, 'unit_price' => 54, 'stock_qty' => 40],
            ['name' => '6 AWG THHN Copper (per ft)', 'sku' => 'WIRE-6-THHN', 'category' => 'electrical', 'unit_cost' => 1.85, 'unit_price' => 3.40, 'stock_qty' => 850],
            ['name' => 'NEMA 14-50 Receptacle Kit', 'sku' => 'NEMA-1450-KIT', 'category' => 'hardware', 'unit_cost' => 42, 'unit_price' => 89, 'stock_qty' => 22],
            ['name' => 'Outdoor Pedestal Mount', 'sku' => 'MNT-PED-01', 'category' => 'hardware', 'unit_cost' => 165, 'unit_price' => 320, 'stock_qty' => 8],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + [
                'description' => 'Voltara shop stock for EV charger installs.',
                'unit' => 'each',
                'is_active' => true,
            ]);
        }

        $customer = Customer::query()->updateOrCreate(
            ['email' => 'alex.rivera@example.com'],
            [
                'name' => 'Alex Rivera',
                'phone' => '(512) 555-0199',
                'address' => '914 East Cesar Chavez St',
                'city' => 'Austin',
                'state' => 'TX',
                'zip' => '78702',
                'notes' => 'Wants hardwired 48A Level 2 in garage; Rivian R1T.',
            ]
        );

        $customer2 = Customer::query()->updateOrCreate(
            ['email' => 'morgan.chen@example.com'],
            [
                'name' => 'Morgan Chen',
                'phone' => '(512) 555-0177',
                'address' => '2200 Domain Dr',
                'city' => 'Austin',
                'state' => 'TX',
                'zip' => '78758',
            ]
        );

        $job = Job::query()->updateOrCreate(
            ['job_number' => 'VC-2142'],
            [
                'customer_id' => $customer->id,
                'assigned_to' => $staff->id,
                'title' => 'East Austin – 48A Level 2 hardwired',
                'description' => 'Load calc complete; 50A breaker, 6 AWG run, wall mount EVSE.',
                'service_type' => 'level2',
                'status' => 'in_progress',
                'priority' => 'high',
                'address' => $customer->address.', '.$customer->city,
                'start_date' => now()->subDays(1)->toDateString(),
                'due_date' => now()->addDays(2)->toDateString(),
                'estimated_value' => 1850,
                'actual_value' => 0,
            ]
        );

        Job::query()->updateOrCreate(
            ['job_number' => 'VC-2148'],
            [
                'customer_id' => $customer2->id,
                'assigned_to' => $manager->id,
                'title' => 'Domain – 4-port multifamily bay',
                'service_type' => 'fleet',
                'status' => 'estimate',
                'priority' => 'normal',
                'address' => $customer2->address.', '.$customer2->city,
                'start_date' => now()->addDays(10)->toDateString(),
                'due_date' => now()->addDays(25)->toDateString(),
                'estimated_value' => 16400,
            ]
        );

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-3401'],
            [
                'customer_id' => $customer->id,
                'job_id' => $job->id,
                'issue_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(12)->toDateString(),
                'status' => 'partial',
                'subtotal' => 1850,
                'tax' => 0,
                'total' => 1850,
                'amount_paid' => 600,
                'notes' => 'Deposit received; balance due at completion.',
            ]
        );

        Payment::query()->updateOrCreate(
            ['reference' => 'DEP-3401'],
            [
                'invoice_id' => $invoice->id,
                'amount' => 600,
                'method' => 'card',
                'paid_at' => now()->subDays(2)->toDateString(),
                'notes' => 'Project deposit',
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer->id,
                'title' => 'East Austin Level 2 install',
            ],
            [
                'job_id' => $job->id,
                'assigned_to' => $staff->id,
                'type' => 'install',
                'status' => 'scheduled',
                'starts_at' => now()->addDay()->setTime(8, 0),
                'ends_at' => now()->addDay()->setTime(14, 0),
                'location' => $customer->address,
            ]
        );

        Appointment::query()->updateOrCreate(
            [
                'customer_id' => $customer2->id,
                'title' => 'Site survey – Domain multifamily',
            ],
            [
                'assigned_to' => $manager->id,
                'type' => 'site_survey',
                'status' => 'scheduled',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 30),
                'location' => $customer2->address,
            ]
        );

        Setting::setValue('company_name', config('brand.name'));
        Setting::setValue('phone', config('brand.phone'));
        Setting::setValue('email', config('brand.email'));
        Setting::setValue('address', config('brand.address'));
        Setting::setValue('whatsapp', config('brand.whatsapp'));

        $this->call(BusinessOpsSeeder::class);
    }
}
