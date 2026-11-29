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
                'phone' => '(813) 555-0614',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pledgepoint.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(813) 555-0614',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@pledgepoint.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(813) 555-0614',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pledgepoint Pawn',
            'company_phone' => '(813) 555-0614',
            'company_email' => 'hello@pledgepoint.example',
            'whatsapp' => '18135550614',
            'service_area' => 'Tampa, St. Petersburg, Clearwater, Brandon & the Bay area',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Collateral Loan Setup', 'sku' => 'PP-LOAN', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Ticket Renewal Fee', 'sku' => 'PP-REN', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Loan Buyout Processing', 'sku' => 'PP-BUY', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 15, 'stock_qty' => 999],
            ['name' => 'Direct Buy Evaluation', 'sku' => 'PP-DIR', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Retail Floor SKU', 'sku' => 'PP-RET', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Specialty Appraisal Slot', 'sku' => 'PP-APP', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Jewelry Scale Kit', 'sku' => 'SUP-SCALE', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 6],
            ['name' => 'Security Tag Pack', 'sku' => 'SUP-TAG', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Tony Ruiz', 'email' => 'tony.ruiz@example.com', 'phone' => '(813) 555-5101', 'company' => null, 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33609', 'address' => '4100 W Kennedy Blvd'],
            ['name' => 'Keisha Brooks', 'email' => 'keisha.brooks@example.com', 'phone' => '(813) 555-5110', 'company' => null, 'city' => 'Brandon', 'state' => 'FL', 'zip' => '33511', 'address' => '1000 W Brandon Blvd'],
            ['name' => 'Leo Park', 'email' => 'leo.park@example.com', 'phone' => '(813) 555-5199', 'company' => null, 'city' => 'St. Petersburg', 'state' => 'FL', 'zip' => '33701', 'address' => '200 Central Ave'],
            ['name' => 'Marina Costa', 'email' => 'marina.costa@example.com', 'phone' => '(813) 555-5188', 'company' => null, 'city' => 'Clearwater', 'state' => 'FL', 'zip' => '33755', 'address' => '600 Cleveland St'],
            ['name' => 'Jayden Cole', 'email' => 'jayden.cole@example.com', 'phone' => '(813) 555-5177', 'company' => null, 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33607', 'address' => '2502 N Rocky Point Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Jewelry loan — Ruiz Tampa', 'service_type' => 'loan', 'status' => 'scheduled', 'sq_ft' => 850, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Electronics renewal — Brooks Brandon', 'service_type' => 'renew', 'status' => 'in_progress', 'sq_ft' => 420, 'quoted_amount' => 25],
            ['customer' => 2, 'title' => 'Tool buyout — Park St. Pete', 'service_type' => 'buyout', 'status' => 'quoted', 'sq_ft' => 600, 'quoted_amount' => 15],
            ['customer' => 3, 'title' => 'Direct buy watch — Costa Clearwater', 'service_type' => 'buy_direct', 'status' => 'completed', 'sq_ft' => 1200, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Appraisal visit — Cole Tampa', 'service_type' => 'appraisal', 'status' => 'invoiced', 'sq_ft' => 2500, 'quoted_amount' => 75, 'final_amount' => 75],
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
                    'notes' => 'Seeded demo job for Pledgepoint ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Appraisal — Cole Tampa'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'appraisal',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[4]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Renewal assist — Brooks Brandon'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'renew',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Read the Ticket Before You Leave',
                'excerpt' => 'Due dates matter more than the loan amount.',
                'cover' => 'https://images.unsplash.com/photo-1611095790444-1dfa35e37b52?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pledgepoint prints fees and maturity dates so Tampa customers leave with clarity.",
            ],
            [
                'title' => 'Photos Protect Both Sides of the Counter',
                'excerpt' => 'Condition disputes shrink when intake is documented.',
                'cover' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every collateral item is imaged and tagged in the ERP.",
            ],
            [
                'title' => 'Retail Floor Should Tell a Story',
                'excerpt' => 'Shoppers buy faster with honest condition notes.',
                'cover' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1200&q=80',
                'body' => "Forfeited inventory moves to retail with provenance, not mystery boxes.",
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
            ['category' => 'issues', 'title' => 'Customer lost pawn ticket', 'body' => "1. Verify ID.
2. Locate ticket in ERP.
3. Issue replacement per policy.
4. Log the reprint."],
            ['category' => 'issues', 'title' => 'Collateral description mismatch', 'body' => "Compare photos. Update notes. Escalate manager review."],
            ['category' => 'guides', 'title' => 'How a Pledgepoint loan works', 'body' => "1. Present ID and item.
2. Review offer and terms.
3. Sign ticket.
4. Keep due date reminders."],
            ['category' => 'guides', 'title' => 'From intake to retail', 'body' => "Intake.
Loan active.
Renew or buyout.
Forfeit if unpaid.
Retail list.
Sale."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a ticket job.
3. Schedule appraisals.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: counter notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Renewal fee not on invoice', 'body' => "Confirm renewal product. Recreate invoice line. Record payment."],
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
