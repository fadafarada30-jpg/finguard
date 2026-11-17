<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Penghapusan cabang dan admin cabang memakai dua langkah (ajukan, lalu disetujui admin pusat LAIN)
 * dan bersifat soft delete: barisnya tetap ada supaya audit log dan transaksi tidak kehilangan rujukan.
 *
 * Kenapa bukan DELETE biasa: audit_logs.user_id dan branch_id memakai ON DELETE SET NULL. Aksi FK di MySQL
 * tidak memicu trigger, jadi DELETE pada users/branches akan MENGOSONGKAN pelaku di audit log secara diam-diam,
 * melewati trigger append-only. Soft delete menutup celah itu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('deletion_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->string('entity_type', 20);                 // branch | branch_admin
            $table->unsignedBigInteger('entity_id');
            $table->foreignId('requested_by')->constrained('users', 'user_id');
            $table->string('reason', 255);
            $table->string('status', 20)->default('pending');  // pending | approved | rejected
            $table->foreignId('decided_by')->nullable()->constrained('users', 'user_id');
            $table->timestamp('decided_at')->nullable();
            $table->string('decision_note', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['entity_type', 'entity_id', 'status']);
        });

        DB::statement("ALTER TABLE deletion_requests ADD CONSTRAINT chk_delreq_type CHECK (entity_type IN ('branch','branch_admin'))");
        DB::statement("ALTER TABLE deletion_requests ADD CONSTRAINT chk_delreq_status CHECK (status IN ('pending','approved','rejected'))");
        // Yang sudah diputuskan wajib punya pemutus dan waktu; yang masih menunggu belum boleh punya pemutus.
        DB::statement("ALTER TABLE deletion_requests ADD CONSTRAINT chk_delreq_decided CHECK ((status = 'pending' AND decided_by IS NULL) OR (status <> 'pending' AND decided_by IS NOT NULL AND decided_at IS NOT NULL))");
        // Pemisahan tugas di level database: pengaju tidak boleh jadi pemutus.
        DB::statement("ALTER TABLE deletion_requests ADD CONSTRAINT chk_delreq_sod CHECK (decided_by IS NULL OR decided_by <> requested_by)");

        DB::unprepared("
            CREATE TRIGGER trg_delreq_bi BEFORE INSERT ON deletion_requests FOR EACH ROW
            BEGIN
                DECLARE v_role VARCHAR(50);
                SELECT r.role_name INTO v_role FROM users u JOIN roles r ON r.role_id = u.role_id WHERE u.user_id = NEW.requested_by;
                IF v_role IS NULL OR v_role <> 'hq_admin' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hanya admin pusat yang boleh mengajukan penghapusan';
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_delreq_bu BEFORE UPDATE ON deletion_requests FOR EACH ROW
            BEGIN
                DECLARE v_role VARCHAR(50);
                IF OLD.status <> 'pending' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Permintaan yang sudah diputuskan tidak bisa diubah';
                END IF;
                IF NOT (NEW.entity_type <=> OLD.entity_type)
                   OR NOT (NEW.entity_id <=> OLD.entity_id)
                   OR NOT (NEW.requested_by <=> OLD.requested_by)
                   OR NOT (NEW.reason <=> OLD.reason)
                   OR NOT (NEW.created_at <=> OLD.created_at) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Isi permintaan tidak boleh diubah';
                END IF;
                IF NEW.status <> 'pending' THEN
                    SELECT r.role_name INTO v_role FROM users u JOIN roles r ON r.role_id = u.role_id WHERE u.user_id = NEW.decided_by;
                    IF v_role IS NULL OR v_role <> 'hq_admin' THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hanya admin pusat yang boleh memutuskan';
                    END IF;
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_delreq_bd BEFORE DELETE ON deletion_requests FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Permintaan penghapusan tidak boleh dihapus';
            END
        ");
    }

    public function down(): void
    {
        foreach (['trg_delreq_bi', 'trg_delreq_bu', 'trg_delreq_bd'] as $name) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
        }
        Schema::dropIfExists('deletion_requests');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('deleted_at'));
        Schema::table('branches', fn (Blueprint $t) => $t->dropColumn('deleted_at'));
    }
};
