<?php

namespace App\Http\Controllers;

use App\Models\RoulettePlayer;
use App\Models\RouletteSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * API Roulette Role - Civie Class (v3, database + CRUD).
 *
 *  GET    /wheel                      daftar irisan roda
 *  POST   /sessions                   (Create) daftarkan tim
 *  GET    /sessions/{id}              (Read)   hasil tim
 *  PUT    /sessions/{id}              (Update) ganti nama forum
 *  DELETE /sessions/{id}              (Delete) hapus sesi + pemainnya
 *  POST   /sessions/{id}/spin         satu pemain memutar roda (peran tidak berulang, idempoten)
 *
 * Data disimpan di database: tabel roulette_sessions 1---* roulette_players.
 */
class RouletteController extends Controller
{
    // Urutan = searah jarum jam dari jam 12.
    private const ROLES = [
        ['id' => 'merchant',  'title' => 'The Merchant',  'stakeholder' => 'Pengusaha'],
        ['id' => 'folk',      'title' => 'The Folk',      'stakeholder' => 'Masyarakat'],
        ['id' => 'verdant',   'title' => 'The Verdant',   'stakeholder' => 'LSM'],
        ['id' => 'sovereign', 'title' => 'The Sovereign', 'stakeholder' => 'Pemerintah'],
    ];

    private const PLAYERS = 4;
    private const SPIN_SECONDS = 4.0;
    private const MIN_TURNS = 4;
    private const MAX_TURNS = 6;

    public function wheel(): JsonResponse
    {
        $slices = [];
        foreach (self::ROLES as $i => $r) {
            $slices[] = ['index' => $i, 'id' => $r['id'], 'title' => $r['title'], 'stakeholder' => $r['stakeholder']];
        }
        return response()->json(['status' => 'ok', 'slices' => $slices]);
    }

    /** Create */
    public function createSession(Request $request): JsonResponse
    {
        $forum = $this->text($request->input('forumName'));
        $players = $request->input('players');

        if ($forum === '' || mb_strlen($forum) > 60) {
            return $this->error('forumName wajib diisi (maksimal 60 karakter)', 400);
        }
        if (!is_array($players) || count($players) !== self::PLAYERS) {
            return $this->error('players harus berisi tepat ' . self::PLAYERS . ' nama', 400);
        }

        $clean = [];
        $seen = [];
        foreach (array_values($players) as $p) {
            $name = $this->text($p);
            if ($name === '' || mb_strlen($name) > 30) {
                return $this->error('Nama pemain wajib diisi (maksimal 30 karakter)', 400);
            }
            if (isset($seen[mb_strtolower($name)])) {
                return $this->error('Nama pemain harus berbeda satu sama lain', 400);
            }
            $seen[mb_strtolower($name)] = true;
            $clean[] = $name;
        }

        $publicId = bin2hex(random_bytes(8));

        DB::transaction(function () use ($publicId, $forum, $clean) {
            $session = RouletteSession::create(['public_id' => $publicId, 'forum_name' => $forum]);
            foreach ($clean as $i => $name) {
                $session->players()->create(['slot' => $i + 1, 'name' => $name]);
            }
        });

        return response()->json([
            'status' => 'ok',
            'sessionId' => $publicId,
            'forumName' => $forum,
            'players' => $clean,
            'remaining' => self::PLAYERS,
        ], 201);
    }

    /** Read */
    public function showSession(string $sessionId): JsonResponse
    {
        $session = $this->findSession($sessionId);
        if ($session === null) {
            return $this->error('Sesi tidak ditemukan', 404);
        }

        $items = [];
        foreach ($session->players as $p) {
            $role = $this->roleById($p->role_id);
            $items[] = [
                'slot' => $p->slot,
                'playerName' => $p->name,
                'roleId' => $role['id'] ?? null,
                'title' => $role['title'] ?? null,
                'stakeholder' => $role['stakeholder'] ?? null,
            ];
        }

        return response()->json([
            'status' => 'ok',
            'sessionId' => $session->public_id,
            'forumName' => $session->forum_name,
            'completed' => $session->players->whereNull('role_id')->count() === 0,
            'assignments' => $items,
        ]);
    }

    /** Update - ganti nama forum */
    public function updateSession(Request $request, string $sessionId): JsonResponse
    {
        $session = $this->findSession($sessionId);
        if ($session === null) {
            return $this->error('Sesi tidak ditemukan', 404);
        }

        $forum = $this->text($request->input('forumName'));
        if ($forum === '' || mb_strlen($forum) > 60) {
            return $this->error('forumName wajib diisi (maksimal 60 karakter)', 400);
        }

        $session->update(['forum_name' => $forum]);

        return response()->json(['status' => 'ok', 'sessionId' => $session->public_id, 'forumName' => $session->forum_name]);
    }

