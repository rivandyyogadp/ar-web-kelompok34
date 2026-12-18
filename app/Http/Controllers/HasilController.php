<?php

namespace App\Http\Controllers;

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

        $stat = [
            'sesi'     => RouletteSession::count(),
            'feedback' => Feedback::count(),
            'rata'     => round((float) Feedback::avg('rating'), 2),
        ];

        return view('hasil', compact('sessions', 'feedbacks', 'stat'));
    }
}
