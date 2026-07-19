<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('system_admin','admin','owner','teacher','student','parent') NOT NULL"
            );
            return;
        }

        if ($driver === 'sqlite') {
            // SQLite tidak mendukung ALTER untuk enum/check constraint.
            // Solusi: rebuild tabel users dengan enum role yang diperbarui.
            Schema::disableForeignKeyConstraints();
            // Pastikan nama index unik tidak bentrok saat recreate tabel
            DB::statement('DROP INDEX IF EXISTS users_email_unique');

            if (Schema::hasTable('users_old')) {
                // Jika migrasi sebelumnya gagal di tengah jalan, pastikan tabel baru dibersihkan
                if (Schema::hasTable('users')) {
                    Schema::drop('users');
                }
            } else {
                // Lepas index unik agar tidak bentrok saat recreate
                DB::statement('DROP INDEX IF EXISTS users_email_unique');
                DB::statement('ALTER TABLE users RENAME TO users_old');
            }

            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('avatar_path')->nullable();
                $table->string('password');
                $table->string('signature_path')->nullable();
                $table->text('two_factor_secret')->nullable();
                $table->text('two_factor_recovery_codes')->nullable();
                $table->timestamp('two_factor_confirmed_at')->nullable();
                $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->enum('role', ['system_admin', 'admin', 'owner', 'teacher', 'student', 'parent']);
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();

                $table->foreign('parent_id')
                    ->references('id')->on('users')
                    ->onDelete('set null');
            });

            DB::statement(
                "INSERT INTO users (id, name, email, email_verified_at, avatar_path, password, signature_path, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, tenant_id, parent_id, role, is_active, remember_token, created_at, updated_at)
                 SELECT id, name, email, email_verified_at, avatar_path, password, signature_path, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, tenant_id, parent_id, role, is_active, remember_token, created_at, updated_at
                 FROM users_old"
            );

            Schema::drop('users_old');
            Schema::enableForeignKeyConstraints();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('system_admin','owner','teacher','student','parent') NOT NULL"
            );
            return;
        }

        if ($driver === 'sqlite') {
            Schema::disableForeignKeyConstraints();
            DB::statement('DROP INDEX IF EXISTS users_email_unique');

            if (Schema::hasTable('users_old')) {
                if (Schema::hasTable('users')) {
                    Schema::drop('users');
                }
            } else {
                DB::statement('DROP INDEX IF EXISTS users_email_unique');
                DB::statement('ALTER TABLE users RENAME TO users_old');
            }

            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('avatar_path')->nullable();
                $table->string('password');
                $table->string('signature_path')->nullable();
                $table->text('two_factor_secret')->nullable();
                $table->text('two_factor_recovery_codes')->nullable();
                $table->timestamp('two_factor_confirmed_at')->nullable();
                $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->enum('role', ['system_admin', 'owner', 'teacher', 'student', 'parent']);
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();

                $table->foreign('parent_id')
                    ->references('id')->on('users')
                    ->onDelete('set null');
            });

            DB::statement(
                "INSERT INTO users (id, name, email, email_verified_at, avatar_path, password, signature_path, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, tenant_id, parent_id, role, is_active, remember_token, created_at, updated_at)
                 SELECT id, name, email, email_verified_at, avatar_path, password, signature_path, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, tenant_id, parent_id, role, is_active, remember_token, created_at, updated_at
                 FROM users_old"
            );

            Schema::drop('users_old');
            Schema::enableForeignKeyConstraints();
        }
    }
};
