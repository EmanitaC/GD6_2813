<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KonserResource;
use App\Models\Konser;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'promotor_id' => ['required', 'exists:App\Models\Promotor,id'],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $konser = Konser::create($data);

        return (new KonserResource($konser))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Konser $konser)
    {
        $data = $request->validate($this->aturan());
        $konser->update($data);

        return new KonserResource($konser);
    }

    public function destroy(Konser $konser)
    {
        if (Pesanan::where('konser_id', $konser->id)->exists()) {
            return response()->json([
                'message' => 'Konser tidak dapat dihapus karena sudah memiliki pesanan.',
            ], 409);
        }

        $konser->delete();

        return response()->noContent();
    }

    public function bayar(Pesanan $pesanan)
    {
        return DB::transaction(function () use ($pesanan) {
            $locked = Pesanan::where('id', $pesanan->id)->lockForUpdate()->first();

            if ($locked->status !== 'menunggu_bayar') {
                return response()->json([
                    'message' => 'Hanya pesanan berstatus menunggu_bayar yang dapat dibayar.',
                ], 409);
            }

            $locked->update(['status' => 'lunas']);

            return new PesananResource($locked);
        });
    }

    public function batal(Pesanan $pesanan)
    {
        return DB::transaction(function () use ($pesanan) {
            $locked = Pesanan::where('id', $pesanan->id)->lockForUpdate()->first();

            if ($locked->status !== 'menunggu_bayar') {
                return response()->json([
                    'message' => 'Hanya pesanan berstatus menunggu_bayar yang dapat dibatalkan.',
                ], 409);
            }

            $locked->update(['status' => 'batal']);
            $locked->konser()->increment('sisa', $locked->jumlah);

            return new PesananResource($locked);
        });
    }
}