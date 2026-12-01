<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        return view('admin.beranda');
    }

    public function barang()
    {
        $barang = Barang::paginate(2);

        return view('admin.barang.index', compact('barang'));
    }

    public function tambah_barang()
    {
        return view('admin.barang.tambah');
    }

    public function edit_barang($id)
    {
        $barang = Barang::find($id);

        return view('admin.barang.edit', compact('barang'));
    }

    public function delete_barang($id)
    {
        Barang::find($id)->delete();
        notify()->success('Berhasil Di Hapus');

        return back();
    }

    public function simpan_barang(Request $req)
    {
        $req->validate([
            'kode' => 'required',
            'nama' => 'required',
            'stok' => 'required',
        ]);

        Barang::create($req->all());
        notify()->success('Berhasil Disimpan');

        return redirect('/admin/barang');
    }

    public function update_barang(Request $req, $id)
    {
        $req->validate([
            'kode' => 'required',
            'nama' => 'required',
            'stok' => 'required',
        ]);

        Barang::find($id)->update($req->all());
        notify()->info('Berhasil Diupdate');

        return redirect('/admin/barang');
    }
}
