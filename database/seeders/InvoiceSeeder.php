<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Program;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();
        
        if ($demoTenant) {
            $programs = Program::where('tenant_id', $demoTenant->id)->get();
            $students = User::where('tenant_id', $demoTenant->id)->where('role', 'student')->get();
            $parents = User::where('tenant_id', $demoTenant->id)->where('role', 'parent')->get();

            foreach ($students->take(12) as $index => $student) {
                // Create monthly invoices for each student
                for ($month = 1; $month <= 3; $month++) {
                    $dueDate = now()->subMonths(3 - $month)->endOfMonth();
                    $issueDate = $dueDate->copy()->subDays(15);
                    
                    $invoice = Invoice::firstOrCreate(
                        [
                            'invoice_number' => 'INV-' . $demoTenant->id . '-' . date('YmdHis') . '-' . uniqid()
                        ],
                        [
                            'student_id' => $student->id,
                            'parent_id' => $parents->skip($index % $parents->count())->first()?->id,
                            'tenant_id' => $demoTenant->id,
                            'issue_date' => $issueDate,
                            'due_date' => $dueDate,
                            'amount' => rand(500000, 2000000), // 500k - 2M IDR
                            'tax_amount' => 0,
                            'total_amount' => 0, // Will be calculated
                            'status' => $month <= 2 ? 'paid' : (rand(1, 100) <= 70 ? 'paid' : 'pending'),
                            'description' => "Biaya pembelajaran bulan " . $issueDate->format('F Y'),
                            'notes' => 'Terima kasih atas kepercayaan Anda.',
                        ]
                    );

                    // Calculate total amount
                    $invoice->total_amount = $invoice->amount + $invoice->tax_amount;
                    $invoice->save();

                    // Create transaction if paid
                    if ($invoice->status === 'paid') {
                        $paidDate = $invoice->due_date->copy()->subDays(rand(1, 10));
                        
                        Transaction::create([
                            'invoice_id' => $invoice->id,
                            'amount' => $invoice->total_amount,
                            'payment_method' => ['bank_transfer', 'credit_card', 'cash', 'e_wallet'][rand(0, 3)],
                            'transaction_date' => $paidDate,
                            'reference_number' => 'TXN-' . strtoupper(uniqid()),
                            'status' => 'completed',
                            'notes' => 'Pembayaran berhasil diproses.',
                        ]);

                        $invoice->update([
                            'paid_at' => $paidDate,
                            'status' => 'paid',
                        ]);
                    }
                }

                // Create program-specific invoices
                $enrolledPrograms = $programs->random(min(2, $programs->count()));
                foreach ($enrolledPrograms as $program) {
                    $invoice = Invoice::firstOrCreate(
                        [
                            'invoice_number' => 'INV-PROG-' . $program->id . '-' . $student->id
                        ],
                        [
                            'student_id' => $student->id,
                            'parent_id' => $parents->skip($index % $parents->count())->first()?->id,
                            'program_id' => $program->id,
                            'tenant_id' => $demoTenant->id,
                            'issue_date' => now()->subDays(rand(30, 90)),
                            'due_date' => now()->addDays(rand(7, 30)),
                            'amount' => rand(1000000, 5000000), // 1M - 5M IDR for programs
                            'tax_amount' => 0,
                            'total_amount' => 0,
                            'status' => rand(1, 100) <= 80 ? 'paid' : 'pending',
                            'description' => "Biaya program {$program->title}",
                            'notes' => 'Pembayaran untuk program pembelajaran.',
                        ]
                    );

                    $invoice->total_amount = $invoice->amount + $invoice->tax_amount;
                    $invoice->save();

                    if ($invoice->status === 'paid') {
                        $paidDate = $invoice->issue_date->copy()->addDays(rand(1, 7));
                        
                        Transaction::create([
                            'invoice_id' => $invoice->id,
                            'amount' => $invoice->total_amount,
                            'payment_method' => ['bank_transfer', 'credit_card', 'e_wallet'][rand(0, 2)],
                            'transaction_date' => $paidDate,
                            'reference_number' => 'TXN-' . strtoupper(uniqid()),
                            'status' => 'completed',
                            'notes' => 'Pembayaran program berhasil.',
                        ]);

                        $invoice->update([
                            'paid_at' => $paidDate,
                            'status' => 'paid',
                        ]);
                    }
                }
            }
        }

        // Create invoices for other tenants (only those with invoicing enabled)
        $otherTenants = Tenant::whereNot('domain', 'demo.lms-mini.com')
                             ->where('is_active', true)
                             ->get()
                             ->filter(function ($tenant) {
                                 $settings = json_decode($tenant->settings, true);
                                 return $settings['features']['invoicing'] ?? false;
                             });
        
        foreach ($otherTenants as $tenant) {
            $students = User::where('tenant_id', $tenant->id)->where('role', 'student')->get();
            $programs = Program::where('tenant_id', $tenant->id)->get();
            
            foreach ($students as $index => $student) {
                // Create one invoice per student
                $invoice = Invoice::firstOrCreate(
                    [
                        'invoice_number' => 'INV-' . $tenant->id . '-' . date('Y') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT)
                    ],
                    [
                        'student_id' => $student->id,
                        'tenant_id' => $tenant->id,
                        'issue_date' => now()->subDays(rand(15, 45)),
                        'due_date' => now()->addDays(rand(7, 21)),
                        'amount' => rand(750000, 1500000),
                        'tax_amount' => 0,
                        'total_amount' => 0,
                        'status' => rand(1, 100) <= 60 ? 'paid' : 'pending',
                        'description' => 'Biaya pembelajaran bulanan',
                        'notes' => 'Terima kasih atas kepercayaan Anda.',
                    ]
                );

                $invoice->total_amount = $invoice->amount + $invoice->tax_amount;
                $invoice->save();

                if ($invoice->status === 'paid') {
                    $paidDate = $invoice->issue_date->copy()->addDays(rand(1, 10));
                    
                    Transaction::create([
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total_amount,
                        'payment_method' => ['bank_transfer', 'cash'][rand(0, 1)],
                        'transaction_date' => $paidDate,
                        'reference_number' => 'TXN-' . strtoupper(uniqid()),
                        'status' => 'completed',
                        'notes' => 'Pembayaran berhasil diproses.',
                    ]);

                    $invoice->update([
                        'paid_at' => $paidDate,
                        'status' => 'paid',
                    ]);
                }
            }
        }
    }
}