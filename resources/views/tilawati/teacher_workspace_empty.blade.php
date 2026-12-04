@extends('layouts.app')

@section('title', 'Ruang Pembinaan Tilawati')
@section('page-title', 'Ruang Pembinaan Tilawati')

@section('content')
<div style="max-width: 680px; margin: 40px auto; background: white; border-radius: 20px; border: 1px solid #e2e8f0; padding: 36px 28px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
    <div style="width: 72px; height: 72px; margin: 0 auto 18px; border-radius: 20px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
        <i class="fas fa-book-reader"></i>
    </div>
    <h2 style="margin: 0 0 8px 0; font-size: 1.35rem; font-weight: 800; color: #0f172a;">Belum Ada Kelompok Tilawati</h2>
    <p style="margin: 0 0 20px 0; font-size: 0.92rem; color: #64748b; line-height: 1.6;">
        Anda belum ditugaskan sebagai pembimbing kelompok Tilawati pada tahun ajaran <strong>{{ $activeYear->name ?? '-' }}</strong>.
        Silakan hubungi Administrator atau Tim Kurikulum untuk penugasan kelompok dan daftar siswa.
    </p>
    <a href="{{ route('dashboard') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 10px; background: #059669; color: white; font-weight: 700; text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection
