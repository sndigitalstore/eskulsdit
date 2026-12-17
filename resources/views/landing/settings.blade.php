@extends('layouts.app')

@section('title', 'Pengaturan Landing Page Promosi')
@section('page-title', 'Pengaturan Landing Page')

@section('content')
<div style="max-width: 1120px; margin: 0 auto; padding-bottom: 40px;">

    {{-- Header --}}
    <div style="background: linear-gradient(135deg, #065f46 0%, #059669 60%, #0d9488 100%); border-radius: 20px; padding: 22px 26px; color: white; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; box-shadow: 0 10px 25px rgba(5, 150, 105, 0.22);">
        <div>
            <div style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.2); padding:4px 12px; border-radius:20px; font-size:0.74rem; font-weight:800; text-transform:uppercase; margin-bottom:6px;">
                <i class="fas fa-bullhorn"></i> Admin &amp; Tim Kurikulum
            </div>
            <h2 style="margin:0; font-size:1.5rem; font-weight:900;">Pengaturan Landing Page Promosi Sekolah</h2>
            <p style="margin:4px 0 0; font-size:0.86rem; opacity:0.92;">Kelola teks promosi, foto kegiatan, video testimoni, dan ulasan wali murid.</p>
        </div>
        <a href="{{ url('/') }}" style="background:white; color:#065f46; padding:10px 18px; border-radius:12px; font-weight:800; font-size:0.85rem; text-decoration:none; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
            <i class="fas fa-external-link-alt"></i> Lihat Landing Page
        </a>
    </div>

    @if(session('success'))
        <div style="background:#ecfdf5; border:1.5px solid #86efac; color:#166534; padding:12px 16px; border-radius:12px; margin-bottom:18px; font-weight:600;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div style="background:#fef2f2; border:1.5px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:18px; font-weight:600;">
            <i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}
        </div>
    @endif

    {{-- 1. Teks Utama & Link Pendaftaran --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-bottom:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-edit" style="color:#059669;"></i> Teks Utama &amp; Link Pendaftaran
        </h3>
        <form action="{{ route('landing-settings.general') }}" method="POST" enctype="multipart/form-data" onsubmit="return compressAndSubmit(this, event)">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Badge Atas Hero</label>
                    <input type="text" name="hero_badge" value="{{ $config['hero_badge'] }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:600; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link Pendaftaran (Admisi)</label>
                    <input type="url" name="admisi_url" value="{{ $config['admisi_url'] }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:600; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Akreditasi Sekolah</label>
                    <input type="text" name="accreditation" value="{{ $config['accreditation'] ?? 'A' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Tagline Utama</label>
                <input type="text" name="tagline" value="{{ $config['tagline'] }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Deskripsi Hero</label>
                <textarea name="hero_desc" rows="2" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">{{ $config['hero_desc'] }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Nomor WhatsApp PPDB (awalan 62)</label>
                    <input type="text" name="wa_number" value="{{ $config['wa_number'] ?? '' }}" placeholder="6281234567890" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:600; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link Google Maps Sekolah</label>
                    <input type="url" name="maps_url" value="{{ $config['maps_url'] ?? '' }}" placeholder="https://maps.google.com/..." style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Ganti Foto Latar Hero (Opsional)</label>
                    <input type="file" name="hero_image" accept="image/*" style="width:100%; font-size:0.82rem;">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link Instagram (Opsional)</label>
                    <input type="url" name="instagram_url" value="{{ $config['instagram_url'] ?? '' }}" placeholder="https://instagram.com/..." style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link YouTube (Opsional)</label>
                    <input type="url" name="youtube_url" value="{{ $config['youtube_url'] ?? '' }}" placeholder="https://youtube.com/..." style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link TikTok (Opsional)</label>
                    <input type="url" name="tiktok_url" value="{{ $config['tiktok_url'] ?? '' }}" placeholder="https://tiktok.com/..." style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link Video Profil YouTube (Auto-Play)</label>
                    <input type="text" name="profile_video_url" value="{{ $config['profile_video_url'] ?? '' }}" placeholder="https://youtu.be/..." style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Video Profil</label>
                    <input type="text" name="profile_video_title" value="{{ $config['profile_video_title'] ?? 'Video Profil SDIT AN NADZIR' }}" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:14px; margin-bottom:16px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Banner Ajakan (Bawah)</label>
                    <input type="text" name="cta_title" value="{{ $config['cta_title'] }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Subjudul Banner Ajakan</label>
                    <input type="text" name="cta_desc" value="{{ $config['cta_desc'] }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>
            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; margin-bottom:16px;">
                <div style="font-size:0.8rem; font-weight:800; color:#0f172a; margin-bottom:8px;">Tampilkan Statistik di Landing Page (On / Off):</div>
                <div style="display:flex; gap:18px; flex-wrap:wrap; font-size:0.84rem; font-weight:700; color:#334155;">
                    <label style="display:inline-flex; align-items:center; gap:7px; cursor:pointer;">
                        <input type="checkbox" name="show_students" value="1" {{ ($config['show_students'] ?? true) ? 'checked' : '' }} style="width:17px; height:17px; accent-color:#059669;">
                        <span>Siswa Aktif</span>
                    </label>
                    <label style="display:inline-flex; align-items:center; gap:7px; cursor:pointer;">
                        <input type="checkbox" name="show_accreditation" value="1" {{ ($config['show_accreditation'] ?? true) ? 'checked' : '' }} style="width:17px; height:17px; accent-color:#059669;">
                        <span>Akreditasi</span>
                    </label>
                    <label style="display:inline-flex; align-items:center; gap:7px; cursor:pointer;">
                        <input type="checkbox" name="show_eskuls" value="1" {{ ($config['show_eskuls'] ?? true) ? 'checked' : '' }} style="width:17px; height:17px; accent-color:#059669;">
                        <span>Ekstrakurikuler</span>
                    </label>
                </div>
            </div>
            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Teks Utama
            </button>
        </form>
    </div>

    {{-- 2. Foto Kegiatan Sekolah --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-bottom:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-images" style="color:#d97706;"></i> Foto Kegiatan Sekolah ({{ count($config['photos']) }})
        </h3>

        <form action="{{ route('landing-settings.photos.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return compressAndSubmit(this, event)" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; align-items:end; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Pilih Media (Foto / Video / PDF / PPT)</label>
                <input type="file" name="photo" accept="image/*,video/*,.pdf,.ppt,.pptx" required style="width:100%; font-size:0.82rem;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Kategori / Tag</label>
                <input type="text" name="tag" placeholder="Misal: Qur'an / Eskul" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Judul / Keterangan</label>
                <input type="text" name="caption" placeholder="Kegiatan siswa..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Orientasi</label>
                <select name="orientation" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="landscape">Landscape (Mendatar)</option>
                    <option value="portrait">Portrait (Tegak)</option>
                </select>
            </div>
            <button type="submit" style="background:#d97706; color:white; border:none; padding:9px 16px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Foto
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:12px;">
            @foreach($config['photos'] as $idx => $p)
            @php $mType = $p['media_type'] ?? 'image'; @endphp
            <div style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#fff;">
                @if($mType === 'video')
                    <video src="{{ $p['url'] }}" style="width:100%; height:130px; object-fit:cover; background:#0f172a;" muted></video>
                @elseif($mType === 'document')
                    <div style="width:100%; height:130px; background:#f1f5f9; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#dc2626;">
                        <i class="fas fa-file-alt" style="font-size:2.2rem;"></i>
                        <span style="font-size:0.72rem; font-weight:800; margin-top:4px; text-transform:uppercase;">{{ $p['ext'] ?? 'DOC' }}</span>
                    </div>
                @else
                    <img src="{{ $p['url'] }}" style="width:100%; height:130px; object-fit:cover; display:block;">
                @endif
                <div style="padding:10px;">
                    <span style="background:#fef3c7; color:#92400e; font-size:0.7rem; font-weight:800; padding:2px 8px; border-radius:10px;">{{ $p['tag'] }}</span>
                    <div style="font-weight:700; font-size:0.82rem; margin:6px 0 8px; color:#0f172a;">{{ $p['caption'] }}</div>
                    <div style="display:flex; gap:6px;">
                        <button type="button" onclick='openEditPhotoModal({{ $idx }}, @json($p["tag"]), @json($p["caption"]), @json($p["orientation"] ?? "landscape"))'
                                style="flex:1; padding:6px; border-radius:7px; border:none; background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-pen"></i> Edit
                        </button>
                        <form action="{{ route('landing-settings.photos.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')" style="flex:1;">
                            @csrf @method('DELETE')
                            <button type="submit" style="width:100%; padding:6px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 3. Video Testimoni --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-bottom:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-video" style="color:#2563eb;"></i> Video Testimoni YouTube ({{ count($config['videos']) }})
        </h3>

        <form action="{{ route('landing-settings.videos.store') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px; align-items:end; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Judul Video</label>
                <input type="text" name="title" placeholder="Kesan Wali Murid..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Link YouTube (Biasa / Shorts / Share)</label>
                <input type="text" name="youtube_url" placeholder="https://youtu.be/..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Orientasi</label>
                <select name="orientation" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="landscape">Landscape (16:9)</option>
                    <option value="portrait">Portrait / Shorts (9:16)</option>
                </select>
            </div>
            <button type="submit" style="background:#2563eb; color:white; border:none; padding:9px 16px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Video
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:12px;">
            @foreach($config['videos'] as $idx => $v)
            <div style="border:1px solid #e2e8f0; border-radius:12px; padding:12px; display:flex; justify-content:space-between; align-items:center; gap:10px;">
                <div style="font-weight:700; font-size:0.84rem; color:#0f172a;">{{ $v['title'] }}</div>
                <div style="display:flex; gap:6px; flex-shrink:0;">
                    <button type="button" onclick='openEditVideoModal({{ $idx }}, @json($v["title"]), @json($v["embed_url"]), @json($v["orientation"] ?? "landscape"))'
                            style="padding:6px 10px; border-radius:7px; border:none; background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:0.76rem; cursor:pointer;">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form action="{{ route('landing-settings.videos.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus video ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="padding:6px 10px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 4. Testimoni Tulisan --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-quote-right" style="color:#7c3aed;"></i> Testimoni Tulisan ({{ count($config['testimonials']) }})
        </h3>

        <form action="{{ route('landing-settings.testimonials.store') }}" method="POST" style="background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; margin-bottom:10px;">
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Nama Pemberi Testimoni</label>
                    <input type="text" name="name" placeholder="Bunda / Ayah..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Keterangan / Wali Murid</label>
                    <input type="text" name="role" placeholder="Wali Murid Kelas 1" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Isi Testimoni</label>
                <textarea name="quote" rows="2" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;"></textarea>
            </div>
            <button type="submit" style="background:#7c3aed; color:white; border:none; padding:9px 18px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Testimoni
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:12px;">
            @foreach($config['testimonials'] as $idx => $t)
            <div style="border:1px solid #e2e8f0; border-radius:12px; padding:14px; display:flex; flex-direction:column; justify-content:space-between; gap:10px;">
                <div>
                    <div style="font-size:0.82rem; color:#334155; font-style:italic; margin-bottom:8px;">"{{ $t['quote'] }}"</div>
                    <div style="font-weight:800; font-size:0.82rem; color:#0f172a;">{{ $t['name'] }}</div>
                    <div style="font-size:0.74rem; color:#64748b;">{{ $t['role'] }}</div>
                </div>
                <div style="display:flex; gap:6px;">
                    <button type="button" onclick='openEditTestiModal({{ $idx }}, @json($t["name"]), @json($t["role"]), @json($t["quote"]))'
                            style="flex:1; padding:6px 10px; border-radius:7px; border:none; background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:0.76rem; cursor:pointer;">
                        <i class="fas fa-pen"></i> Edit
                    </button>
                    <form action="{{ route('landing-settings.testimonials.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')" style="flex:1;">
                        @csrf @method('DELETE')
                        <button type="submit" style="width:100%; padding:6px 10px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 5. FAQ Singkat PPDB --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-question-circle" style="color:#059669;"></i> FAQ Singkat PPDB ({{ count($config['faqs'] ?? []) }})
        </h3>

        <form action="{{ route('landing-settings.faqs.store') }}" method="POST" style="background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Pertanyaan</label>
                <input type="text" name="q" placeholder="Contoh: Berapa usia minimal Kelas 1?" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Jawaban</label>
                <textarea name="a" rows="2" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;"></textarea>
            </div>
            <button type="submit" style="background:#059669; color:white; border:none; padding:9px 18px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah FAQ
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:12px;">
            @foreach(($config['faqs'] ?? []) as $idx => $faq)
            <div style="border:1px solid #e2e8f0; border-radius:12px; padding:14px; display:flex; flex-direction:column; justify-content:space-between; gap:10px;">
                <div>
                    <div style="font-weight:800; font-size:0.84rem; color:#0f172a; margin-bottom:4px;">{{ $faq['q'] }}</div>
                    <div style="font-size:0.8rem; color:#475569;">{{ $faq['a'] }}</div>
                </div>
                <div style="display:flex; gap:6px;">
                    <button type="button" onclick='openEditFaqModal({{ $idx }}, @json($faq["q"]), @json($faq["a"]))'
                            style="flex:1; padding:6px 10px; border-radius:7px; border:none; background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:0.76rem; cursor:pointer;">
                        <i class="fas fa-pen"></i> Edit
                    </button>
                    <form action="{{ route('landing-settings.faqs.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus FAQ ini?')" style="flex:1;">
                        @csrf @method('DELETE')
                        <button type="submit" style="width:100%; padding:6px 10px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 6. Daftar Prestasi Sekolah & Siswa --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-trophy" style="color:#f59e0b;"></i> Daftar Prestasi Sekolah &amp; Siswa ({{ count($config['achievements'] ?? []) }})
        </h3>

        <form action="{{ route('landing-settings.achievements.store') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:10px; align-items:end; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Nama Prestasi / Juara</label>
                <input type="text" name="title" placeholder="Juara 1 Lomba Tahfidz..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Tingkat</label>
                <input type="text" name="level" placeholder="Tingkat Kecamatan / Kab." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Tahun</label>
                <input type="text" name="year" value="{{ date('Y') }}" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <button type="submit" style="background:#d97706; color:white; border:none; padding:9px 16px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Prestasi
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:12px;">
            @foreach(($config['achievements'] ?? []) as $idx => $ach)
            <div style="border:1px solid #e2e8f0; border-radius:12px; padding:14px; display:flex; flex-direction:column; justify-content:space-between; gap:10px;">
                <div>
                    <div style="font-weight:800; font-size:0.86rem; color:#0f172a; margin-bottom:4px;">{{ $ach['title'] }}</div>
                    <div style="font-size:0.76rem; color:#64748b;">{{ $ach['level'] }} &bull; {{ $ach['year'] }}</div>
                </div>
                <div style="display:flex; gap:6px;">
                    <button type="button" onclick='openEditAchModal({{ $idx }}, @json($ach["title"]), @json($ach["level"]), @json($ach["year"]))'
                            style="flex:1; padding:6px 10px; border-radius:7px; border:none; background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:0.76rem; cursor:pointer;">
                        <i class="fas fa-pen"></i> Edit
                    </button>
                    <form action="{{ route('landing-settings.achievements.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus prestasi ini?')" style="flex:1;">
                        @csrf @method('DELETE')
                        <button type="submit" style="width:100%; padding:6px 10px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 7. Visi & Misi Sekolah --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-bullseye" style="color:#059669;"></i> Visi &amp; Misi Sekolah
        </h3>
        <form action="{{ route('landing-settings.vision-mission') }}" method="POST">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Visi Sekolah</label>
                <textarea name="vision" rows="2" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">{{ $config['vision'] ?? '' }}</textarea>
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Misi Sekolah (1 poin per baris)</label>
                <textarea name="missions" rows="4" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">{{ implode("\n", $config['missions'] ?? []) }}</textarea>
            </div>
            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Visi &amp; Misi
            </button>
        </form>
    </div>

    {{-- 7B. Karakter S.M.I.L.E --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-star" style="color:#059669;"></i> Karakter S.M.I.L.E
        </h3>
        <form action="{{ route('landing-settings.smile') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Subjudul (Kicker)</label>
                    <input type="text" name="smile_kicker" value="{{ $config['smile_kicker'] ?? 'Karakter Utama Siswa' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Utama</label>
                    <input type="text" name="smile_title" value="{{ $config['smile_title'] ?? 'S.M.I.L.E' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:14px;">
                @foreach(($config['smile_items'] ?? []) as $idx => $sItem)
                <div style="background:#f8fafc; padding:12px; border-radius:12px; border:1px solid #e2e8f0;">
                    <div style="display:grid; grid-template-columns:70px 1fr 2fr; gap:10px; align-items:center;">
                        <div>
                            <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Huruf</label>
                            <input type="text" name="items[{{ $idx }}][letter]" value="{{ $sItem['letter'] ?? '' }}" required maxlength="10" style="width:100%; padding:8px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:800; text-align:center; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Kata / Nilai</label>
                            <input type="text" name="items[{{ $idx }}][word]" value="{{ $sItem['word'] ?? '' }}" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Penjelasan</label>
                            <input type="text" name="items[{{ $idx }}][desc]" value="{{ $sItem['desc'] ?? '' }}" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-top:10px; padding-top:10px; border-top:1px dashed #cbd5e1;">
                        @if(!empty($sItem['image']))
                        <img src="{{ $sItem['image'] }}" alt="{{ $sItem['word'] ?? 'SMILE' }}" style="width:52px; height:52px; object-fit:cover; border-radius:10px; border:1px solid #cbd5e1;">
                        <label style="display:inline-flex; align-items:center; gap:5px; font-size:0.76rem; font-weight:700; color:#dc2626; cursor:pointer;">
                            <input type="checkbox" name="items[{{ $idx }}][remove_image]" value="1"> Hapus gambar
                        </label>
                        @endif
                        <div style="flex:1; min-width:200px;">
                            <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Gambar Penguat Konten (Opsional)</label>
                            <input type="file" name="items[{{ $idx }}][image]" accept="image/*" style="font-size:0.78rem; width:100%;">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan S.M.I.L.E
            </button>
        </form>
    </div>

    {{-- 7C. Program Unggulan Sekolah --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
            <h3 style="margin:0; font-size:1.08rem; font-weight:800; color:#0f172a;">
                <i class="fas fa-award" style="color:#059669;"></i> Program Unggulan Sekolah
            </h3>
            <button type="button" onclick="addProgramRow()" style="background:#ecfdf5; color:#047857; border:1.5px solid #10b981; padding:6px 12px; border-radius:8px; font-size:0.8rem; font-weight:700; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Program
            </button>
        </div>
        <form action="{{ route('landing-settings.programs') }}" method="POST">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Subjudul (Kicker)</label>
                    <input type="text" name="program_kicker" value="{{ $config['program_kicker'] ?? 'Kurikulum & Pembinaan' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Utama</label>
                    <input type="text" name="program_title" value="{{ $config['program_title'] ?? 'Program Unggulan Sekolah' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>

            <div id="programItemsContainer" style="display:flex; flex-direction:column; gap:10px; margin-bottom:14px;">
                @foreach(($config['program_items'] ?? []) as $idx => $pItem)
                <div class="program-row" style="display:grid; grid-template-columns:160px 1fr 1.6fr auto; gap:10px; align-items:end; background:#f8fafc; padding:10px 12px; border-radius:12px; border:1px solid #e2e8f0;">
                    <div>
                        <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Ikon (FontAwesome)</label>
                        <input type="text" name="items[{{ $idx }}][icon]" value="{{ $pItem['icon'] ?? 'fas fa-star' }}" placeholder="fas fa-quran" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Nama Program</label>
                        <input type="text" name="items[{{ $idx }}][title]" value="{{ $pItem['title'] ?? '' }}" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Deskripsi Singkat</label>
                        <input type="text" name="items[{{ $idx }}][desc]" value="{{ $pItem['desc'] ?? '' }}" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="this.closest('.program-row').remove()" title="Hapus Program" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca; padding:8px 11px; border-radius:8px; cursor:pointer;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                @endforeach
            </div>

            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Program Unggulan
            </button>
        </form>
    </div>

    {{-- 7D. Atur Urutan / Posisi Konten Landing Page --}}
    @php
        $sectionLabels = [
            'profile_video'   => ['label' => 'Video Profil Sekolah (YouTube)', 'icon' => 'fab fa-youtube'],
            'smile'           => ['label' => 'Karakter S.M.I.L.E', 'icon' => 'fas fa-star'],
            'vision_mission'  => ['label' => 'Visi & Misi Sekolah', 'icon' => 'fas fa-bullseye'],
            'programs'        => ['label' => 'Program Unggulan Sekolah', 'icon' => 'fas fa-award'],
            'fees'            => ['label' => 'Rincian Biaya Pendidikan', 'icon' => 'fas fa-money-bill-wave'],
            'achievements'    => ['label' => 'Prestasi Siswa & Sekolah', 'icon' => 'fas fa-trophy'],
            'photos'          => ['label' => 'Foto Kegiatan Sekolah', 'icon' => 'fas fa-images'],
            'collage'         => ['label' => 'Galeri Sekolah (Kolase)', 'icon' => 'fas fa-th-large'],
            'activity_videos' => ['label' => 'Video Kegiatan (Link Sosmed)', 'icon' => 'fas fa-photo-video'],
            'videos'          => ['label' => 'Video Testimoni', 'icon' => 'fas fa-video'],
            'testimonials'    => ['label' => 'Testimoni Wali Murid', 'icon' => 'fas fa-comment-dots'],
            'visit'           => ['label' => 'Jadwalkan Kunjungan Sekolah', 'icon' => 'fas fa-calendar-check'],
            'faqs'            => ['label' => 'FAQ (Tanya Jawab)', 'icon' => 'fas fa-question-circle'],
            'cta'             => ['label' => 'Banner Ajakan Daftar (CTA)', 'icon' => 'fas fa-bullhorn'],
        ];
        $currentOrder = $config['section_order'] ?? array_keys($sectionLabels);
        foreach (array_keys($sectionLabels) as $k) {
            if (!in_array($k, $currentOrder, true)) {
                $currentOrder[] = $k;
            }
        }
    @endphp
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 6px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-sort" style="color:#059669;"></i> Atur Urutan / Posisi Konten Landing Page
        </h3>
        <p style="margin:0 0 14px; font-size:0.82rem; color:#64748b;">
            Gunakan tombol panah <strong>Naik / Turun</strong> untuk memindahkan posisi bagian konten di halaman depan, lalu klik <strong>Simpan Urutan</strong>.
        </p>
        <form action="{{ route('landing-settings.section-order') }}" method="POST">
            @csrf
            <div id="sectionOrderList" style="display:flex; flex-direction:column; gap:8px; margin-bottom:14px;">
                @foreach($currentOrder as $idx => $secKey)
                    @if(isset($sectionLabels[$secKey]))
                    <div class="order-item" style="display:flex; align-items:center; justify-content:space-between; gap:10px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:10px 14px;">
                        <input type="hidden" name="section_order[]" value="{{ $secKey }}">
                        <div style="display:flex; align-items:center; gap:10px; font-weight:700; font-size:0.88rem; color:#0f172a;">
                            <span class="order-num" style="width:24px; height:24px; border-radius:8px; background:#ecfdf5; color:#047857; display:inline-flex; align-items:center; justify-content:center; font-size:0.75rem; font-weight:800;">{{ $idx + 1 }}</span>
                            <i class="{{ $sectionLabels[$secKey]['icon'] }}" style="color:#059669; width:18px; text-align:center;"></i>
                            <span>{{ $sectionLabels[$secKey]['label'] }}</span>
                        </div>
                        <div style="display:flex; gap:6px; flex-shrink:0;">
                            <button type="button" onclick="moveSectionRow(this, -1)" title="Geser Naik" style="background:white; color:#0f172a; border:1px solid #cbd5e1; padding:6px 10px; border-radius:8px; cursor:pointer; font-weight:700;">
                                <i class="fas fa-arrow-up"></i>
                            </button>
                            <button type="button" onclick="moveSectionRow(this, 1)" title="Geser Turun" style="background:white; color:#0f172a; border:1px solid #cbd5e1; padding:6px 10px; border-radius:8px; cursor:pointer; font-weight:700;">
                                <i class="fas fa-arrow-down"></i>
                            </button>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Urutan Konten
            </button>
        </form>
    </div>

    <script>
        function moveSectionRow(btn, dir) {
            const row = btn.closest('.order-item');
            const list = document.getElementById('sectionOrderList');
            if (!row || !list) return;
            if (dir === -1 && row.previousElementSibling) {
                list.insertBefore(row, row.previousElementSibling);
            } else if (dir === 1 && row.nextElementSibling) {
                list.insertBefore(row.nextElementSibling, row);
            }
            list.querySelectorAll('.order-item .order-num').forEach((el, i) => {
                el.textContent = i + 1;
            });
        }
    </script>

    {{-- 7E. Rincian Biaya Pendidikan --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
            <h3 style="margin:0; font-size:1.08rem; font-weight:800; color:#0f172a;">
                <i class="fas fa-money-bill-wave" style="color:#059669;"></i> Rincian Biaya Pendidikan
            </h3>
            <button type="button" onclick="addFeeRow()" style="background:#ecfdf5; color:#047857; border:1.5px solid #10b981; padding:6px 12px; border-radius:8px; font-size:0.8rem; font-weight:700; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Item Biaya
            </button>
        </div>
        <form action="{{ route('landing-settings.fees') }}" method="POST" enctype="multipart/form-data" onsubmit="return compressAndSubmit(this, event)">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-bottom:12px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Subjudul (Kicker)</label>
                    <input type="text" name="fees_kicker" value="{{ $config['fees_kicker'] ?? 'Informasi PPDB' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Utama</label>
                    <input type="text" name="fees_title" value="{{ $config['fees_title'] ?? 'Rincian Biaya Pendidikan' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Catatan Tambahan (Opsional)</label>
                <input type="text" name="fees_note" value="{{ $config['fees_note'] ?? '' }}" placeholder="Contoh: Tersedia potongan khusus gelombang 1..." style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; background:#f8fafc; padding:10px 12px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:14px;">
                @if(!empty($config['fees_image']))
                <img src="{{ $config['fees_image'] }}" alt="Gambar Rincian Biaya" style="width:60px; height:60px; object-fit:cover; border-radius:10px; border:1px solid #cbd5e1;">
                <label style="display:inline-flex; align-items:center; gap:5px; font-size:0.78rem; font-weight:700; color:#dc2626; cursor:pointer;">
                    <input type="checkbox" name="remove_fees_image" value="1"> Hapus gambar
                </label>
                @endif
                <div style="flex:1; min-width:200px;">
                    <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Gambar Penguat / Brosur Biaya (Opsional)</label>
                    <input type="file" name="fees_image" accept="image/*" style="font-size:0.8rem; width:100%;">
                </div>
            </div>

            <div id="feeItemsContainer" style="display:flex; flex-direction:column; gap:10px; margin-bottom:14px;">
                @foreach(($config['fees_items'] ?? []) as $idx => $fItem)
                <div class="fee-row" style="display:grid; grid-template-columns:1.3fr 1fr 1.3fr auto; gap:10px; align-items:end; background:#f8fafc; padding:10px 12px; border-radius:12px; border:1px solid #e2e8f0;">
                    <div>
                        <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Komponen Biaya</label>
                        <input type="text" name="items[{{ $idx }}][label]" value="{{ $fItem['label'] ?? '' }}" required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Nominal / Keterangan</label>
                        <input type="text" name="items[{{ $idx }}][amount]" value="{{ $fItem['amount'] ?? '' }}" required placeholder="Rp 250.000" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Catatan Singkat</label>
                        <input type="text" name="items[{{ $idx }}][note]" value="{{ $fItem['note'] ?? '' }}" placeholder="Sekali bayar / per bulan" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="this.closest('.fee-row').remove()" title="Hapus Item" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca; padding:8px 11px; border-radius:8px; cursor:pointer;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                @endforeach
            </div>

            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Rincian Biaya
            </button>
        </form>
    </div>

    {{-- 7F. Jadwalkan Kunjungan Sekolah --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-calendar-check" style="color:#059669;"></i> Jadwalkan Kunjungan Sekolah
        </h3>
        <form action="{{ route('landing-settings.visit') }}" method="POST">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:12px; margin-bottom:12px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Subjudul (Kicker)</label>
                    <input type="text" name="visit_kicker" value="{{ $config['visit_kicker'] ?? 'Kunjungi Sekolah Kami' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Utama</label>
                    <input type="text" name="visit_title" value="{{ $config['visit_title'] ?? 'Jadwalkan Kunjungan Sekolah' }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Jam Layanan Kunjungan</label>
                    <input type="text" name="visit_hours" value="{{ $config['visit_hours'] ?? "Senin – Jum'at, 07.30 – 14.00 WIB" }}" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Nomor WA Kunjungan (Kosongkan = ikut WA PPDB)</label>
                    <input type="text" name="visit_whatsapp" value="{{ $config['visit_whatsapp'] ?? '' }}" placeholder="6281234567890" style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Deskripsi Singkat</label>
                <textarea name="visit_desc" rows="2" required style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; box-sizing:border-box;">{{ $config['visit_desc'] ?? '' }}</textarea>
            </div>
            <button type="submit" style="background:#059669; color:white; border:none; padding:10px 22px; border-radius:10px; font-weight:800; cursor:pointer;">
                <i class="fas fa-save"></i> Simpan Pengaturan Kunjungan
            </button>
        </form>
    </div>

    <script>
        let feeRowIdx = {{ count($config['fees_items'] ?? []) }};
        function addFeeRow() {
            const container = document.getElementById('feeItemsContainer');
            const idx = feeRowIdx++;
            const row = document.createElement('div');
            row.className = 'fee-row';
            row.style.cssText = 'display:grid; grid-template-columns:1.3fr 1fr 1.3fr auto; gap:10px; align-items:end; background:#f8fafc; padding:10px 12px; border-radius:12px; border:1px solid #e2e8f0;';
            row.innerHTML = `
                <div>
                    <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Komponen Biaya</label>
                    <input type="text" name="items[${idx}][label]" value="" required placeholder="Contoh: Seragam & Buku" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Nominal / Keterangan</label>
                    <input type="text" name="items[${idx}][amount]" value="" required placeholder="Rp ..." style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Catatan Singkat</label>
                    <input type="text" name="items[${idx}][note]" value="" placeholder="Keterangan..." style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <button type="button" onclick="this.closest('.fee-row').remove()" title="Hapus Item" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca; padding:8px 11px; border-radius:8px; cursor:pointer;">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            container.appendChild(row);
        }
    </script>

    <script>
        let programRowIdx = {{ count($config['program_items'] ?? []) }};
        function addProgramRow() {
            const container = document.getElementById('programItemsContainer');
            const idx = programRowIdx++;
            const row = document.createElement('div');
            row.className = 'program-row';
            row.style.cssText = 'display:grid; grid-template-columns:160px 1fr 1.6fr auto; gap:10px; align-items:end; background:#f8fafc; padding:10px 12px; border-radius:12px; border:1px solid #e2e8f0;';
            row.innerHTML = `
                <div>
                    <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Ikon (FontAwesome)</label>
                    <input type="text" name="items[${idx}][icon]" value="fas fa-star" placeholder="fas fa-quran" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Nama Program</label>
                    <input type="text" name="items[${idx}][title]" value="" required placeholder="Nama program..." style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.72rem; font-weight:700; color:#64748b; margin-bottom:3px;">Deskripsi Singkat</label>
                    <input type="text" name="items[${idx}][desc]" value="" required placeholder="Penjelasan singkat..." style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                </div>
                <button type="button" onclick="this.closest('.program-row').remove()" title="Hapus Program" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca; padding:8px 11px; border-radius:8px; cursor:pointer;">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            container.appendChild(row);
        }
    </script>

    {{-- 8. Kolase Foto Sekolah (Template Terpisah) --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-th-large" style="color:#059669;"></i> Kolase Foto Sekolah ({{ count($config['collage'] ?? []) }})
        </h3>
        <form action="{{ route('landing-settings.collage.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return compressAndSubmit(this, event)" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; align-items:end; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Pilih Foto Kolase</label>
                <input type="file" name="photo" accept="image/*" required style="width:100%; font-size:0.82rem;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Keterangan (Opsional)</label>
                <input type="text" name="caption" placeholder="Momen sekolah..." style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <button type="submit" style="background:#059669; color:white; border:none; padding:9px 16px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah ke Kolase
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:12px;">
            @foreach(($config['collage'] ?? []) as $idx => $col)
            <div style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#fff;">
                <img src="{{ $col['url'] }}" style="width:100%; height:120px; object-fit:cover; display:block;">
                <div style="padding:10px;">
                    <div style="font-weight:700; font-size:0.8rem; margin-bottom:8px; color:#0f172a;">{{ $col['caption'] ?? '' }}</div>
                    <form action="{{ route('landing-settings.collage.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus foto kolase ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="width:100%; padding:6px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 9. Video Kegiatan Sekolah (Link Media Sosial + Thumbnail) --}}
    <div style="background:white; border:1px solid #e2e8f0; border-radius:18px; padding:20px 24px; margin-top:20px; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
        <h3 style="margin:0 0 14px; font-size:1.08rem; font-weight:800; color:#0f172a;">
            <i class="fas fa-film" style="color:#db2777;"></i> Video Kegiatan Sekolah (YouTube / TikTok / IG / Lainnya) ({{ count($config['activity_videos'] ?? []) }})
        </h3>
        <form action="{{ route('landing-settings.activity-videos.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return compressAndSubmit(this, event)" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:10px; align-items:end; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:16px;">
            @csrf
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Judul Video</label>
                <input type="text" name="title" placeholder="Kegiatan Outing Class..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Platform</label>
                <select name="platform" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="TikTok">TikTok</option>
                    <option value="Instagram">Instagram Reels</option>
                    <option value="YouTube">YouTube</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Link Video Sosmed</label>
                <input type="url" name="video_url" placeholder="https://..." required style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Orientasi</label>
                <select name="orientation" style="width:100%; padding:8px 10px; border-radius:8px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="portrait">Portrait (9:16)</option>
                    <option value="landscape">Landscape (16:9)</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-size:0.78rem; font-weight:700; margin-bottom:4px;">Thumbnail Video (Opsional)</label>
                <input type="file" name="thumbnail" accept="image/*" style="width:100%; font-size:0.82rem;">
            </div>
            <button type="submit" style="background:#db2777; color:white; border:none; padding:9px 16px; border-radius:9px; font-weight:800; cursor:pointer;">
                <i class="fas fa-plus"></i> Tambah Video
            </button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:12px;">
            @foreach(($config['activity_videos'] ?? []) as $idx => $av)
            <div style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#fff;">
                <img src="{{ $av['thumb'] }}" style="width:100%; height:130px; object-fit:cover; display:block;">
                <div style="padding:10px;">
                    <span style="background:#fdf2f8; color:#be185d; font-size:0.7rem; font-weight:800; padding:2px 8px; border-radius:10px;">{{ $av['platform'] }}</span>
                    <div style="font-weight:700; font-size:0.82rem; margin:6px 0 8px; color:#0f172a;">{{ $av['title'] }}</div>
                    <form action="{{ route('landing-settings.activity-videos.destroy', $idx) }}" method="POST" onsubmit="return confirm('Hapus video kegiatan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="width:100%; padding:6px; border-radius:7px; border:none; background:#fee2e2; color:#b91c1c; font-weight:700; font-size:0.76rem; cursor:pointer;">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- Modal Edit Foto --}}
<div id="editPhotoModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:22px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.05rem; font-weight:800;">Edit Foto Kegiatan</h3>
        <form id="editPhotoForm" method="POST" enctype="multipart/form-data" onsubmit="return compressAndSubmit(this, event)">
            @csrf @method('PUT')
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Ganti Foto (Opsional)</label>
                <input type="file" name="photo" accept="image/*" style="width:100%; font-size:0.82rem;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Kategori / Tag</label>
                <input type="text" name="tag" id="epTag" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul / Keterangan</label>
                <input type="text" name="caption" id="epCaption" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Orientasi</label>
                <select name="orientation" id="epOrientation" style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="landscape">Landscape (Mendatar)</option>
                    <option value="portrait">Portrait (Tegak)</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('editPhotoModal').style.display='none'" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; border:none; background:#1d4ed8; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Video --}}
<div id="editVideoModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:22px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.05rem; font-weight:800;">Edit Video Testimoni</h3>
        <form id="editVideoForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Judul Video</label>
                <input type="text" name="title" id="evTitle" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Link YouTube</label>
                <input type="text" name="youtube_url" id="evUrl" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Orientasi</label>
                <select name="orientation" id="evOrientation" style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
                    <option value="landscape">Landscape (16:9)</option>
                    <option value="portrait">Portrait / Shorts (9:16)</option>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('editVideoModal').style.display='none'" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; border:none; background:#1d4ed8; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Testimoni --}}
<div id="editTestiModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:22px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.05rem; font-weight:800;">Edit Testimoni Tulisan</h3>
        <form id="editTestiForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Nama</label>
                <input type="text" name="name" id="etName" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Keterangan / Wali Murid</label>
                <input type="text" name="role" id="etRole" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Isi Testimoni</label>
                <textarea name="quote" id="etQuote" rows="3" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('editTestiModal').style.display='none'" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; border:none; background:#1d4ed8; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit FAQ --}}
<div id="editFaqModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:22px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.05rem; font-weight:800;">Edit FAQ PPDB</h3>
        <form id="editFaqForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Pertanyaan</label>
                <input type="text" name="q" id="efQ" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Jawaban</label>
                <textarea name="a" id="efA" rows="3" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('editFaqModal').style.display='none'" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; border:none; background:#1d4ed8; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Prestasi --}}
<div id="editAchModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:22px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.05rem; font-weight:800;">Edit Prestasi</h3>
        <form id="editAchForm" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Nama Prestasi / Juara</label>
                <input type="text" name="title" id="eaTitle" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Tingkat</label>
                <input type="text" name="level" id="eaLevel" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Tahun</label>
                <input type="text" name="year" id="eaYear" required style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('editAchModal').style.display='none'" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; border:none; background:#1d4ed8; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditAchModal(idx, title, level, year) {
    document.getElementById('eaTitle').value = title;
    document.getElementById('eaLevel').value = level;
    document.getElementById('eaYear').value = year;
    document.getElementById('editAchForm').action = "{{ url('/landing-settings/achievements') }}/" + idx;
    document.getElementById('editAchModal').style.display = 'flex';
}
function openEditPhotoModal(idx, tag, caption, orientation) {
    document.getElementById('epTag').value = tag;
    document.getElementById('epCaption').value = caption;
    document.getElementById('epOrientation').value = orientation || 'landscape';
    document.getElementById('editPhotoForm').action = "{{ url('/landing-settings/photos') }}/" + idx;
    document.getElementById('editPhotoModal').style.display = 'flex';
}
function openEditVideoModal(idx, title, url, orientation) {
    document.getElementById('evTitle').value = title;
    document.getElementById('evUrl').value = url;
    document.getElementById('evOrientation').value = orientation || 'landscape';
    document.getElementById('editVideoForm').action = "{{ url('/landing-settings/videos') }}/" + idx;
    document.getElementById('editVideoModal').style.display = 'flex';
}
function openEditTestiModal(idx, name, role, quote) {
    document.getElementById('etName').value = name;
    document.getElementById('etRole').value = role;
    document.getElementById('etQuote').value = quote;
    document.getElementById('editTestiForm').action = "{{ url('/landing-settings/testimonials') }}/" + idx;
    document.getElementById('editTestiModal').style.display = 'flex';
}
function openEditFaqModal(idx, q, a) {
    document.getElementById('efQ').value = q;
    document.getElementById('efA').value = a;
    document.getElementById('editFaqForm').action = "{{ url('/landing-settings/faqs') }}/" + idx;
    document.getElementById('editFaqModal').style.display = 'flex';
}
// Kompresi gambar otomatis di browser sebelum upload (5MB -> ~120KB) agar upload super cepat di HP & Laptop
function compressAndSubmit(form, event) {
    const fileInput = form.querySelector('input[type="file"]');
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
        return true;
    }
    const file = fileInput.files[0];
    if (!file.type.startsWith('image/') || file.size <= 300 * 1024) {
        return true;
    }

    event.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengompres & Mengunggah...';
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        const img = new Image();
        img.onload = function() {
            const maxW = 1280;
            let w = img.width;
            let h = img.height;
            if (w > maxW) {
                h = Math.round((h * maxW) / w);
                w = maxW;
            }
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, w, h);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.80);
            let hidden = form.querySelector('input[name="compressed_image"]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'compressed_image';
                form.appendChild(hidden);
            }
            hidden.value = dataUrl;
            fileInput.value = '';
            form.submit();
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
    return false;
}
</script>
@endsection
