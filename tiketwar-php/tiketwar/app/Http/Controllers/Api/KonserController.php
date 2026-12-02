<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KonserResource;
use App\Models\Konser;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KonserController extends Controller
{
    public function index(Request $request)
    {
        $kota = $request->query('kota');

        $konser = Konser::query()
            ->when($kota, fn ($q, $kota) => $q->where('kota', $kota))
            ->latest()
            ->get();

        return KonserResource::collection($konser);
    }

    public function show(Konser $konser): KonserResource
    {
        return new KonserResource($konser->load('promotor'));
    }
}