<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('transaction_id');
            $table->foreignId('branch_id')->constrained('branches', 'branch_id');
            $table->foreignId('created_by')->constrained('users', 'user_id');
            $table->foreignId('category_id')->constrained('categories', 'category_id');
            $table->string('type', 20);                      // income | expense
            $table->decimal('amount', 15, 2);
            $table->string('description', 255)->nullable();
            $table->date('transaction_date');
            $table->string('status', 20)->default('posted'); // posted | pending_approval | voided
            $table->foreignId('approved_by')->nullable()->constrained('users', 'user_id');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users', 'user_id');
            $table->timestamp('voided_at')->nullable();
            $table->string('void_reason', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['branch_id', 'transaction_date']);
            $table->index(['branch_id', 'status']);
            $table->index('created_by');
        });

        DB::statement("ALTER TABLE transactions ADD CONSTRAINT chk_trx_type CHECK (type IN ('income','expense'))");
        DB::statement("ALTER TABLE transactions ADD CONSTRAINT chk_trx_status CHECK (status IN ('posted','pending_approval','voided'))");
        DB::statement("ALTER TABLE transactions ADD CONSTRAINT chk_trx_amount CHECK (amount > 0)");
        // Pemisahan tugas: pembuat tidak boleh menyetujui / membatalkan transaksinya sendiri
        DB::statement("ALTER TABLE transactions ADD CONSTRAINT chk_trx_sod_approve CHECK (approved_by IS NULL OR approved_by <> created_by)");
        DB::statement("ALTER TABLE transactions ADD CONSTRAINT chk_trx_sod_void CHECK (voided_by IS NULL OR voided_by <> created_by)");
        // Transaksi yang di-void wajib punya pembatal, waktu, dan alasan
        DB::statement("ALTER TABLE transactions ADD CONSTRAINT chk_trx_void_fields CHECK (status <> 'voided' OR (voided_by IS NOT NULL AND voided_at IS NOT NULL AND void_reason IS NOT NULL AND void_reason <> ''))");
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
