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
                'phone' => '(303) 555-0172',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@peopleledgerhr.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0172',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'consult@peopleledgerhr.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0172',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Peopleledger HR',
            'company_phone' => '(303) 555-0172',
            'company_email' => 'hello@peopleledgerhr.example',
            'whatsapp' => '13035550172',
            'service_area' => 'Denver, Boulder, Colorado Springs & Front Range hybrids',
            'tax_rate' => '8.81',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Handbook Project Kit', 'sku' => 'HR-HAND-KIT', 'category' => 'service', 'unit_cost' => 3500, 'unit_price' => 7800, 'stock_qty' => 25],
            ['name' => 'Comp Band Workshop Day', 'sku' => 'HR-COMP-DAY', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 3600, 'stock_qty' => 30],
            ['name' => 'Manager Coaching Seat (mo)', 'sku' => 'HR-COACH', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 1200, 'stock_qty' => 40],
            ['name' => 'Performance Cycle Setup', 'sku' => 'HR-PERF', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 4800, 'stock_qty' => 20],
            ['name' => 'Workshop Print Pack', 'sku' => 'HR-PRINT', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 80],
            ['name' => 'Policy Template Bundle', 'sku' => 'HR-TMPL', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 60],
            ['name' => 'DEI Review Sprint', 'sku' => 'HR-DEI', 'category' => 'service', 'unit_cost' => 2800, 'unit_price' => 5600, 'stock_qty' => 15],
            ['name' => 'Fractional Ops Retainer', 'sku' => 'HR-FRAC', 'category' => 'service', 'unit_cost' => 4000, 'unit_price' => 8500, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@peakstack.example', 'phone' => '(303) 555-3301', 'company' => 'Peakstack Software', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1800 Larimer St'],
            ['name' => 'Marcus Cole', 'email' => 'marcus@boulderbrew.example', 'phone' => '(303) 555-3310', 'company' => 'Boulder Brew Co', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1400 Pearl St'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@springsclinic.example', 'phone' => '(719) 555-3399', 'company' => 'Springs Clinic Group', 'city' => 'Colorado Springs', 'state' => 'CO', 'zip' => '80903', 'address' => '100 N Tejon'],
            ['name' => 'Derek Hale', 'email' => 'derek.hale@example.com', 'phone' => '(303) 555-3388', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2500 Larimer St'],
            ['name' => 'Amira Khan', 'email' => 'amira@frontrangeops.example', 'phone' => '(303) 555-3377', 'company' => 'Front Range Ops', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80237', 'address' => '7800 E Orchard Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Handbook rebuild — Peakstack', 'service_type' => 'handbook', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 7800],
            ['customer' => 1, 'title' => 'Comp bands — Boulder Brew', 'service_type' => 'comp', 'status' => 'in_progress', 'sq_ft' => 85, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'Manager coaching — Springs Clinic', 'service_type' => 'coach', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 3600],
            ['customer' => 3, 'title' => 'Performance cycle — Hale', 'service_type' => 'perf', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 4800, 'final_amount' => 4700],
            ['customer' => 4, 'title' => 'Fractional ops — Front Range', 'service_type' => 'fractional', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 8500, 'final_amount' => 8500],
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
                    'notes' => 'Seeded demo job for Peopleledger ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.81/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2) : 0,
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
            ['title' => 'Handbook kickoff — Peakstack'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Coaching seat — Springs Clinic'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'coaching',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Handbooks Managers Actually Open',
                'excerpt' => 'Short beats encyclopedic.',
                'cover' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=80',
                'body' => "Peopleledger writes policies around the moments managers need answers — hiring, leave, and feedback.",
            ],
            [
                'title' => 'Pay Bands Without the Panic',
                'excerpt' => 'Rollout scripts matter as much as numbers.',
                'cover' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
                'body' => "We give managers language for raises so compensation talks stay grounded.",
            ],
            [
                'title' => 'Fractional HR That Leaves Artifacts',
                'excerpt' => 'Office hours should produce docs.',
                'cover' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Retainers log decisions and templates so you are not restarting from zero next quarter.",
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
            ['category' => 'issues', 'title' => 'Manager ignoring new handbook section', 'body' => "1. Confirm they have the latest PDF.
2. Run a 20-minute walkthrough.
3. Add FAQ notes.
4. Log follow-up on the engagement."],
            ['category' => 'issues', 'title' => 'Comp band contested in calibration', 'body' => "Pause decisions, re-open market notes, document exceptions, then re-calibrate."],
            ['category' => 'guides', 'title' => 'Prep for a handbook project', 'body' => "1. Share current policies.
2. List states you hire in.
3. Name a legal reviewer.
4. Book manager Q&A."],
            ['category' => 'guides', 'title' => 'From consult to coaching retainer', 'body' => "Consult.
Scope.
Deliverables.
Workshop.
Coach.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an engagement.
3. Schedule coaching.
4. Track workshop kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: engagements, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Workshop kit inventory shows zero', 'body' => "Return kits on completed workshops. Adjust after count. Check open engagements holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
