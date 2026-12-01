<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function cetak_barang()
    {
        $barang = Barang::all();

        $pdf = Pdf::loadView('admin.laporan.pdf_barang', compact('barang'));

        return $pdf->stream('laporan-barang.pdf');
    }
}
