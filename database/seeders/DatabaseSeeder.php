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
                'phone' => '(512) 555-0164',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bloomcoilyoga.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0164',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@bloomcoilyoga.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0164',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bloomcoil Prenatal Yoga',
            'company_phone' => '(512) 555-0164',
            'company_email' => 'hello@bloomcoilyoga.example',
            'whatsapp' => '15125550164',
            'service_area' => 'Austin, Round Rock, Cedar Park, South Congress & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Class Pack 8', 'sku' => 'YG-PACK8', 'category' => 'service', 'unit_cost' => 96, 'unit_price' => 168, 'stock_qty' => 999],
            ['name' => 'Drop-In Class', 'sku' => 'YG-DROP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Private Session 60', 'sku' => 'YG-PRIV', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Partner Workshop Seat', 'sku' => 'YG-PART', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Yoga Mat Loan', 'sku' => 'EQ-MAT', 'category' => 'equipment', 'unit_cost' => 3, 'unit_price' => 8, 'stock_qty' => 40],
            ['name' => 'Bolster Kit', 'sku' => 'EQ-BOL', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 10, 'stock_qty' => 25],
            ['name' => 'Props Bundle Sale', 'sku' => 'SUP-PROP', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 30],
            ['name' => 'Studio Hour Rental', 'sku' => 'YG-RENT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Quinn', 'email' => 'riley@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S 1st St'],
            ['name' => 'Tasha Reed', 'email' => 'tasha@southcongbirth.com', 'phone' => '(512) 555-3310', 'company' => 'South Cong Birth Circle', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 S Lamar Blvd'],
            ['name' => 'Omar Hale', 'email' => 'ops@roundrockparents.org', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Parents', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '201 E Main St'],
            ['name' => 'Gina Park', 'email' => 'gina.park@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 E Whitestone Blvd'],
            ['name' => 'Devon Blake', 'email' => 'devon@austinbirth.edu', 'phone' => '(512) 555-3177', 'company' => 'Austin Birth Educators', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '301 Congress Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Class pack 8 — Quinn', 'service_type' => 'group', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 168],
            ['customer' => 1, 'title' => 'Private series — Reed', 'service_type' => 'private', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Partner workshop — Hale group', 'service_type' => 'partner', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 780],
            ['customer' => 3, 'title' => 'Restorative block — Park', 'service_type' => 'restorative', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 168, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'Studio rental — Blake educators', 'service_type' => 'rental', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 270, 'final_amount' => 265],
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
                    'notes' => 'Seeded demo job for Bloomcoil ERP.',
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
            ['title' => 'Group prenatal — Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Private session — Reed'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'private',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Trimester Modifications Matter in Austin Heat',
                'excerpt' => 'Pace beats heroics.',
                'cover' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bloomcoil adjusts prop use and room temperature cues so summer classes stay sustainable.",
            ],
            [
                'title' => 'Partner Breath Cues That Survive Labor Night',
                'excerpt' => 'Short cards beat long lectures.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Workshops end with a one-page cue sheet partners can actually use.",
            ],
            [
                'title' => 'Returning Gently After Birth',
                'excerpt' => 'Clearance first, then load.',
                'cover' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1200&q=80',
                'body' => "Gentle return classes emphasize gradual strength — not aggressive six-week comebacks.",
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
            ['category' => 'issues', 'title' => 'Student feels dizzy mid-class', 'body' => "1. Stop and rest.
2. Offer water and side-lying option.
3. Document the incident.
4. Suggest medical follow-up if symptoms persist."],
            ['category' => 'issues', 'title' => 'Class pack credits mismatch', 'body' => "Reconcile attendance logs, adjust credits on the student job, and confirm invoice status."],
            ['category' => 'guides', 'title' => 'First prenatal class checklist', 'body' => "1. Bring clearance notes if your clinician requested them.
2. Arrive early for prop setup.
3. Wear layers.
4. Tell the instructor trimester and limits."],
            ['category' => 'guides', 'title' => 'From drop-in to class pack', 'body' => "Try a drop-in.
Buy a pack.
Book recurring slots.
Track credits.
Renew before empty."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students.
2. Create a pack job.
3. Schedule classes and privates.
4. Track mats and props.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: packs, inventory, invoices, scheduling.
Staff: desk check-ins and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Mat inventory shows zero but shelves are full', 'body' => "Return loaner mats on completed rentals. Adjust stock after count. Check open studio rentals."],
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
