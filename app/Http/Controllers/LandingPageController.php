<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
    private function checkAccess(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'curriculum'])) {
            abort(403, 'Akses ditolak. Hanya Admin dan Tim Kurikulum yang dapat mengelola Landing Page.');
        }
    }

    public static function defaultConfig(): array
    {
        return [
            'hero_badge' => 'Penerimaan Peserta Didik Baru',
            'tagline'    => 'Sekolah Bahagia dengan Mimpi Luar Biasa',
            'hero_desc'  => "Membentuk generasi Qur'ani yang berakhlak mulia, cerdas, berjiwa pemimpin, dan peduli lingkungan bersama SDIT AN NADZIR.",
            'admisi_url'         => 'https://admisi.annadzir.sch.id',
            'accreditation'      => 'A',
            'show_students'      => true,
            'show_accreditation' => true,
            'show_eskuls'        => true,
            'hero_image'    => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=900&q=80',
            'wa_number'     => '6281234567890',
            'maps_url'      => 'https://maps.google.com/?q=SDIT+AN+NADZIR+Cinangka+Serang',
            'instagram_url'     => '',
            'youtube_url'       => '',
            'tiktok_url'        => '',
            'profile_video_url' => '',
            'profile_video_title' => 'Video Profil SDIT AN NADZIR',
            'cta_title'     => 'Siap Bergabung Bersama Keluarga Besar SDIT AN NADZIR?',
            'cta_desc'   => 'Kuota terbatas! Daftarkan putra-putri Anda secara online sekarang.',
            'faqs'       => [
                [
                    'q' => 'Berapa usia minimal pendaftaran Kelas 1 SDIT AN NADZIR?',
                    'a' => 'Usia minimal calon siswa Kelas 1 adalah 6 tahun pada bulan Juli tahun ajaran berjalan.',
                ],
                [
                    'q' => 'Program apa saja yang tersedia (Full Day / Boarding)?',
                    'a' => 'Tersedia program Reguler / Full Day dan Boarding dengan pembinaan intensif Al-Qur\'an (Tilawati & Tahfidz) serta karakter SMILE.',
                ],
                [
                    'q' => 'Bagaimana cara mendaftar secara online?',
                    'a' => 'Klik tombol Daftar Sekarang untuk langsung mengisi formulir di portal admisi.annadzir.sch.id atau hubungi Admin PPDB via WhatsApp.',
                ],
            ],
            'photos'     => [
                [
                    'url'     => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=800&q=80',
                    'tag'     => 'Akademik',
                    'caption' => 'Pembelajaran Aktif & Menyenangkan',
                ],
                [
                    'url'     => 'https://images.unsplash.com/photo-1609599006353-e629aaabfeae?auto=format&fit=crop&w=800&q=80',
                    'tag'     => "Qur'an",
                    'caption' => 'Halaqah Tilawati & Tahfidz',
                ],
                [
                    'url'     => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                    'tag'     => 'Eskul',
                    'caption' => 'Ekstrakurikuler & Karakter Pemimpin',
                ],
            ],
            'videos'     => [
                [
                    'title'     => 'Kesan Wali Murid Kelas 1 SDIT AN NADZIR',
                    'embed_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                    'thumb'     => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80',
                ],
                [
                    'title'     => 'Perkembangan Hafalan & Karakter Anak',
                    'embed_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                    'thumb'     => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=700&q=80',
                ],
            ],
            'testimonials' => [
                [
                    'name'  => 'Bunda Aisyah',
                    'role'  => 'Wali Murid Kelas 2',
                    'quote' => "Alhamdulillah anak saya senang sekali berangkat ke sekolah setiap pagi. Guru-gurunya sabar, hafalan Qur'annya berkembang pesat, dan adabnya di rumah jauh lebih baik.",
                ],
                [
                    'name'  => 'Ayah Muhammad',
                    'role'  => 'Wali Murid Kelas 4',
                    'quote' => 'Program SMILE benar-benar terasa. Anak jadi lebih mandiri, berani tampil, dan laporan perkembangan Tilawati & Tahfidz-nya sangat jelas.',
                ],
            ],
            'achievements' => [
                [
                    'title' => 'Juara 1 Lomba Tahfidz Al-Qur\'an',
                    'level' => 'Tingkat Kecamatan',
                    'year'  => '2026',
                ],
                [
                    'title' => 'Juara 2 Turnamen Futsal Pelajar',
                    'level' => 'Tingkat Kabupaten',
                    'year'  => '2026',
                ],
            ],
            'vision' => "Menjadi Sekolah Dasar Islam Terpadu yang unggul dalam membentuk generasi Qur'ani, berakhlak mulia, cerdas, dan berwawasan lingkungan.",
            'missions' => [
                "Menanamkan akidah shahihah dan pembiasaan ibadah sejak dini.",
                "Mengembangkan pembelajaran Al-Qur'an metode Tilawati dan Tahfidz secara terukur.",
                "Menumbuhkan karakter S.M.I.L.E dalam setiap aktivitas belajar dan ekstrakurikuler.",
            ],
            'smile_kicker' => 'Karakter Utama Siswa',
            'smile_title'  => 'S.M.I.L.E',
            'smile_items'  => [
                ['letter' => 'S', 'word' => 'Sholeh', 'desc' => "Taat beribadah, berakhlak karimah, dan mencintai Al-Qur'an."],
                ['letter' => 'M', 'word' => 'Muslih', 'desc' => 'Menjadi pribadi pembawa kebaikan dan teladan bagi sesama.'],
                ['letter' => 'I', 'word' => 'Intellectual Curiosity', 'desc' => 'Rasa ingin tahu tinggi, kritis, kreatif, dan gemar belajar.'],
                ['letter' => 'L', 'word' => 'Leadership', 'desc' => 'Mandiri, bertanggung jawab, dan siap menjadi pemimpin masa depan.'],
                ['letter' => 'E', 'word' => 'Environmentally', 'desc' => 'Peduli, bersih, dan menjaga kelestarian lingkungan sekitar.'],
            ],
            'program_kicker' => 'Kurikulum & Pembinaan',
            'program_title'  => 'Program Unggulan Sekolah',
            'program_items'  => [
                ['icon' => 'fas fa-quran', 'title' => 'Tahfidz & Tilawati', 'desc' => "Pembinaan bacaan Al-Qur'an bersanad & target hafalan terukur."],
                ['icon' => 'fas fa-book-open', 'title' => 'Akademik & Calistung', 'desc' => 'Pendampingan literasi & numerasi menyenangkan sejak kelas 1.'],
                ['icon' => 'fas fa-futbol', 'title' => 'Ekstrakurikuler', 'desc' => 'Futsal, Karate, Panahan, Pramuka, TIK, dan pengembangan bakat.'],
                ['icon' => 'fas fa-heart', 'title' => 'Full Day & Boarding', 'desc' => 'Lingkungan belajar aman, nyaman, dan terpantau digital.'],
            ],
            'section_order' => [
                'profile_video',
                'smile',
                'vision_mission',
                'programs',
                'fees',
                'achievements',
                'photos',
                'collage',
                'activity_videos',
                'videos',
                'testimonials',
                'visit',
                'faqs',
                'cta',
            ],
            'fees_kicker' => 'Informasi PPDB',
            'fees_title'  => 'Rincian Biaya Pendidikan',
            'fees_note'   => 'Biaya dapat disesuaikan dengan gelombang pendaftaran & program yang dipilih.',
            'fees_items'  => [
                ['label' => 'Formulir & Observasi', 'amount' => 'Rp 250.000', 'note' => 'Sekali saat pendaftaran'],
                ['label' => 'Uang Pangkal / Pengembangan', 'amount' => 'Hubungi Admin', 'note' => 'Tersedia skema cicilan'],
                ['label' => 'SPP Bulanan', 'amount' => 'Hubungi Admin', 'note' => 'Termasuk kegiatan harian'],
            ],
            'visit_kicker' => 'Kunjungi Sekolah Kami',
            'visit_title'  => 'Jadwalkan Kunjungan Sekolah',
            'visit_desc'   => 'Ingin melihat langsung lingkungan belajar, fasilitas, dan suasana SDIT AN NADZIR? Jadwalkan kunjungan Anda sekarang.',
            'visit_hours'  => "Senin – Jum'at, 07.30 – 14.00 WIB",
        ];
    }

    public static function getConfig(): array
    {
        $defaults = self::defaultConfig();
        $raw = Setting::where('key', 'landing_page_config')->value('value');
        if (!$raw) {
            return $defaults;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }
        return array_merge($defaults, $decoded);
    }

    private function saveConfig(array $config): void
    {
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE settings MODIFY value LONGTEXT NULL');
        } catch (\Throwable $e) {
            // Ignore if already LONGTEXT or no permission
        }

        Setting::updateOrCreate(
            ['key' => 'landing_page_config'],
            ['value' => json_encode($config, JSON_UNESCAPED_UNICODE)]
        );
    }

    public function index()
    {
        $this->checkAccess();
        $config = self::getConfig();
        return view('landing.settings', compact('config'));
    }

    private function saveUploadedMedia($file, string $prefix): array
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $ext;

        $dir = public_path('uploads/landing');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            $file->move($dir, $filename);
            return [
                'url'     => '/uploads/landing/' . $filename,
                'storage' => 'uploads/landing/' . $filename,
            ];
        }

        // Fallback untuk gambar kecil jika folder public/ tidak writable
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        if (str_starts_with($mime, 'image/') && $file->getSize() <= 2 * 1024 * 1024) {
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            return [
                'url'     => "data:{$mime};base64,{$base64}",
                'storage' => null,
            ];
        }

        $path = $file->storeAs('landing', $filename, 'public');
        return [
            'url'     => '/storage/' . $path,
            'storage' => $path,
        ];
    }

    private function saveUploadedImage($file, string $prefix): array
    {
        return $this->saveUploadedMedia($file, $prefix);
    }

    public function updateGeneral(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'hero_badge' => 'required|string|max:120',
            'tagline'    => 'required|string|max:200',
            'hero_desc'  => 'required|string|max:600',
            'admisi_url'    => 'required|url|max:255',
            'accreditation' => 'required|string|max:20',
            'wa_number'     => 'nullable|string|max:30',
            'maps_url'      => 'nullable|url|max:400',
            'instagram_url'       => 'nullable|url|max:300',
            'youtube_url'         => 'nullable|url|max:300',
            'tiktok_url'          => 'nullable|url|max:300',
            'profile_video_url'   => 'nullable|string|max:300',
            'profile_video_title' => 'nullable|string|max:140',
            'hero_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'cta_title'     => 'required|string|max:200',
            'cta_desc'      => 'required|string|max:400',
        ]);

        $config = self::getConfig();
        if ($request->filled('compressed_image') && str_starts_with($request->compressed_image, 'data:image/')) {
            $config['hero_image'] = $request->compressed_image;
            $config['hero_image_storage'] = null;
        } elseif ($request->hasFile('hero_image')) {
            if (!empty($config['hero_image_storage']) && file_exists(public_path($config['hero_image_storage']))) {
                @unlink(public_path($config['hero_image_storage']));
            }
            $saved = $this->saveUploadedImage($request->file('hero_image'), 'hero');
            $config['hero_image'] = $saved['url'];
            $config['hero_image_storage'] = $saved['storage'];
        }

        $config['hero_badge']    = $request->hero_badge;
        $config['tagline']       = $request->tagline;
        $config['hero_desc']     = $request->hero_desc;
        $config['admisi_url']         = $request->admisi_url;
        $config['accreditation']      = $request->accreditation;
        $config['show_students']      = $request->boolean('show_students');
        $config['show_accreditation'] = $request->boolean('show_accreditation');
        $config['show_eskuls']        = $request->boolean('show_eskuls');
        $config['wa_number']     = preg_replace('/[^0-9]/', '', (string) $request->wa_number);
        $config['maps_url']      = $request->maps_url ?? '';
        $config['instagram_url']       = $request->instagram_url ?? '';
        $config['youtube_url']         = $request->youtube_url ?? '';
        $config['tiktok_url']          = $request->tiktok_url ?? '';
        $config['profile_video_title'] = $request->profile_video_title ?: 'Video Profil SDIT AN NADZIR';

        $pvUrl = trim((string) $request->profile_video_url);
        if ($pvUrl !== '' && preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $pvUrl, $m)) {
            $config['profile_video_url'] = "https://www.youtube.com/embed/{$m[1]}";
        } else {
            $config['profile_video_url'] = $pvUrl;
        }
        $config['cta_title']     = $request->cta_title;
        $config['cta_desc']      = $request->cta_desc;

        $this->saveConfig($config);
        ActivityLog::log('Landing Page', 'Update Teks', 'Memperbarui teks utama Landing Page promosi sekolah.');

        return back()->with('success', 'Teks & link pendaftaran Landing Page berhasil diperbarui!');
    }

    public function storePhoto(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'photo'            => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,mp4,webm,mov,pdf,ppt,pptx|max:25600',
            'compressed_image' => 'nullable|string',
            'tag'              => 'required|string|max:40',
            'caption'          => 'required|string|max:140',
            'orientation'      => 'nullable|in:landscape,portrait',
        ]);

        $mediaType = 'image';
        if ($request->filled('compressed_image') && str_starts_with($request->compressed_image, 'data:image/')) {
            $saved = ['url' => $request->compressed_image, 'storage' => null];
        } elseif ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $ext = strtolower($file->getClientOriginalExtension() ?: '');
            if (in_array($ext, ['mp4', 'webm', 'mov'])) {
                $mediaType = 'video';
            } elseif (in_array($ext, ['pdf', 'ppt', 'pptx'])) {
                $mediaType = 'document';
            }
            $saved = $this->saveUploadedMedia($file, 'media');
        } else {
            return back()->withErrors(['photo' => 'Silakan pilih file media (Foto, Video, PDF, atau PPT) terlebih dahulu.']);
        }

        $config = self::getConfig();
        $config['photos'][] = [
            'url'         => $saved['url'],
            'storage'     => $saved['storage'],
            'media_type'  => $mediaType,
            'ext'         => $ext ?? 'jpg',
            'tag'         => $request->tag,
            'caption'     => $request->caption,
            'orientation' => $request->input('orientation', 'landscape'),
        ];

        $this->saveConfig($config);
        ActivityLog::log('Landing Page', 'Tambah Media', "Menambahkan media ({$mediaType}): {$request->caption}");

        return back()->with('success', 'Media berhasil ditambahkan ke Landing Page!');
    }

    public function destroyPhoto($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['photos'][$index])) {
            if (!empty($config['photos'][$index]['storage'])) {
                $rel = $config['photos'][$index]['storage'];
                if (file_exists(public_path($rel))) {
                    @unlink(public_path($rel));
                } else {
                    Storage::disk('public')->delete($rel);
                }
            }
            array_splice($config['photos'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'Foto kegiatan berhasil dihapus.');
    }

    public function updatePhoto(Request $request, $index)
    {
        $this->checkAccess();
        $request->validate([
            'tag'              => 'required|string|max:40',
            'caption'          => 'required|string|max:140',
            'orientation'      => 'nullable|in:landscape,portrait',
            'compressed_image' => 'nullable|string',
        ]);

        $config = self::getConfig();
        if (isset($config['photos'][$index])) {
            $config['photos'][$index]['tag']         = $request->tag;
            $config['photos'][$index]['caption']     = $request->caption;
            $config['photos'][$index]['orientation'] = $request->input('orientation', $config['photos'][$index]['orientation'] ?? 'landscape');
            if ($request->filled('compressed_image') && str_starts_with($request->compressed_image, 'data:image/')) {
                $config['photos'][$index]['url']     = $request->compressed_image;
                $config['photos'][$index]['storage'] = null;
            }
            $this->saveConfig($config);
        }
        return back()->with('success', 'Foto kegiatan berhasil diperbarui!');
    }

    public function storeVideo(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'title'       => 'required|string|max:140',
            'youtube_url' => 'required|string|max:300',
            'orientation' => 'nullable|in:landscape,portrait',
        ]);

        // Konversi URL YouTube biasa / shorts / youtu.be ke embed URL
        $url = trim($request->youtube_url);
        $videoId = null;
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            $videoId = $m[1];
        }
        $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : $url;
        $thumb = $videoId ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg" : 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80';

        $config = self::getConfig();
        $config['videos'][] = [
            'title'       => $request->title,
            'embed_url'   => $embedUrl,
            'thumb'       => $thumb,
            'orientation' => $request->input('orientation', str_contains($url, '/shorts/') ? 'portrait' : 'landscape'),
        ];

        $this->saveConfig($config);
        ActivityLog::log('Landing Page', 'Tambah Video', "Menambahkan video testimoni: {$request->title}");

        return back()->with('success', 'Video testimoni berhasil ditambahkan!');
    }

    public function destroyVideo($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['videos'][$index])) {
            array_splice($config['videos'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'Video testimoni berhasil dihapus.');
    }

    public function updateVideo(Request $request, $index)
    {
        $this->checkAccess();
        $request->validate([
            'title'       => 'required|string|max:140',
            'youtube_url' => 'required|string|max:300',
            'orientation' => 'nullable|in:landscape,portrait',
        ]);

        $url = trim($request->youtube_url);
        $videoId = null;
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            $videoId = $m[1];
        }
        $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : $url;
        $thumb = $videoId ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg" : 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80';

        $config = self::getConfig();
        if (isset($config['videos'][$index])) {
            $config['videos'][$index]['title']       = $request->title;
            $config['videos'][$index]['embed_url']   = $embedUrl;
            $config['videos'][$index]['thumb']       = $thumb;
            $config['videos'][$index]['orientation'] = $request->input('orientation', $config['videos'][$index]['orientation'] ?? 'landscape');
            $this->saveConfig($config);
        }
        return back()->with('success', 'Video testimoni berhasil diperbarui!');
    }

    public function storeTestimonial(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'name'  => 'required|string|max:80',
            'role'  => 'required|string|max:80',
            'quote' => 'required|string|max:500',
        ]);

        $config = self::getConfig();
        $config['testimonials'][] = [
            'name'  => $request->name,
            'role'  => $request->role,
            'quote' => $request->quote,
        ];

        $this->saveConfig($config);
        ActivityLog::log('Landing Page', 'Tambah Testimoni', "Menambahkan testimoni tulisan dari {$request->name}");

        return back()->with('success', 'Testimoni tulisan berhasil ditambahkan!');
    }

    public function destroyTestimonial($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['testimonials'][$index])) {
            array_splice($config['testimonials'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    public function updateTestimonial(Request $request, $index)
    {
        $this->checkAccess();
        $request->validate([
            'name'  => 'required|string|max:80',
            'role'  => 'required|string|max:80',
            'quote' => 'required|string|max:500',
        ]);

        $config = self::getConfig();
        if (isset($config['testimonials'][$index])) {
            $config['testimonials'][$index] = [
                'name'  => $request->name,
                'role'  => $request->role,
                'quote' => $request->quote,
            ];
            $this->saveConfig($config);
        }
        return back()->with('success', 'Testimoni berhasil diperbarui!');
    }

    public function storeFaq(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'q' => 'required|string|max:250',
            'a' => 'required|string|max:600',
        ]);

        $config = self::getConfig();
        $config['faqs'][] = [
            'q' => $request->q,
            'a' => $request->a,
        ];

        $this->saveConfig($config);
        return back()->with('success', 'FAQ PPDB berhasil ditambahkan!');
    }

    public function destroyFaq($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['faqs'][$index])) {
            array_splice($config['faqs'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function updateFaq(Request $request, $index)
    {
        $this->checkAccess();
        $request->validate([
            'q' => 'required|string|max:250',
            'a' => 'required|string|max:600',
        ]);

        $config = self::getConfig();
        if (isset($config['faqs'][$index])) {
            $config['faqs'][$index] = [
                'q' => $request->q,
                'a' => $request->a,
            ];
            $this->saveConfig($config);
        }
        return back()->with('success', 'FAQ berhasil diperbarui!');
    }

    public function storeAchievement(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'title' => 'required|string|max:160',
            'level' => 'required|string|max:80',
            'year'  => 'required|string|max:10',
        ]);

        $config = self::getConfig();
        $config['achievements'][] = [
            'title' => $request->title,
            'level' => $request->level,
            'year'  => $request->year,
        ];

        $this->saveConfig($config);
        return back()->with('success', 'Prestasi berhasil ditambahkan!');
    }

    public function updateAchievement(Request $request, $index)
    {
        $this->checkAccess();
        $request->validate([
            'title' => 'required|string|max:160',
            'level' => 'required|string|max:80',
            'year'  => 'required|string|max:10',
        ]);

        $config = self::getConfig();
        if (isset($config['achievements'][$index])) {
            $config['achievements'][$index] = [
                'title' => $request->title,
                'level' => $request->level,
                'year'  => $request->year,
            ];
            $this->saveConfig($config);
        }
        return back()->with('success', 'Prestasi berhasil diperbarui!');
    }

    public function destroyAchievement($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['achievements'][$index])) {
            array_splice($config['achievements'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'Prestasi berhasil dihapus.');
    }

    public function updateVisionMission(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'vision'   => 'required|string|max:500',
            'missions' => 'required|string|max:2000',
        ]);

        $missionsList = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $request->missions))));

        $config = self::getConfig();
        $config['vision']   = $request->vision;
        $config['missions'] = $missionsList;

        $this->saveConfig($config);
        return back()->with('success', 'Visi & Misi Sekolah berhasil diperbarui!');
    }

    public function updateSmile(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'smile_kicker' => 'required|string|max:120',
            'smile_title'  => 'required|string|max:120',
            'items'        => 'required|array|min:1',
            'items.*.letter' => 'required|string|max:10',
            'items.*.word'   => 'required|string|max:120',
            'items.*.desc'   => 'required|string|max:300',
            'items.*.image'  => 'nullable|file|max:10240',
        ]);

        $config = self::getConfig();
        $existingItems = $config['smile_items'] ?? [];

        $items = [];
        foreach ($request->items as $idx => $item) {
            $imagePath = $existingItems[$idx]['image'] ?? null;

            if (!empty($item['remove_image'])) {
                $imagePath = null;
            }

            if ($request->hasFile("items.{$idx}.image")) {
                $saved = $this->saveUploadedImage($request->file("items.{$idx}.image"), "smile_{$idx}");
                $imagePath = $saved['url'];
            }

            $items[] = [
                'letter' => trim($item['letter']),
                'word'   => trim($item['word']),
                'desc'   => trim($item['desc']),
                'image'  => $imagePath,
            ];
        }

        $config['smile_kicker'] = trim($request->smile_kicker);
        $config['smile_title']  = trim($request->smile_title);
        $config['smile_items']  = $items;

        $this->saveConfig($config);
        return back()->with('success', 'Karakter S.M.I.L.E berhasil diperbarui!');
    }

    public function updatePrograms(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'program_kicker' => 'required|string|max:120',
            'program_title'  => 'required|string|max:120',
            'items'          => 'required|array|min:1',
            'items.*.icon'   => 'nullable|string|max:80',
            'items.*.title'  => 'required|string|max:120',
            'items.*.desc'   => 'required|string|max:300',
        ]);

        $items = [];
        foreach ($request->items as $item) {
            $title = trim($item['title'] ?? '');
            $desc  = trim($item['desc'] ?? '');
            if ($title === '' && $desc === '') {
                continue;
            }
            $items[] = [
                'icon'  => trim($item['icon'] ?? '') ?: 'fas fa-star',
                'title' => $title,
                'desc'  => $desc,
            ];
        }

        $config = self::getConfig();
        $config['program_kicker'] = trim($request->program_kicker);
        $config['program_title']  = trim($request->program_title);
        $config['program_items']  = $items;

        $this->saveConfig($config);
        return back()->with('success', 'Program Unggulan Sekolah berhasil diperbarui!');
    }

    public function updateSectionOrder(Request $request)
    {
        $this->checkAccess();
        $allowed = [
            'profile_video',
            'smile',
            'vision_mission',
            'programs',
            'fees',
            'achievements',
            'photos',
            'collage',
            'activity_videos',
            'videos',
            'testimonials',
            'visit',
            'faqs',
            'cta',
        ];

        $order = $request->input('section_order', []);
        if (!is_array($order)) {
            $order = [];
        }

        $clean = array_values(array_unique(array_intersect($order, $allowed)));
        foreach ($allowed as $key) {
            if (!in_array($key, $clean, true)) {
                $clean[] = $key;
            }
        }

        $config = self::getConfig();
        $config['section_order'] = $clean;
        $this->saveConfig($config);

        return back()->with('success', 'Urutan posisi konten Landing Page berhasil disimpan!');
    }

    public function updateFees(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'fees_kicker' => 'required|string|max:120',
            'fees_title'  => 'required|string|max:120',
            'fees_note'   => 'nullable|string|max:300',
            'fees_image'  => 'nullable|file|max:10240',
            'items'       => 'nullable|array',
            'items.*.label'  => 'required_with:items|string|max:120',
            'items.*.amount' => 'required_with:items|string|max:80',
            'items.*.note'   => 'nullable|string|max:160',
        ]);

        $items = [];
        foreach (($request->items ?? []) as $item) {
            $label  = trim($item['label'] ?? '');
            $amount = trim($item['amount'] ?? '');
            if ($label === '' && $amount === '') {
                continue;
            }
            $items[] = [
                'label'  => $label,
                'amount' => $amount,
                'note'   => trim($item['note'] ?? ''),
            ];
        }

        $config = self::getConfig();
        $config['fees_kicker'] = trim($request->fees_kicker);
        $config['fees_title']  = trim($request->fees_title);
        $config['fees_note']   = trim($request->fees_note ?? '');
        $config['fees_items']  = $items;

        if ($request->boolean('remove_fees_image')) {
            $config['fees_image'] = null;
        }
        if ($request->hasFile('fees_image')) {
            $saved = $this->saveUploadedImage($request->file('fees_image'), 'fees');
            $config['fees_image'] = $saved['url'];
        }

        $this->saveConfig($config);
        return back()->with('success', 'Rincian Biaya Pendidikan berhasil diperbarui!');
    }

    public function updateVisit(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'visit_kicker'   => 'required|string|max:120',
            'visit_title'    => 'required|string|max:120',
            'visit_desc'     => 'required|string|max:400',
            'visit_hours'    => 'required|string|max:120',
            'visit_whatsapp' => 'nullable|string|max:30',
        ]);

        $config = self::getConfig();
        $config['visit_kicker']   = trim($request->visit_kicker);
        $config['visit_title']    = trim($request->visit_title);
        $config['visit_desc']     = trim($request->visit_desc);
        $config['visit_hours']    = trim($request->visit_hours);
        $config['visit_whatsapp'] = preg_replace('/[^0-9]/', '', $request->visit_whatsapp ?? '');

        $this->saveConfig($config);
        return back()->with('success', 'Pengaturan Jadwalkan Kunjungan berhasil diperbarui!');
    }

    public function storeCollage(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'compressed_image' => 'nullable|string',
            'caption'          => 'nullable|string|max:140',
        ]);

        if ($request->filled('compressed_image') && str_starts_with($request->compressed_image, 'data:image/')) {
            $saved = ['url' => $request->compressed_image, 'storage' => null];
        } elseif ($request->hasFile('photo')) {
            $saved = $this->saveUploadedMedia($request->file('photo'), 'collage');
        } else {
            return back()->withErrors(['photo' => 'Silakan pilih foto kolase terlebih dahulu.']);
        }

        $config = self::getConfig();
        $config['collage'][] = [
            'url'     => $saved['url'],
            'storage' => $saved['storage'],
            'caption' => $request->caption ?: 'Momen SDIT AN NADZIR',
        ];

        $this->saveConfig($config);
        return back()->with('success', 'Foto kolase berhasil ditambahkan!');
    }

    public function destroyCollage($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['collage'][$index])) {
            if (!empty($config['collage'][$index]['storage'])) {
                $rel = $config['collage'][$index]['storage'];
                if (file_exists(public_path($rel))) {
                    @unlink(public_path($rel));
                }
            }
            array_splice($config['collage'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'Foto kolase berhasil dihapus.');
    }

    public function storeActivityVideo(Request $request)
    {
        $this->checkAccess();
        $request->validate([
            'title'            => 'required|string|max:140',
            'platform'         => 'required|string|max:30',
            'video_url'        => 'required|url|max:400',
            'orientation'      => 'nullable|in:landscape,portrait',
            'thumbnail'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'compressed_image' => 'nullable|string',
        ]);

        $thumbUrl = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80';
        $thumbStorage = null;
        if ($request->filled('compressed_image') && str_starts_with($request->compressed_image, 'data:image/')) {
            $thumbUrl = $request->compressed_image;
        } elseif ($request->hasFile('thumbnail')) {
            $saved = $this->saveUploadedMedia($request->file('thumbnail'), 'vthumb');
            $thumbUrl = $saved['url'];
            $thumbStorage = $saved['storage'];
        }

        $config = self::getConfig();
        $config['activity_videos'][] = [
            'title'       => $request->title,
            'platform'    => $request->platform,
            'video_url'   => trim($request->video_url),
            'orientation' => $request->input('orientation', 'portrait'),
            'thumb'       => $thumbUrl,
            'storage'     => $thumbStorage,
        ];

        $this->saveConfig($config);
        return back()->with('success', 'Video kegiatan berhasil ditambahkan!');
    }

    public function updateActivityVideo(Request $request, $index)
    {
        $this->checkAccess();
        $request->validate([
            'title'            => 'required|string|max:140',
            'platform'         => 'required|string|max:30',
            'video_url'        => 'required|url|max:400',
            'orientation'      => 'nullable|in:landscape,portrait',
            'thumbnail'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'compressed_image' => 'nullable|string',
        ]);

        $config = self::getConfig();
        if (isset($config['activity_videos'][$index])) {
            $config['activity_videos'][$index]['title']       = $request->title;
            $config['activity_videos'][$index]['platform']    = $request->platform;
            $config['activity_videos'][$index]['video_url']   = trim($request->video_url);
            $config['activity_videos'][$index]['orientation'] = $request->input('orientation', 'portrait');

            if ($request->filled('compressed_image') && str_starts_with($request->compressed_image, 'data:image/')) {
                $config['activity_videos'][$index]['thumb']   = $request->compressed_image;
                $config['activity_videos'][$index]['storage'] = null;
            } elseif ($request->hasFile('thumbnail')) {
                $saved = $this->saveUploadedMedia($request->file('thumbnail'), 'vthumb');
                $config['activity_videos'][$index]['thumb']   = $saved['url'];
                $config['activity_videos'][$index]['storage'] = $saved['storage'];
            }
            $this->saveConfig($config);
        }
        return back()->with('success', 'Video kegiatan berhasil diperbarui!');
    }

    public function destroyActivityVideo($index)
    {
        $this->checkAccess();
        $config = self::getConfig();
        if (isset($config['activity_videos'][$index])) {
            if (!empty($config['activity_videos'][$index]['storage']) && file_exists(public_path($config['activity_videos'][$index]['storage']))) {
                @unlink(public_path($config['activity_videos'][$index]['storage']));
            }
            array_splice($config['activity_videos'], (int) $index, 1);
            $this->saveConfig($config);
        }
        return back()->with('success', 'Video kegiatan berhasil dihapus.');
    }
}
