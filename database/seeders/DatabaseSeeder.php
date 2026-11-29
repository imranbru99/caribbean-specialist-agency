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
                'phone' => '(305) 555-3103',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@reefspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(305) 555-3103',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@reefspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(305) 555-3103',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Reefspan Caribbean Travel',
            'company_phone' => '(305) 555-3103',
            'company_email' => 'hello@reefspan.example',
            'whatsapp' => '13055553103',
            'service_area' => 'Miami, South Florida & Caribbean specialist travel corridors',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Island Brief', 'sku' => 'RS-BRIEF', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Resort Match Desk', 'sku' => 'RS-RESORT', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Reef Stack', 'sku' => 'RS-REEF', 'category' => 'service', 'unit_cost' => 44, 'unit_price' => 230, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'RS-KIT', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 90, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'RS-XFER', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Caribbean Credit Pack', 'sku' => 'RS-CARIB', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Private Planner Add-On', 'sku' => 'RS-PRIV', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'RS-SUP', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 115, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(305) 555-3901', 'company' => null, 'city' => 'Miami', 'state' => 'FL', 'zip' => '33131', 'address' => '1001 Brickell Bay Dr'],
            ['name' => 'Robert Hale', 'email' => 'robert@southfloridacarib.example', 'phone' => '(305) 555-3910', 'company' => 'South Florida Caribbean Club', 'city' => 'Coral Gables', 'state' => 'FL', 'zip' => '33134', 'address' => '100 Miracle Mile'],
            ['name' => 'Patricia Chen', 'email' => 'ops@reefserve.example', 'phone' => '(305) 555-3999', 'company' => 'Reef Serve Collective', 'city' => 'Fort Lauderdale', 'state' => 'FL', 'zip' => '33301', 'address' => '200 Las Olas Blvd'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(305) 555-3188', 'company' => null, 'city' => 'Key Biscayne', 'state' => 'FL', 'zip' => '33149', 'address' => '222 Crandon Blvd'],
            ['name' => 'Margaret Brooks', 'email' => 'margaret@reefspnet.example', 'phone' => '(305) 555-3177', 'company' => 'Reefspan Network', 'city' => 'Miami Beach', 'state' => 'FL', 'zip' => '33139', 'address' => '300 Ocean Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 7, 'quoted_amount' => 360],
            ['customer' => 1, 'title' => 'Resort - S FL Club', 'service_type' => 'resort', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 560],
            ['customer' => 2, 'title' => 'Reef - Reef Serve', 'service_type' => 'reef', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 230],
            ['customer' => 3, 'title' => 'Kit - Ortiz', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 90, 'final_amount' => 90],
            ['customer' => 4, 'title' => 'Transfer - Reefspan Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 155, 'final_amount' => 155],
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
                    'notes' => 'Seeded demo job for Reefspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Brief - Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Resort - S FL Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'resort',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Island Briefs Need Resort Windows on Day One',
                'excerpt' => 'A vague island list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1517825546450-f6ebd6e6f5d0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Reefspan keeps reef holds and kit counts on one Miami board.",
            ],
            [
                'title' => 'Reef Stacks Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not a Caribbean plan.',
                'cover' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80',
                'body' => "Reef jobs attach beach notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose snorkel sizes.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per trip.",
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
            ['category' => 'issues', 'title' => 'Resort cancelled after reef days locked', 'body' => "Open the resort desk, hold reef days, then update the trip with alternate rooms."],
            ['category' => 'issues', 'title' => 'Kit short mid-trip', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First Caribbean brief checklist', 'body' => "1. List islands and season.
2. Note companions.
3. Share resort windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last reef evening', 'body' => "Brief.
Resort match.
Reef stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create Caribbean trips.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
