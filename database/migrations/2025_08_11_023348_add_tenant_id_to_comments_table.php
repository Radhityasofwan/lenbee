<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom hanya jika belum ada
        if (!Schema::hasColumn('comments', 'tenant_id')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
            });
        }

        // Jika tabel tenants ada dan FK belum ada, baru tambahkan FK
        if (Schema::hasTable('tenants') && !$this->tenantFkExists() && DB::getDriverName() !== 'sqlite') {
            Schema::table('comments', function (Blueprint $table) {
                $table->foreign('tenant_id', 'comments_tenant_id_fk')
                      ->references('id')->on('tenants')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('comments')) {
            // Lepas FK hanya jika memang ada
            if (DB::getDriverName() !== 'sqlite' && $this->tenantFkExists()) {
                Schema::table('comments', function (Blueprint $table) {
                    $table->dropForeign('comments_tenant_id_fk');
                });
            }
            // Hapus kolom jika ada
            if (Schema::hasColumn('comments', 'tenant_id')) {
                Schema::table('comments', function (Blueprint $table) {
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }

    private function tenantFkExists(): bool
    {
        if (DB::getDriverName() === 'sqlite') {
            $rows = DB::select("PRAGMA foreign_key_list('comments')");
            foreach ($rows as $row) {
                if (($row->table ?? null) === 'tenants' && ($row->from ?? null) === 'tenant_id') {
                    return true;
                }
            }
            return false;
        }

        $row = DB::selectOne("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'comments'
              AND COLUMN_NAME = 'tenant_id'
              AND REFERENCED_TABLE_NAME = 'tenants'
            LIMIT 1
        ");

        return (bool) $row;
    }
};
