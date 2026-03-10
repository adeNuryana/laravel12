<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product as pro;

class ProductController extends Controller
{
    // menampilkan data
    public function tampilproduct(Request $request){
        return view('tampilproduct');
    }

    // menampilkan form tambah product
    public function create(Request $request){
        return view('tambahproduct');
    }
    // memproses form tambah data product
    public function buat(Request $request)
        {
        pro::create([
        'nama_product'=>$request->nama_product,
        'harga'=>$request->harga,
        'deskripsi'=>$request->deskripsi,
        ]);
        return redirect('tambahproduct');
    }
}
