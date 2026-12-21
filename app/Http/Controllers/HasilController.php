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
                    'forum' => $c->forum_name,
                    'kode'  => $this->ringkas($c->city_code),
                    'waktu' => $this->waktu($c->created_at),
                    'kartu' => [$this->kartu($c->card1), $this->kartu($c->card2), $this->kartu($c->card3)],
                ];
            })->all();

        // Kota unik yang sudah pernah muncul, beserta berapa kali.
        $ditemukan = CityResult::selectRaw('city_code, COUNT(*) as jumlah')
            ->groupBy('city_code')->orderBy('city_code')->get()
            ->map(fn ($r) => ['kode' => $this->ringkas($r->city_code), 'jumlah' => (int) $r->jumlah])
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
