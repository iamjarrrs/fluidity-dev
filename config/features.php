<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Feature Flags — Fluidity
    |--------------------------------------------------------------------------
    | Atur melalui .env untuk mengaktifkan/menyembunyikan fitur secara cepat
    | tanpa menghapus kode program.
    */

    // Integrasi Gemini AI (Rangkuman modul, upload modul PDF AI, soal dinamis, & evaluasi Feynman)
    'gemini_ai' => (bool) env('FEATURE_GEMINI_AI', true),

    // Pengaturan jam luang manual format 24 jam oleh mahasiswa
    'manual_free_slot' => (bool) env('FEATURE_MANUAL_FREE_SLOT', true),
];
