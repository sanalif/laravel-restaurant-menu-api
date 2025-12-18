<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    //GET Semua Menu
    public function index()
    {
        $menus = Menu::with('restoran')->get();

        return response()->json([
            'success' => true,
            'data' => $menus
        ]);
    }

    //POST tambah menu
    public function store(Request $request)
    {
        $request->validate([
            'restoran_id' => 'required|exists:restorans,id',
            'nama' => 'required|string|min:3',
            'harga' => 'required|integer|min:1000',
            'jumlah' => 'required|integer|min:1',
        ]);

        $menu = Menu::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan',
            'data' => $menu->load('restoran')
        ], 201);
    }

    //GET Menu by ID
    public function show($id)
    {
        $menu = Menu::with('restoran')->find($id);

        if (!$menu) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $menu
        ]);
    }

    //UPDATE menu
    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama'   => 'sometimes|string|min:3|max:255',
            'harga'  => 'sometimes|integer|min:1000',
            'jumlah' => 'sometimes|integer|min:1'
        ]);

        $menu->update($request->only(['nama', 'harga', 'jumlah']));

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diupdate',
            'data' => $menu->load('restoran')
        ]);
    }

    //DELETE menu
    public function destroy($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus'
        ]);
    }

}
