<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Roulette Role API - "Roda yang Mengingat".
 *
 *  1. Server yang menentukan hasil. Klien hanya memutar roda sebanyak `rotation`.
 *  2. `requestId` membuat /spin idempoten: permintaan yang sama selalu dijawab
 *     hasil yang sama, jadi kirim ulang tidak pernah menghasilkan putaran kedua.
 *  3. Peran yang lama tidak muncul jadi sedikit lebih mungkin keluar (PITY),
 *     supaya undian terasa adil. Set PITY = 0 untuk mematikannya.
 *
 * Ingatan disimpan di cache berbasis berkas (storage/framework/cache), tanpa
 * tabel database, sehingga tidak perlu migrasi.
 */
class RouletteController extends Controller
{
    // Urutan = searah jarum jam, mulai dari jam 12. Satu irisan = 360 / jumlah peran derajat.
    private const ROLES = [
        ['id' => 'goblin', 'name' => 'Goblin',         'weight' => 35],
        ['id' => 'reaper', 'name' => 'Pencabut Nyawa', 'weight' => 10],
        ['id' => 'wizard', 'name' => 'Penyihir',       'weight' => 30],
        ['id' => 'king',   'name' => 'Raja',           'weight' => 25],
    ];

    private const PITY = 5;              // tambahan bobot tiap putaran sebuah peran tidak muncul
    private const SPIN_SECONDS = 4.0;    // lama animasi yang disarankan untuk klien
    private const MIN_TURNS = 4;
    private const MAX_TURNS = 6;
    private const MEMORY_SECONDS = 86400; // ingatan requestId dan pity bertahan 1 hari

    /** GET /wheel - daftar irisan roda. */
    public function wheel(): JsonResponse
    {
        $slices = [];
        foreach (self::ROLES as $r) {
            $slices[] = ['id' => $r['id'], 'name' => $r['name'], 'weight' => $r['weight']];
        }

        return response()->json(['status' => 'ok', 'slices' => $slices]);
    }

    /** POST /spin - minta hasil satu putaran. */
    public function spin(Request $request): JsonResponse
    {
        $requestId = $this->text($request->input('requestId'));
        $player = $this->text($request->input('playerName'));
        if ($player === '') {
            $player = 'anon';
        }

        if ($requestId === '' || strlen($requestId) > 100) {
            return response()->json(
                ['status' => 'error', 'message' => 'requestId wajib diisi (maksimal 100 karakter)'],
                400
            );
        }

        $store = Cache::store('file');
        $key = 'roulette:req:' . hash('sha256', $requestId);

        $work = function () use ($store, $key, $requestId, $player): JsonResponse {
            $cached = $store->get($key);
            if ($cached !== null) {
                $cached['replayed'] = true;
                return response()->json($cached);
            }

            $index = $this->choose($store, $player);
            $role = self::ROLES[$index];

            $result = [
                'status' => 'ok',
                'requestId' => $requestId,
                'roleId' => $role['id'],
                'roleName' => $role['name'],
                'sliceIndex' => $index,
                'rotation' => $this->rotationFor($index),
                'durationSeconds' => self::SPIN_SECONDS,
                'replayed' => false,
            ];

            $store->put($key, $result, self::MEMORY_SECONDS);
            return response()->json($result);
        };

        // Kunci agar dua permintaan bersamaan tidak saling menimpa. Bila penyimpanan
        // tidak mendukung kunci, tetap jalan tanpa kunci.
        try {
            $lock = $store->lock('roulette:lock', 5);
        } catch (\Throwable $e) {
            $lock = null;
        }

        if ($lock === null) {
            return $work();
        }

        try {
            return $lock->block(3, $work);
        } catch (LockTimeoutException $e) {
            return response()->json(['status' => 'error', 'message' => 'Server sibuk, coba lagi'], 503);
        }
    }

    /** Pilih indeks peran berdasarkan bobot + pity, lalu perbarui ingatan pemain. */
    private function choose($store, string $player): int
    {
        $missKey = 'roulette:misses:' . hash('sha256', $player);
        $misses = $store->get($missKey, []);

        $weights = [];
        foreach (self::ROLES as $i => $r) {
            $weights[$i] = $r['weight'] + self::PITY * ($misses[$r['id']] ?? 0);
        }

        $roll = random_int(1, array_sum($weights));
        $index = 0;
        $acc = 0;
        foreach ($weights as $i => $w) {
            $acc += $w;
            if ($roll <= $acc) {
                $index = $i;
                break;
            }
        }

        foreach (self::ROLES as $i => $r) {
            $misses[$r['id']] = ($i === $index) ? 0 : (($misses[$r['id']] ?? 0) + 1);
        }
        $store->put($missKey, $misses, self::MEMORY_SECONDS);

        return $index;
    }

    /** Total derajat putaran SEARAH jarum jam agar irisan $index berhenti di penunjuk (jam 12). */
    private function rotationFor(int $index): float
    {
        $size = 360 / count(self::ROLES);
        $jitter = (random_int(-350, 350) / 1000) * $size;   // tetap di dalam irisan
        $landing = $index * $size + $size / 2 + $jitter;
        $toPointer = fmod(360 - $landing, 360);
        $turns = random_int(self::MIN_TURNS, self::MAX_TURNS);

        return round($turns * 360 + $toPointer, 1);
    }

    private function text($value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }
}
