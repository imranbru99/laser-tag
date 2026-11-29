<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(512) 555-0261',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulseforgearena.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@pulseforgearena.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0261',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pulseforge Laser Arena',
            'company_phone' => '(512) 555-0261',
            'company_email' => 'hello@pulseforgearena.example',
            'whatsapp' => '15125550261',
            'service_area' => 'Austin, Round Rock, Cedar Park & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Open Play Session (per player)', 'sku' => 'LT-OPEN', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 999],
            ['name' => 'Private Arena Hour', 'sku' => 'LT-PRIV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Birthday Package (10)', 'sku' => 'LT-BDAY', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 299, 'stock_qty' => 999],
            ['name' => 'Corporate Team Block', 'sku' => 'LT-CORP', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'League Season Dues', 'sku' => 'LT-LGS', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Extra Vest Pack', 'sku' => 'EQ-VEST', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 8, 'stock_qty' => 40],
            ['name' => 'Glow Accessory Kit', 'sku' => 'SUP-GLOW', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 80],
            ['name' => 'Pack Battery Swap', 'sku' => 'EQ-BATT', 'category' => 'equipment', 'unit_cost' => 2, 'unit_price' => 5, 'stock_qty' => 120],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(512) 555-7101', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78758', 'address' => '9100 Research Blvd'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@roundrockptas.example', 'phone' => '(512) 555-7110', 'company' => 'Round Rock PTA', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 Palm Valley'],
            ['name' => 'Priya Nair', 'email' => 'ops@cedarparksales.org', 'phone' => '(512) 555-7199', 'company' => 'Cedar Park Sales', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '200 Buttercup Creek'],
            ['name' => 'Eli Vargas', 'email' => 'eli.vargas@example.com', 'phone' => '(512) 555-7188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78729', 'address' => '13300 Pond Springs'],
            ['name' => 'Tasha Moore', 'email' => 'tasha@techtrailhq.example', 'phone' => '(512) 555-7177', 'company' => 'Techtrail HQ', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78759', 'address' => '11500 Domain Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Open play — Chen birthday warm-up', 'service_type' => 'openplay', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 176],
            ['customer' => 1, 'title' => 'Birthday package — Round Rock PTA', 'service_type' => 'birthday', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 299],
            ['customer' => 2, 'title' => 'Corporate block — Cedar Park Sales', 'service_type' => 'corporate', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 450],
            ['customer' => 3, 'title' => 'League night — Vargas squad', 'service_type' => 'league', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Private buyout — Techtrail HQ', 'service_type' => 'private', 'status' => 'invoiced', 'sq_ft' => 16, 'quoted_amount' => 180, 'final_amount' => 180],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Pulseforge ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Arena briefing — Maya Chen party'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate walkthrough — Cedar Park Sales'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Cap Arena Capacity Without Killing Fun',
                'excerpt' => 'Player counts beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pulseforge publishes caps so Austin groups know if a Friday night still has room.",
            ],
            [
                'title' => 'Birthday Packages That Invoice Cleanly',
                'excerpt' => 'Room + packs + cake table as one job.',
                'cover' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We seed party bookings so the front desk does not rebuild the quote at check-in.",
            ],
            [
                'title' => 'League Standings Belong in the ERP',
                'excerpt' => 'Scores without spreadsheet chaos.',
                'cover' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1200&q=80',
                'body' => "Season dues and match results share the same customer record.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Pack not scoring mid-session', 'body' => "1. Swap pack from charged rack.
2. Log serial on the session.
3. Retire weak battery.
4. Rebrief the player."],
            ['category' => 'issues', 'title' => 'Party room double-booked', 'body' => "Check calendar holds, move overflow to secondary room, and note the change on the invoice."],
            ['category' => 'guides', 'title' => 'Prep checklist for first laser session', 'body' => "1. Closed-toe shoes.
2. Arrive 15 minutes early.
3. Waivers signed.
4. Confirm player count."],
            ['category' => 'guides', 'title' => 'From inquiry to league season dues', 'body' => "Tour.
Trial night.
Roster.
Dues invoice.
Standings update."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create session bookings.
3. Schedule arenas.
4. Track gear stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: briefing notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Session count disagrees with pack rack', 'body' => "Reconcile checked-out packs in Projects, mark retired units, and recount charged racks."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
