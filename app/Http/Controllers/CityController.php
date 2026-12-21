<?php

namespace App\Http\Controllers;

use App\Models\CityResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CityController
{
    public function index()
    {
        return response()->json([
            'status' => 'ok',
            'count'  => CityResult::count(),
            'items'  => CityResult::latest('id')->take(20)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'requestId' => 'required|string|max:64',
            'forumName' => 'nullable|string|max:60',
            'card1'     => ['required', 'string', 'max:80', 'regex:/^R1_[A-Za-z0-9]+(_.*)?$/'],
            'card2'     => ['required', 'string', 'max:80', 'regex:/^R2_[A-Za-z0-9]+(_.*)?$/'],
            'card3'     => ['required', 'string', 'max:80', 'regex:/^R3_[A-Za-z0-9]+(_.*)?$/'],
        ]);

        if ($v->fails()) {
            return response()->json(['status' => 'error', 'message' => $v->errors()->first()], 422);
        }

        $d = $v->validated();

        // Sama dengan CityManager di Unity: ambil dua bagian pertama tiap ID kartu.
        $short = fn ($id) => strtoupper(implode('_', array_slice(explode('_', $id), 0, 2)));
        $code  = 'CITY_' . $short($d['card1']) . '_' . $short($d['card2']) . '_' . $short($d['card3']);

        // requestId yang sama tidak disimpan dua kali (aman saat retry).
        $row = CityResult::firstOrCreate(
            ['request_id' => $d['requestId']],
            [
                'forum_name' => $d['forumName'] ?? null,
                'card1'      => $d['card1'],
                'card2'      => $d['card2'],
                'card3'      => $d['card3'],
                'city_code'  => $code,
            ]
        );

        return response()->json([
            'status'   => 'ok',
            'id'       => $row->id,
            'cityCode' => $row->city_code,
            'replayed' => ! $row->wasRecentlyCreated,
        ]);
    }
}
