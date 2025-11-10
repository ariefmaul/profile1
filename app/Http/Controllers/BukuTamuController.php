<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    public function index()
    {
        $data = BukuTamu::latest()->paginate(10);
        return view('tamu', [
            'data' => $data,
        ]);
    }
    public function store(Request $request)
    {
        BukuTamu::create($request->all());
        return redirect()->route('kunjungan')->with('success', 'Data Berhasil Disimpan');
    }
    public function destroy()
    {
        dd(BukuTamu::destroy());
        // return redirect()->route('kunjungan')->with('success', 'Data Berhasil Hapus');
    }
}
