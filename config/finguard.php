<?php

return [
    // Admin pusat hanya boleh menyetujui transaksi dengan nominal >= nilai ini (rupiah).
    // Di bawah nilai ini, yang berwenang menyetujui adalah admin cabang.
    'hq_approval_min' => (int) env('FINGUARD_HQ_APPROVAL_MIN', 8000000),
];
