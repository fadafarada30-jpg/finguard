<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Aturan keamanan yang dipaksa di level DATABASE (bukan hanya di aplikasi).
 * MySQL tidak punya Row-Level Security, jadi trigger ini jadi lapisan pengaman
 * kedua kalau ada bug di kode aplikasi.
 */
return new class extends Migration
{
    private array $triggers = [
        'trg_users_branch_role_bi',
        'trg_users_branch_role_bu',
        'trg_trx_bi',
        'trg_trx_bu',
        'trg_trx_bd',
        'trg_audit_bu',
        'trg_audit_bd',
    ];

    public function up(): void
    {
        // ---------- users: staf/admin cabang wajib punya cabang; admin pusat/auditor tidak ----------
        foreach (['bi' => 'INSERT', 'bu' => 'UPDATE'] as $suffix => $event) {
            DB::unprepared("
                CREATE TRIGGER trg_users_branch_role_{$suffix} BEFORE {$event} ON users FOR EACH ROW
                BEGIN
                    DECLARE v_role VARCHAR(50);
                    SELECT role_name INTO v_role FROM roles WHERE role_id = NEW.role_id;
                    IF v_role IN ('staff','branch_admin') AND NEW.branch_id IS NULL THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Staf dan admin cabang wajib punya cabang';
                    END IF;
                    IF v_role IN ('hq_admin','auditor') AND NEW.branch_id IS NOT NULL THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Admin pusat dan auditor tidak boleh terikat cabang';
                    END IF;
                END
            ");
        }

        // ---------- transactions: INSERT ----------
        DB::unprepared("
            CREATE TRIGGER trg_trx_bi BEFORE INSERT ON transactions FOR EACH ROW
            BEGIN
                DECLARE v_role VARCHAR(50);
                DECLARE v_ubranch BIGINT UNSIGNED;
                DECLARE v_cbranch BIGINT UNSIGNED;
                DECLARE v_ctype VARCHAR(20);

                SELECT r.role_name, u.branch_id INTO v_role, v_ubranch
                  FROM users u JOIN roles r ON r.role_id = u.role_id
                 WHERE u.user_id = NEW.created_by;

                IF v_role IS NULL OR v_role <> 'staff' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hanya staf yang boleh menginput transaksi';
                END IF;
                IF NOT (v_ubranch <=> NEW.branch_id) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Staf hanya boleh menginput transaksi untuk cabangnya sendiri';
                END IF;
                IF NEW.status = 'voided' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi baru tidak boleh langsung berstatus void';
                END IF;

                SELECT branch_id, type INTO v_cbranch, v_ctype FROM categories WHERE category_id = NEW.category_id;
                IF v_cbranch IS NOT NULL AND NOT (v_cbranch <=> NEW.branch_id) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Kategori milik cabang lain';
                END IF;
                IF NOT (v_ctype <=> NEW.type) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tipe transaksi harus sama dengan tipe kategori';
                END IF;
            END
        ");

        // ---------- transactions: UPDATE (hanya perubahan status: approve / void) ----------
        DB::unprepared("
            CREATE TRIGGER trg_trx_bu BEFORE UPDATE ON transactions FOR EACH ROW
            BEGIN
                DECLARE v_role VARCHAR(50);
                DECLARE v_ubranch BIGINT UNSIGNED;

                IF NOT (NEW.branch_id <=> OLD.branch_id)
                   OR NOT (NEW.created_by <=> OLD.created_by)
                   OR NOT (NEW.category_id <=> OLD.category_id)
                   OR NOT (NEW.type <=> OLD.type)
                   OR NOT (NEW.amount <=> OLD.amount)
                   OR NOT (NEW.description <=> OLD.description)
                   OR NOT (NEW.transaction_date <=> OLD.transaction_date)
                   OR NOT (NEW.created_at <=> OLD.created_at) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data transaksi tidak boleh diubah. Gunakan void.';
                END IF;

                IF OLD.status = 'voided' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi yang sudah di-void tidak bisa diubah lagi';
                END IF;

                IF NEW.status <> OLD.status THEN
                    IF NOT ((OLD.status = 'pending_approval' AND NEW.status IN ('posted','voided'))
                         OR (OLD.status = 'posted' AND NEW.status = 'voided')) THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Perubahan status transaksi tidak valid';
                    END IF;
                END IF;

                IF NEW.approved_by IS NOT NULL AND NOT (NEW.approved_by <=> OLD.approved_by) THEN
                    SELECT r.role_name, u.branch_id INTO v_role, v_ubranch
                      FROM users u JOIN roles r ON r.role_id = u.role_id WHERE u.user_id = NEW.approved_by;
                    IF NOT ((v_role = 'branch_admin' AND v_ubranch <=> NEW.branch_id) OR v_role = 'hq_admin') THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Penyetuju harus admin cabang yang sama atau admin pusat';
                    END IF;
                END IF;

                IF NEW.voided_by IS NOT NULL AND NOT (NEW.voided_by <=> OLD.voided_by) THEN
                    SELECT r.role_name, u.branch_id INTO v_role, v_ubranch
                      FROM users u JOIN roles r ON r.role_id = u.role_id WHERE u.user_id = NEW.voided_by;
                    IF NOT (v_role = 'branch_admin' AND v_ubranch <=> NEW.branch_id) THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Void hanya boleh dilakukan admin cabang yang sama';
                    END IF;
                END IF;
            END
        ");

        // ---------- transactions: DELETE dilarang ----------
        DB::unprepared("
            CREATE TRIGGER trg_trx_bd BEFORE DELETE ON transactions FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Transaksi tidak boleh dihapus. Gunakan void.';
            END
        ");

        // ---------- audit_logs: append-only ----------
        DB::unprepared("
            CREATE TRIGGER trg_audit_bu BEFORE UPDATE ON audit_logs FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Audit log tidak boleh diubah';
            END
        ");
        DB::unprepared("
            CREATE TRIGGER trg_audit_bd BEFORE DELETE ON audit_logs FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Audit log tidak boleh dihapus';
            END
        ");
    }

    public function down(): void
    {
        foreach ($this->triggers as $name) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
        }
    }
};
