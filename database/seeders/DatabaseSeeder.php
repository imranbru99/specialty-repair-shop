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
                'phone' => '(512) 555-0455',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@mendwright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0455',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bench@mendwright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0455',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Mendwright Specialty Fix',
            'company_phone' => '(512) 555-0455',
            'company_email' => 'hello@mendwright.example',
            'whatsapp' => '15125550455',
            'service_area' => 'Austin, Round Rock, Cedar Park, Pflugerville & metro',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Luggage Zipper Job', 'sku' => 'SP-LUG', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Lamp Rewire', 'sku' => 'SP-LAMP', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Electronics Triage', 'sku' => 'SP-ELEC', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Vacuum Service', 'sku' => 'SP-VAC', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 80, 'stock_qty' => 999],
            ['name' => 'Wheel Replace Pair', 'sku' => 'SP-WHL', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 60, 'stock_qty' => 999],
            ['name' => 'Zipper Assortment', 'sku' => 'PRT-ZIP', 'category' => 'inventory', 'unit_cost' => 3.5, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Vacuum Belt Lot', 'sku' => 'PRT-BELT', 'category' => 'inventory', 'unit_cost' => 2.2, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Lamp Cord Kit', 'sku' => 'PRT-CORD', 'category' => 'inventory', 'unit_cost' => 4.0, 'unit_price' => 0, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan.lee@example.com', 'phone' => '(512) 555-8501', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78723', 'address' => '5100 Manor Rd'],
            ['name' => 'Sam Ortiz', 'email' => 'sam@roundrockptas.example', 'phone' => '(512) 555-8510', 'company' => 'Round Rock PTA', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main'],
            ['name' => 'Casey Ng', 'email' => 'casey.ng@example.com', 'phone' => '(512) 555-8522', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '600 N Bell'],
            ['name' => 'Riley Fox', 'email' => 'ops@pfluglibrary.example', 'phone' => '(512) 555-8533', 'company' => 'Pflugerville Library', 'city' => 'Pflugerville', 'state' => 'TX', 'zip' => '78660', 'address' => '1000 Pfennig'],
            ['name' => 'Taylor Brooks', 'email' => 'taylor.brooks@example.com', 'phone' => '(512) 555-8544', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1800 E 6th'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Luggage zipper — Lee spinner', 'service_type' => 'luggage', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 1, 'title' => 'Lamp rewire — Round Rock PTA', 'service_type' => 'lamp', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 195],
            ['customer' => 2, 'title' => 'Vacuum belts — Ng', 'service_type' => 'vacuum', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 80],
            ['customer' => 3, 'title' => 'Wheel set — Library cart case', 'service_type' => 'wheel', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 60, 'final_amount' => 60],
            ['customer' => 4, 'title' => 'Electronics triage — Brooks speaker', 'service_type' => 'electronics', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 55, 'final_amount' => 55],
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
                    'notes' => 'Seeded demo job for Mendwright ERP.',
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
            ['title' => 'Intake — Lee luggage zipper'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Library wheel set'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When We Decline a Repair (On Purpose)',
                'excerpt' => 'Honesty saves money.',
                'cover' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80',
                'body' => "Mendwright writes go/no-go notes so Austin clients are not surprised mid-ticket.",
            ],
            [
                'title' => 'Luggage Wheels Need Model Photos',
                'excerpt' => 'Fits are not universal.',
                'cover' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
                'body' => "We hold wheel kits against the ticket until the axle matches.",
            ],
            [
                'title' => 'Lamp Rewires Start With Polarity',
                'excerpt' => 'Safety before shine.',
                'cover' => 'https://images.pexels.com/photos/162553/keys-workshop-mechanic-tools-162553.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "Every lamp ticket notes plug type and switch condition.",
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
            ['category' => 'issues', 'title' => 'Zipper fails again after repair', 'body' => "1. Check tooth alignment.
2. Verify slider size.
3. Reinforce tape ends.
4. Update CAPA on ticket."],
            ['category' => 'issues', 'title' => 'Vacuum still weak after belt', 'body' => "Inspect brush roll, filters, hose clog, retest suction."],
            ['category' => 'guides', 'title' => 'Specialty intake checklist', 'body' => "1. Bring chargers/accessories.
2. Note symptoms.
3. Photo serial if possible.
4. Ask for go/no-go estimate."],
            ['category' => 'guides', 'title' => 'From triage to pickup', 'body' => "Photo.
Triage.
Parts.
Bench.
Test.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create repair tickets.
3. Schedule intake and pickup.
4. Track parts bins.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: bench notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Parts bin shows zero for zipper', 'body' => "Recount assortment. Adjust inventory. Hold against open luggage jobs."],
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
