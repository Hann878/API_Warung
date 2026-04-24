<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(){
        return response()->json(Menu::all());
    }

    public function store(Request $request){
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|integer'
        ]);

        $menu = Menu::create([
            'nama' => $request->nama,
            'harga' => $request->harga
        ]);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan',
            'data' => $menu
        ]);
    }

    public function destroy($id){
        $menu = Menu::find($id);
        if (!$menu) {
            return response()->json([
                'message' => 'Menu tidak ditemukan'
            ], 404);
        }

        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus'
        ]);
    }
}
