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
                'phone' => '(713) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rapidtill.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'teller@rapidtill.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rapidtill Money Center',
            'company_phone' => '(713) 555-0615',
            'company_email' => 'hello@rapidtill.example',
            'whatsapp' => '17135550615',
            'service_area' => 'Houston, Pasadena, Sugar Land, Katy & Greater Houston',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Check Cashing Fee Tier A', 'sku' => 'RT-CKA', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 8, 'stock_qty' => 999],
            ['name' => 'Check Cashing Fee Tier B', 'sku' => 'RT-CKB', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 15, 'stock_qty' => 999],
            ['name' => 'Money Transfer Fee', 'sku' => 'RT-XFER', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Bill Pay Fee', 'sku' => 'RT-BILL', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 2, 'stock_qty' => 999],
            ['name' => 'Money Order Issue', 'sku' => 'RT-MO', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 2, 'stock_qty' => 999],
            ['name' => 'Business Cash Window', 'sku' => 'RT-BIZ', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Money Order Stock Pack', 'sku' => 'SUP-MO', 'category' => 'supplies', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Receipt Paper Rolls', 'sku' => 'SUP-RCP', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Andre Miles', 'email' => 'andre.miles@example.com', 'phone' => '(713) 555-6101', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '800 Texas Ave'],
            ['name' => 'Lila Nguyen', 'email' => 'lila.nguyen@example.com', 'phone' => '(713) 555-6110', 'company' => null, 'city' => 'Pasadena', 'state' => 'TX', 'zip' => '77506', 'address' => '1200 S Shaver St'],
            ['name' => 'Gulfcrew Staffing', 'email' => 'payroll@gulfcrew.example', 'phone' => '(713) 555-6199', 'company' => 'Gulfcrew Staffing', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77029', 'address' => '7900 East Freeway'],
            ['name' => 'Sofia Rahman', 'email' => 'sofia.rahman@example.com', 'phone' => '(713) 555-6188', 'company' => null, 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77479', 'address' => '1600 Highway 6'],
            ['name' => 'Marcus Bell', 'email' => 'marcus.bell@example.com', 'phone' => '(713) 555-6177', 'company' => null, 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '23501 Cinco Ranch Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Payroll check day — Gulfcrew', 'service_type' => 'payroll', 'status' => 'scheduled', 'sq_ft' => 18500, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Check cash — Miles Houston', 'service_type' => 'check_cash', 'status' => 'in_progress', 'sq_ft' => 1250, 'quoted_amount' => 15],
            ['customer' => 2, 'title' => 'Transfer — Nguyen Pasadena', 'service_type' => 'transfer', 'status' => 'quoted', 'sq_ft' => 800, 'quoted_amount' => 12],
            ['customer' => 3, 'title' => 'Bill pay batch — Rahman Sugar Land', 'service_type' => 'billpay', 'status' => 'completed', 'sq_ft' => 420, 'quoted_amount' => 2, 'final_amount' => 2],
            ['customer' => 4, 'title' => 'Business cash window — Bell Katy', 'service_type' => 'business', 'status' => 'invoiced', 'sq_ft' => 5000, 'quoted_amount' => 75, 'final_amount' => 75],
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
                    'notes' => 'Seeded demo job for Rapidtill ERP.',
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
            ['title' => 'Payroll window — Gulfcrew'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'payroll',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Business cash — Bell Katy'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'business',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Post the Fee Before You Stamp the Check',
                'excerpt' => 'Customers deserve the number up front.',
                'cover' => 'https://images.unsplash.com/photo-1556740758-90de374c12ad?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rapidtill boards and receipts show Houston customers what they pay before cash moves.",
            ],
            [
                'title' => 'ID Checks Belong on the Job Record',
                'excerpt' => 'Memory is not a compliance system.',
                'cover' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Verification steps and exceptions log against each transaction.",
            ],
            [
                'title' => 'Nightly Till Reconciliation Keeps Variance Small',
                'excerpt' => 'Money orders and bill-pay batches should match.',
                'cover' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Managers close drawers against ERP totals every evening.",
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
            ['category' => 'issues', 'title' => 'Check holds or verification delay', 'body' => "1. Explain hold policy.
2. Log issuer details.
3. Offer timeline.
4. Escalate manager if needed."],
            ['category' => 'issues', 'title' => 'Till variance after payroll day', 'body' => "Recount drawers. Reconcile money orders. Document variance."],
            ['category' => 'guides', 'title' => 'How to cash a check at Rapidtill', 'body' => "1. Bring valid ID and check.
2. Review posted fee.
3. Complete verification.
4. Receive cash and receipt."],
            ['category' => 'guides', 'title' => 'From intake to nightly close', 'body' => "Intake.
Verify.
Process.
Receipt.
Till reconcile.
Exception review."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create transaction jobs.
3. Schedule payroll windows.
4. Track money-order stock.
5. Invoice business clients.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: transactions, inventory, invoices, scheduling.
Staff: teller notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Bill-pay confirmation missing', 'body' => "Check provider batch. Re-post payment. Attach confirmation to job."],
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
