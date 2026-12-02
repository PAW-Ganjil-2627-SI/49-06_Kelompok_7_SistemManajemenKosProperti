<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PenghuniApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Daftar data penghuni',
            'data' => Penghuni::all()
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'identitas' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'telp' => 'required|string|max:50',
        ]);

        $penghuni = Penghuni::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data penghuni berhasil ditambahkan',
            'data' => $penghuni
        ], 201);
    }

    public function show($id)
    {
        $penghuni = Penghuni::find($id);

        if (!$penghuni) {
            return response()->json([
                'status' => false,
                'message' => 'Data penghuni tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail data penghuni',
            'data' => $penghuni
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $penghuni = Penghuni::find($id);

        if (!$penghuni) {
            return response()->json([
                'status' => false,
                'message' => 'Data penghuni tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'identitas' => 'sometimes|required|string|max:255',
            'pekerjaan' => 'sometimes|required|string|max:255',
            'telp' => 'sometimes|required|string|max:50',
        ]);

        $penghuni->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data penghuni berhasil diperbarui',
            'data' => $penghuni
        ], 200);
    }

    public function destroy($id)
    {
        $penghuni = Penghuni::find($id);

        if (!$penghuni) {
            return response()->json([
                'status' => false,
                'message' => 'Data penghuni tidak ditemukan'
            ], 404);
        }

        $penghuni->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data penghuni berhasil dihapus'
        ], 200);
    }
}