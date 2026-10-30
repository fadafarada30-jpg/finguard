# FinGuard - Paket 2: Model, Login, Middleware, Scope Cabang

## Isi
```
app/Models/              User, Role, Branch, Category, ApprovalRule, Transaction, LoginAttempt, AuditLog
app/Models/Scopes/       BranchScope  (pembatas data per role & cabang)
app/Http/Middleware/     EnsureRole, EnsureActiveAccount
app/Http/Controllers/    Auth, Dashboard, Transaction, Audit
app/Policies/            TransactionPolicy
routes/web.php           (MENIMPA file bawaan)
resources/views/         layout, login, dashboard, transaksi, audit log
```

## Cara pasang
1. `git checkout main` lalu `git pull`, kemudian buat branch: `git checkout -b feature/auth`
2. Ekstrak zip ke root proyek (timpa `app/Models/User.php` dan `routes/web.php`):
   `powershell -Command "Expand-Archive -Force -Path '%USERPROFILE%\Downloads\finguard-auth.zip' -DestinationPath ."`
3. Pastikan database sudah terisi (`php artisan migrate:fresh --seed`).
4. Jalankan: `php artisan serve` lalu buka http://127.0.0.1:8000
5. Kalau ada error aneh setelah menimpa file: `php artisan optimize:clear`

Catatan: halaman "welcome" bawaan Laravel diganti halaman login. Test bawaan
`tests/Feature/ExampleTest.php` akan gagal karena `/` sekarang redirect; hapus saja file itu.

## Akun demo (password semuanya: Password123!)
hq@finguard.test | auditor@finguard.test | admin.jkt@ | admin.bdg@ | admin.sby@ | staf1.jkt@ | staf2.jkt@ | staf1.bdg@ ... (@finguard.test)

ID transaksi: 1-45 milik Jakarta, 46-90 Bandung, 91-135 Surabaya.

## Skenario demo (untuk presentasi)
1. **Beda hak akses**: login staf1.jkt -> hanya melihat transaksi buatannya; menu hanya Dashboard/Transaksi/Input.
2. **IDOR antar cabang**: login admin.bdg -> buka /transactions/1 (milik Jakarta) -> 403, lalu cek di akun auditor: muncul "transactions.view | denied".
3. **Auditor tanpa nominal**: login auditor -> buka /transactions -> 403; Dashboard auditor hanya angka keamanan.
4. **Admin pusat read-only**: login hq -> laporan konsolidasi per cabang, tidak ada tombol input.
5. **Brute force**: salah password 5x untuk satu akun -> terkunci 15 menit; tercatat di Audit Log (login ke-6 pun ditolak walau password benar).
6. **Aturan database**: coba hapus/ubah transaksi lewat HeidiSQL -> ditolak trigger.

## Yang sengaja BELUM ada (paket berikutnya)
Approve & void transaksi, kelola staf/cabang, laporan cabang lengkap, aktif/nonaktif akun.

## Catatan teknis
- Kode baru dicek sintaksnya, belum dijalankan di Laravel penuh. Kalau ada error, kirim pesan/screenshot-nya.
- Kolom kunci bernama `user_id` dst; "ingat saya" dimatikan karena tabel users tidak punya remember_token.
- Nominal tidak pernah ditulis ke audit log.
