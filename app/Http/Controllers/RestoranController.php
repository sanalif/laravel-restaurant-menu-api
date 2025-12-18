<?php

namespace App\Http\Controllers;

use App\Models\Restoran;
use Illuminate\Http\Request;

class RestoranController extends Controller
{
    // GET /api/restorans
    public function index()
    {
        $restorans = Restoran::all();

        return response()->json([
            'success' => true,
            'data' => $restorans
        ]);
    }

    // GET /api/restorans/{id} (dengan menu)
    public function show($id)
    {
        $restoran = Restoran::with('menus')->find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $restoran
        ]);
    }

    // POST /api/restorans
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|min:3',
            'email' => 'required|email',
            'alamat' => 'required|string',
            'no_telp' => 'required|string'
        ]);

        $restoran = Restoran::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil ditambahkan',
            'data' => $restoran
        ], 201);
    }

    // PUT /api/restorans/{id}
    public function update(Request $request, $id)
    {
        $restoran = Restoran::find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        $restoran->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil diupdate',
            'data' => $restoran
        ]);
    }

    // DELETE /api/restorans/{id}
    public function destroy($id)
    {
        $restoran = Restoran::find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        $restoran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil dihapus'
        ]);
    }
}
