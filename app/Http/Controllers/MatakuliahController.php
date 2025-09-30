<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
   public function index()
    {
        return "Menampilkan data matakuliah";
    }

    public function create()
    {
        return "Form tambah matakuliah";
    }

    public function store(Request $request)
    {
        return "Menyimpan data matakuliah";
    }

    public function show($kode = null)
    {
        if ($kode) {
            return "Anda mengakses matakuliah " . $kode;
        } else {
            return "Masukkan kode matakuliah!";
        }
    }

    public function edit($kode)
    {
        return "Form edit matakuliah " . $kode;
    }

    public function update(Request $request, $kode)
    {
        return "Mengupdate data matakuliah " . $kode;
    }

    public function destroy($kode)
    {
        return "Menghapus data matakuliah " . $kode;
    }
}
