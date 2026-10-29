-- =====================================================================
-- FinGuard - akun database dengan hak minimum (OPSIONAL, untuk demo keamanan)
--
-- Jalankan SEKALI sebagai root, SETELAH `php artisan migrate --seed`:
--     mysql -u root < database/sql/db_roles.sql
-- (atau buka lewat HeidiSQL lalu Run)
--
-- GANTI kedua password di bawah sebelum dijalankan.
--
-- Pembagian akun:
--   root              -> hanya untuk migrate (membuat/mengubah tabel)
--   finguard_app      -> dipakai aplikasi Laravel (DB_USERNAME di .env)
--   finguard_auditor  -> dipakai demo "Auditor tanpa akses nominal"
-- =====================================================================

CREATE USER IF NOT EXISTS 'finguard_app'@'localhost'     IDENTIFIED BY 'GANTI_PASSWORD_APP';
CREATE USER IF NOT EXISTS 'finguard_auditor'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_AUDITOR';

-- ---------------------------------------------------------------------
-- finguard_app: tidak punya DDL (CREATE/ALTER/DROP) dan TIDAK punya DELETE
-- pada tabel data penting. Transaksi dan audit log tidak bisa dihapus.
-- ---------------------------------------------------------------------
-- Tabel referensi: hanya baca (diisi seeder)
GRANT SELECT ON finguard.roles            TO 'finguard_app'@'localhost';
GRANT SELECT ON finguard.permissions      TO 'finguard_app'@'localhost';
GRANT SELECT ON finguard.role_permissions TO 'finguard_app'@'localhost';

-- Tabel data: baca, tambah, ubah (tanpa DELETE)
GRANT SELECT, INSERT, UPDATE ON finguard.branches       TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE ON finguard.users          TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE ON finguard.categories     TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE ON finguard.approval_rules TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE ON finguard.transactions   TO 'finguard_app'@'localhost';

-- Tabel log: hanya tambah dan baca (append-only)
GRANT SELECT, INSERT ON finguard.audit_logs       TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT ON finguard.login_attempts   TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT ON finguard.password_history TO 'finguard_app'@'localhost';

-- Tabel teknis Laravel (session, cache, antrean): butuh DELETE untuk pembersihan
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.sessions              TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.password_reset_tokens TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.cache                 TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.cache_locks           TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.jobs                  TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.job_batches           TO 'finguard_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON finguard.failed_jobs           TO 'finguard_app'@'localhost';

-- ---------------------------------------------------------------------
-- finguard_auditor: hanya baca log dan data akun yang non-sensitif.
-- TIDAK ADA hak apa pun ke tabel transactions (nominal tidak terlihat)
-- dan tidak bisa membaca kolom password_hash.
-- ---------------------------------------------------------------------
GRANT SELECT ON finguard.audit_logs     TO 'finguard_auditor'@'localhost';
GRANT SELECT ON finguard.login_attempts TO 'finguard_auditor'@'localhost';
GRANT SELECT ON finguard.branches       TO 'finguard_auditor'@'localhost';
GRANT SELECT ON finguard.roles          TO 'finguard_auditor'@'localhost';
GRANT SELECT (user_id, branch_id, role_id, name, email, status,
              failed_attempts, locked_until, last_login_at, created_at)
      ON finguard.users TO 'finguard_auditor'@'localhost';

-- ---------------------------------------------------------------------
-- Cek hasilnya:
--   SHOW GRANTS FOR 'finguard_app'@'localhost';
--   SHOW GRANTS FOR 'finguard_auditor'@'localhost';
-- Uji sebagai auditor (harus ditolak):
--   mysql -u finguard_auditor -p finguard -e "SELECT * FROM transactions;"
--   mysql -u finguard_auditor -p finguard -e "SELECT password_hash FROM users;"
-- ---------------------------------------------------------------------
