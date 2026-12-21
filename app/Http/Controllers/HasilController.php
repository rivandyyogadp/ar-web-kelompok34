<?php

namespace App\Http\Controllers;

use App\Models\CityResult;
use App\Models\Feedback;
use App\Models\RouletteSession;

/**
 * Halaman web "Papan Hasil" (/hasil).
 * Alur MVC: route -> controller ini -> model (Eloquent) -> view hasil.blade.php
 * Data dibaca langsung dari database MySQL; tidak ada yang diubah di sini.
 */
class HasilController
{
    private const ROLES = [
        'sovereign' => 'Pemerintah',
        'merchant'  => 'Pengusaha',
        'verdant'   => 'LSM',
        'folk'      => 'Masyarakat',
    ];

    private const TOTAL_KOTA = 27;

    // "R1_A_Taman_Kota" -> ['kode' => 'A', 'nama' => 'Taman Kota']
    private function kartu(string $id): array
    {
        $bagian = explode('_', $id);
        $kode   = strtoupper($bagian[1] ?? '?');
        $nama   = trim(implode(' ', array_slice($bagian, 2)));

        return ['kode' => $kode, 'nama' => $nama !== '' ? $nama : 'Kartu ' . $kode];
    }

    // "CITY_R1_A_R2_B_R3_C" -> "A-B-C"
    private function ringkas(string $cityCode): string
    {
        $b = explode('_', $cityCode);

        return implode('-', [$b[2] ?? '?', $b[4] ?? '?', $b[6] ?? '?']);
    }

    private function waktu($tanggal): string
    {
        return $tanggal ? $tanggal->copy()->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    // Nama forum untuk satu scan. Kalau game tidak mengirim forumName,
    // pakai sesi roulette terakhir yang dibuat sebelum scan tersebut.
    private function forum(CityResult $c): ?string
    {
        return $c->forum_name ?: RouletteSession::where('created_at', '<=', $c->created_at)
            ->latest('id')->value('forum_name');
    }

    // "01-03-03" -> URL public/kota/01-03-03.png (null kalau gambarnya belum ada)
    private function gambar(string $kode): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            $file = "Kota/{$kode}.{$ext}";
            if (is_file(public_path($file))) {
                return asset($file) . '?v=' . filemtime(public_path($file));
            }
        }

        return null;
    }

    public function index()
    {
        $sessions = RouletteSession::with('players')->latest('id')->take(5)->get()
            ->map(function ($s) {
                return [
                    'id'      => $s->id,
                    'forum'   => $s->forum_name,
                    'waktu'   => $this->waktu($s->created_at),
                    'players' => $s->players->map(function ($p) {
                        return [
                            'name' => $p->name,
                            'role' => self::ROLES[$p->role_id] ?? ($p->role_id ?: '-'),
                        ];
                    })->all(),
                ];
            })->all();

        $feedbacks = Feedback::latest('id')->take(10)->get()
            ->map(function ($f) {
                return [
                    'name'    => $f->name,
                    'rating'  => max(0, min(5, (int) $f->rating)),
                    'comment' => $f->comment,
                    'waktu'   => $this->waktu($f->created_at),
                ];
            })->all();

        $cities = CityResult::latest('id')->take(5)->get()
            ->map(function ($c) {
                return [
                    'id'    => $c->id,
                    'forum' => $this->forum($c),
                    'kode'  => $this->ringkas($c->city_code),
                    'waktu' => $this->waktu($c->created_at),
                    'kartu' => [$this->kartu($c->card1), $this->kartu($c->card2), $this->kartu($c->card3)],
                ];
            })->all();

        // Kota unik yang sudah pernah muncul, beserta berapa kali.
        $ditemukan = CityResult::selectRaw('city_code, COUNT(*) as jumlah')
            ->groupBy('city_code')->orderBy('city_code')->get()
            ->map(function ($r) {
                $kode = $this->ringkas($r->city_code);

                return ['kode' => $kode, 'jumlah' => (int) $r->jumlah, 'gambar' => $this->gambar($kode)];
            })
            ->all();

        $dna = [
            'total'     => self::TOTAL_KOTA,
            'ditemukan' => count($ditemukan),
            'slot'      => array_pad($ditemukan, self::TOTAL_KOTA, null),
        ];

        $stat = [
            'sesi'     => RouletteSession::count(),
            'feedback' => Feedback::count(),
            'rata'     => round((float) Feedback::avg('rating'), 2),
        ];

        return view('hasil', compact('sessions', 'feedbacks', 'stat', 'cities', 'dna'));
    }
}
