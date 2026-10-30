# FinGuard - Paket 3: Approve/Void, Kelola Staf & Cabang, Laporan

## Fitur baru
| Role | Fitur |
|---|---|
| Admin Cabang | Persetujuan transaksi (cabangnya), void dengan alasan wajib, kelola staf (tambah, aktif/nonaktif), laporan bulanan cabang |
| Admin Pusat | Persetujuan hanya untuk nominal besar (default >= Rp 8.000.000), kelola cabang + batas approval, kelola admin cabang, laporan per cabang / konsolidasi |

## Cara pasang
1. `git checkout main`, `git pull`, lalu `git checkout -b feature/approval`
2. Ekstrak zip ke root proyek (file lama akan TERTIMPA, itu memang disengaja):
   `powershell -Command "Expand-Archive -Force -Path '%USERPROFILE%\Downloads\finguard-paket3.zip' -DestinationPath ."`
3. `php artisan optimize:clear`
4. Pastikan MySQL Laragon menyala, lalu `php artisan serve`

Tidak ada migration baru, database tidak perlu diubah.

### File lama yang ditimpa
routes/web.php, AuthController, EnsureActiveAccount, TransactionPolicy, Branch (model),
views: layouts/app, dashboard, transactions/show.
### File baru
config/finguard.php, UserPolicy, AccountService, 5 controller baru, view approvals/staff/branches/branch_admins/reports.

## Skenario demo
1. **Approve**: login `admin.jkt@finguard.test` -> menu Persetujuan -> Setujui. Login `staf1.jkt@` -> tidak ada menu Persetujuan.
2. **Void**: login `admin.sby@` -> Transaksi -> buka satu transaksi -> isi alasan -> Void. Coba void lagi: ditolak ("sudah di-void").
3. **Batas admin pusat**: login `hq@` -> Persetujuan hanya menampilkan transaksi >= Rp 8 juta (mis. #57 Bandung). Admin pusat tidak punya tombol void.
4. **Kelola staf**: login `admin.jkt@` -> Staf -> Tambah staf (password min. 10 karakter, huruf besar/kecil, angka) -> Nonaktifkan. Akun itu tidak bisa login lagi dan sesi aktifnya terputus.
5. **Kelola cabang**: login `hq@` -> Cabang -> Tambah cabang, ubah batas approval, nonaktifkan cabang (semua user cabang itu terkunci keluar). Menu Admin Cabang -> buat admin untuk cabang baru.
6. **Laporan**: login `hq@` -> Laporan -> pilih bulan (data seed mencakup ~60 hari terakhir, jadi coba juga bulan lalu) -> konsolidasi per cabang. Admin cabang hanya melihat cabangnya.
7. **Audit**: login `auditor@` -> Audit Log: semua aksi di atas tercatat (tanpa nominal/alasan).

## Aturan keamanan yang ditambahkan
- Role dan cabang akun baru SELALU ditentukan sistem (admin cabang -> staf di cabangnya; admin pusat -> admin cabang), tidak pernah dari form.
- Tidak ada fitur ubah role. Tidak ada yang bisa menonaktifkan akunnya sendiri.
- Approve/void memakai lock baris (cegah klik ganda/balapan) dan dicek ulang di trigger database.
- Aksi di luar hak akses -> 403 dan tercatat "denied" di audit log.
- Password akun baru: min. 10 karakter, kombinasi huruf besar/kecil dan angka, disimpan ke password_history.

## Batas yang perlu diketahui
- Batas "nominal besar" admin pusat ada di app (`config/finguard.php`, atau `FINGUARD_HQ_APPROVAL_MIN` di .env), bukan di trigger database.
- Password awal akun baru belum dipaksa diganti saat login pertama (bisa jadi fitur berikutnya).
- Query diuji di MariaDB dengan mode ONLY_FULL_GROUP_BY (seperti MySQL). Kode PHP/Blade baru dicek sintaksnya, belum dijalankan di Laravel penuh. Kalau ada error, kirim screenshot-nya.
