<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id('category_id');
            // NULL = kategori global (berlaku semua cabang)
            $table->foreignId('branch_id')->nullable()->constrained('branches', 'branch_id');
            $table->string('name', 100);
            $table->string('type', 20); // income | expense
            $table->timestamp('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE categories ADD CONSTRAINT chk_categories_type CHECK (type IN ('income','expense'))");

        Schema::create('approval_rules', function (Blueprint $table) {
            $table->id('rule_id');
            $table->foreignId('branch_id')->constrained('branches', 'branch_id');
            $table->decimal('amount_threshold', 15, 2);
            $table->timestamp('created_at')->useCurrent();
            $table->unique('branch_id');
        });

        DB::statement("ALTER TABLE approval_rules ADD CONSTRAINT chk_rules_threshold CHECK (amount_threshold > 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_rules');
        Schema::dropIfExists('categories');
    }
};