    /** Delete */
    public function deleteSession(string $sessionId): JsonResponse
    {
        $session = $this->findSession($sessionId);
        if ($session === null) {
            return $this->error('Sesi tidak ditemukan', 404);
        }

        $session->delete();   // pemain ikut terhapus (cascade)

        return response()->json(['status' => 'ok', 'message' => 'Sesi dihapus']);
    }

    /** Satu pemain memutar roda. */
    public function spin(Request $request, string $sessionId): JsonResponse
    {
        if (!$this->validSessionId($sessionId)) {
            return $this->error('Sesi tidak ditemukan', 404);
        }

        $requestId = $this->text($request->input('requestId'));
        $playerName = $this->text($request->input('playerName'));

        if ($requestId === '' || strlen($requestId) > 100) {
            return $this->error('requestId wajib diisi (maksimal 100 karakter)', 400);
        }
        if ($playerName === '') {
            return $this->error('playerName wajib diisi', 400);
        }

        // Transaksi + kunci baris sesi: dua permintaan bersamaan tidak membagikan peran yang sama.
        return DB::transaction(function () use ($sessionId, $requestId, $playerName): JsonResponse {
            $session = RouletteSession::where('public_id', $sessionId)->lockForUpdate()->first();
            if ($session === null) {
                return $this->error('Sesi tidak ditemukan', 404);
            }

            $players = $session->players()->get();

            // Idempoten: requestId yang sama dijawab hasil yang sama.
            $same = $players->firstWhere('request_id', $requestId);
            if ($same !== null) {
                if (mb_strtolower($same->name) !== mb_strtolower($playerName)) {
                    return $this->error('requestId ini sudah dipakai untuk pemain lain', 409);
                }
                return response()->json($this->spinPayload($session, $same, $players, true));
            }

            $player = $players->first(fn ($p) => mb_strtolower($p->name) === mb_strtolower($playerName));
            if ($player === null) {
                return $this->error('Pemain tidak terdaftar pada sesi ini', 422);
            }
            if ($player->role_id !== null) {
                return $this->error('Pemain ini sudah mendapat peran', 409);
            }

            $taken = $players->pluck('role_id')->filter()->all();
            $free = [];
            foreach (self::ROLES as $i => $r) {
                if (!in_array($r['id'], $taken, true)) {
                    $free[] = $i;
                }
            }
            if (count($free) === 0) {
                return $this->error('Semua peran sudah dibagikan', 409);
            }

            $index = $free[random_int(0, count($free) - 1)];
            $player->role_id = self::ROLES[$index]['id'];
            $player->request_id = $requestId;
            $player->rotation = $this->rotationFor($index);
            $player->save();

            return response()->json($this->spinPayload($session, $player, $players, false));
        });
    }

    // ------------------------------------------------------------------ pembantu

    private function spinPayload(RouletteSession $session, RoulettePlayer $p, $players, bool $replayed): array
    {
        $index = $this->indexOfRole($p->role_id);
        $role = self::ROLES[$index];

        return [
            'status' => 'ok',
            'requestId' => $p->request_id,
            'sessionId' => $session->public_id,
            'playerName' => $p->name,
            'slot' => (int) $p->slot,
            'roleId' => $role['id'],
            'title' => $role['title'],
            'stakeholder' => $role['stakeholder'],
            'sliceIndex' => $index,
            'rotation' => (float) $p->rotation,
            'durationSeconds' => self::SPIN_SECONDS,
            'remaining' => $players->whereNull('role_id')->count(),
            'replayed' => $replayed,
        ];
    }

    /** Total derajat SEARAH jarum jam agar irisan $index berhenti di penunjuk (jam 12). */
    private function rotationFor(int $index): float
    {
        $size = 360 / count(self::ROLES);
        $jitter = (random_int(-350, 350) / 1000) * $size;
        $landing = $index * $size + $size / 2 + $jitter;
        $toPointer = fmod(360 - $landing, 360);
        $turns = random_int(self::MIN_TURNS, self::MAX_TURNS);

        return round($turns * 360 + $toPointer, 1);
    }

    private function findSession(string $sessionId): ?RouletteSession
    {
        if (!$this->validSessionId($sessionId)) {
            return null;
        }
        return RouletteSession::with('players')->where('public_id', $sessionId)->first();
    }

    private function indexOfRole(?string $id): int
    {
        foreach (self::ROLES as $i => $r) {
            if ($r['id'] === $id) {
                return $i;
            }
        }
        return 0;
    }

    private function roleById(?string $id): ?array
    {
        foreach (self::ROLES as $r) {
            if ($r['id'] === $id) {
                return $r;
            }
        }
        return null;
    }

    private function validSessionId(string $sessionId): bool
    {
        return preg_match('/^[a-f0-9]{16}$/', $sessionId) === 1;
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json(['status' => 'error', 'message' => $message], $status);
    }

    private function text($value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }
}
