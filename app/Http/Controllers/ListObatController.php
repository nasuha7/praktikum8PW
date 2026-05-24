<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ListObatController extends Controller
{
    public function show()
    {
        $data = Obat::get();

        $obats = [];

        foreach ($data as $obat) {
            $obats[] = [
                'id' => $obat->id_obat,
                'nama_obat' => $obat->nama_obat,
                'harga' => $obat->harga_obat,
                'deskripsi' => $obat->deskripsi_obat,
            ];
        }

        return view('list_obat', compact('obats'));
    }
}