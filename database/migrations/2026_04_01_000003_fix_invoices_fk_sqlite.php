<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        if (!Schema::hasTable('invoices')) {
            return;
        }

        Schema::disableForeignKeyConstraints();
        // Hindari bentrok nama index unik pada SQLite saat rebuild
        DB::statement('DROP INDEX IF EXISTS invoices_invoice_number_unique');

        if (!Schema::hasTable('invoices_old')) {
            DB::statement('ALTER TABLE invoices RENAME TO invoices_old');
        } else {
            if (Schema::hasTable('invoices')) {
                Schema::drop('invoices');
            }
        }

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('program_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('invoice_number')->unique();
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('amount', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['pending', 'paid', 'defaulted', 'void'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->string('category', 100)->nullable();
            $table->timestamps();
        });

        $hasCategory = Schema::hasColumn('invoices_old', 'category');
        $hasPaidAt = Schema::hasColumn('invoices_old', 'paid_at');
        $hasTax = Schema::hasColumn('invoices_old', 'tax_amount');
        $hasTotal = Schema::hasColumn('invoices_old', 'total_amount');

        $select = "SELECT
            id,
            tenant_id,
            student_id,
            parent_id,
            program_id,
            invoice_number,
            issue_date,
            due_date,
            amount,
            " . ($hasTax ? 'tax_amount' : '0 as tax_amount') . ",
            " . ($hasTotal ? 'total_amount' : 'amount as total_amount') . ",
            status,
            " . ($hasPaidAt ? 'paid_at' : 'NULL as paid_at') . ",
            description,
            notes,
            " . ($hasCategory ? 'category' : 'NULL as category') . ",
            created_at,
            updated_at
            FROM invoices_old";

        DB::statement(
            "INSERT INTO invoices (
                id, tenant_id, student_id, parent_id, program_id, invoice_number,
                issue_date, due_date, amount, tax_amount, total_amount,
                status, paid_at, description, notes, category, created_at, updated_at
            ) {$select}"
        );

        Schema::drop('invoices_old');
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        // Tidak ada rollback aman tanpa kehilangan data; biarkan no-op.
    }
};
