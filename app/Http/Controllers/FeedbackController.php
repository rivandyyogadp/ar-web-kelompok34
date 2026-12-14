<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API Feedback - Civie Class (layar "Thanks for Your Support").
 *
 *  POST /feedback   simpan masukan {name, rating 1-5, comment, requestId?}
 *  GET  /feedback   daftar masukan terbaru + rata-rata rating
 */
class FeedbackController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $name = $this->text($request->input('name'));
        $comment = $this->text($request->input('comment'));
        $requestId = $this->text($request->input('requestId'));
        $rating = $request->input('rating');

        if ($name === '' || mb_strlen($name) > 30) {
            return $this->error('name wajib diisi (maksimal 30 karakter)', 400);
        }

        $isNumber = is_int($rating) || (is_string($rating) && ctype_digit($rating));
        if (!$isNumber || (int) $rating < 1 || (int) $rating > 5) {
            return $this->error('rating harus angka 1 sampai 5', 400);
        }

        if (mb_strlen($comment) > 500) {
            return $this->error('comment maksimal 500 karakter', 400);
        }
        if (strlen($requestId) > 100) {
            return $this->error('requestId maksimal 100 karakter', 400);
        }

        // Idempoten: requestId yang sama tidak membuat data ganda.
        if ($requestId !== '') {
            $existing = Feedback::where('request_id', $requestId)->first();
            if ($existing !== null) {
                return response()->json($this->payload($existing, true));
            }
        }

        $feedback = Feedback::create([
            'request_id' => $requestId === '' ? null : $requestId,
            'name' => $name,
            'rating' => (int) $rating,
            'comment' => $comment === '' ? null : $comment,
        ]);

        return response()->json($this->payload($feedback, false), 201);
    }

    public function index(): JsonResponse
    {
        $items = [];
        foreach (Feedback::orderByDesc('id')->limit(50)->get() as $f) {
            $items[] = $this->item($f);
        }

        return response()->json([
            'status' => 'ok',
            'count' => (int) Feedback::count(),
            'average' => round((float) (Feedback::avg('rating') ?? 0), 2),
            'items' => $items,
        ]);
    }

    // ------------------------------------------------------------------ pembantu

    private function item($f): array
    {
        return [
            'id' => (int) $f->id,
            'name' => $f->name,
            'rating' => (int) $f->rating,
            'comment' => $f->comment,
            'createdAt' => $f->created_at->toIso8601String(),
        ];
    }

    private function payload($f, bool $replayed): array
    {
        return ['status' => 'ok'] + $this->item($f) + ['replayed' => $replayed];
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
