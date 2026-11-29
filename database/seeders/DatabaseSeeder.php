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
                'phone' => '(602) 555-0955',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearaxistox.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0955',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@clearaxistox.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0955',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearaxis Toxicology Lab',
            'company_phone' => '(602) 555-0955',
            'company_email' => 'hello@clearaxistox.example',
            'whatsapp' => '16025550955',
            'service_area' => 'Phoenix, Scottsdale, Tempe & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Workplace Urine Screen', 'sku' => 'CA-URN', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Oral-Fluid Program Visit', 'sku' => 'CA-ORL', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Confirmatory LC-MS', 'sku' => 'CA-LCMS', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Chain-of-Custody Collection', 'sku' => 'CA-COC', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'MRO Result Review', 'sku' => 'CA-MRO', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Random-Pool Scheduling', 'sku' => 'CA-RND', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 70, 'stock_qty' => 999],
            ['name' => 'Urine Collection Kit', 'sku' => 'CA-KIT', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Custody Form Pack', 'sku' => 'CA-FRM', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 300],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Miles', 'email' => 'jordan@example.com', 'phone' => '(602) 555-7901', 'company' => 'Desert Fleet Logistics', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85018', 'address' => '3200 E Camelback Rd'],
            ['name' => 'Priya Nair', 'email' => 'priya@valleybuild.example', 'phone' => '(480) 555-7910', 'company' => 'Valley Build Contractors', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '2000 E Rio Salado Pkwy'],
            ['name' => 'Sam Ortega', 'email' => 'ops@scottsdalehr.org', 'phone' => '(480) 555-7999', 'company' => 'Scottsdale Hospitality Group', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7300 E Indian School Rd'],
            ['name' => 'Riley Chen', 'email' => 'riley.chen@example.com', 'phone' => '(602) 555-4188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '120 N Center St'],
            ['name' => 'Aisha Brooks', 'email' => 'aisha@eastvalleyops.example', 'phone' => '(480) 555-4177', 'company' => 'East Valley Operations', 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85225', 'address' => '250 S Arizona Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Urine screen batch — Desert Fleet', 'service_type' => 'urine', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 1020],
            ['customer' => 1, 'title' => 'LC-MS confirm — Valley Build', 'service_type' => 'confirm', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 640],
            ['customer' => 2, 'title' => 'Oral-fluid program — Scottsdale HR', 'service_type' => 'oral', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 2200],
            ['customer' => 3, 'title' => 'Custody collection — Chen', 'service_type' => 'custody', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'MRO review — East Valley Ops', 'service_type' => 'mro', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 160, 'final_amount' => 160],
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
                    'notes' => 'Seeded demo job for Clearaxis ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Collection — Desert Fleet'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'collection',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'MRO review — Valley Build'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Chain-of-Custody Forms Belong on the Case Board',
                'excerpt' => 'Broken seals kill cases.',
                'cover' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearaxis stores seal numbers before the collection kit opens.",
            ],
            [
                'title' => 'Confirmatory LC-MS Without Mystery ETAs',
                'excerpt' => 'Employers need clocks.',
                'cover' => 'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish confirmatory run windows beside the invoice file.",
            ],
            [
                'title' => 'Random Pools That Stay Defensible',
                'excerpt' => 'Selection logs matter.',
                'cover' => 'https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Random-pool jobs attach selection timestamps employers can audit.",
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
            ['category' => 'issues', 'title' => 'Custody form incomplete at intake', 'body' => "1. Pause accession.
2. Contact collector.
3. Document discrepancy.
4. Hold testing until verified."],
            ['category' => 'issues', 'title' => 'Urine kit stock low', 'body' => "Check open collections still holding kits. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First workplace toxicology program checklist', 'body' => "1. Confirm panel menu.
2. Train collectors.
3. Schedule random pools.
4. Book MRO coverage."],
            ['category' => 'guides', 'title' => 'From collection to MRO final', 'body' => "Collection.
Screen.
Confirm if needed.
MRO review.
Employer report.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add employers/donors.
2. Create collection cases.
3. Schedule collections and MRO slots.
4. Track kits and custody forms.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: collections, inventory, invoices, scheduling.
Staff: collector and front-desk updates."],
            ['category' => 'troubleshoot', 'title' => 'Custody form pack stock shows zero', 'body' => "Check open collections still holding packs. Return unused. Adjust after count."],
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
    }
}
