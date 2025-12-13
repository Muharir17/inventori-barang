<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Pemasok;
use App\Models\Karyawan;
use PDF;

class BarangMasukController extends Controller
{
    public function index()
    {
        return view('barang-masuk.index');
    }

    public function getBarangMasuk(Request $request)
    {
        if($request->ajax()) {
            $barangMasuk = BarangMasuk::with(['pemasok', 'karyawan.user']);
            return DataTables::of($barangMasuk)
                ->addIndexColumn()
                ->editColumn('action', function($barangMasuk) {
                    return view('partials._action', [
                        'model' => $barangMasuk,
                        'url_edit' => route('barang-masuk.edit', $barangMasuk->id),
                        'url_destroy' => route('barang-masuk.destroy', $barangMasuk->id)
                    ]);
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pemasok = Pemasok::select('nama_pemasok', 'id')->get();
        $karyawan = Karyawan::get();
        return view('barang-masuk.create', compact('pemasok', 'karyawan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl_masuk' => 'required',
            'sumber_dana' => 'required',
            'pemasok_id' => 'required',
            'karyawan_id' => 'required',
        ]);

        BarangMasuk::create([
            'tgl_masuk' => $request->tgl_masuk,
            'sumber_dana' => $request->sumber_dana,
            'pemasok_id' => $request->pemasok_id,
            'karyawan_id' => $request->karyawan_id,
        ]);

        Alert::success('Barang masuk berhasil ditambahkan', 'success');
        return redirect()->route('barang-masuk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barangMasuk = BarangMasuk::where('id', $id)->first();
        return view('barang-masuk.show', compact('barangMasuk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barangMasuk = BarangMasuk::where('id', $id)->first();
        return view('barang-masuk.edit', compact('barangMasuk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barangMasuk = BarangMasuk::where('id', $id)->first();

        $request->validate([
            'tgl_masuk' => 'required',
            'sumber_dana' => 'required',
            'pemasok_id' => 'required',
            'karyawan_id' => 'required',
        ]);

        $barangMasuk->update([
            'tgl_masuk' => $request->tgl_masuk,
            'sumber_dana' => $request->sumber_dana,
            'pemasok_id' => $request->pemasok_id,
            'karyawan_id' => $request->karyawan_id,
        ]);

        Alert::success('Barang masuk berhasil diubah', 'success');
        return redirect()->route('barang-masuk.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barangMasuk = BarangMasuk::where('id', $id)->first();
        $barangMasuk->delete();

        Alert::success('Barang Masuk berhasil dihapus', 'success');
        return redirect()->route('barang-masuk.index');
    }

    public function printPdf()
    {
        $barangMasuk = BarangMasuk::with(['pemasok', 'karyawan.user'])->get();
        $pdf = PDF::loadview('barang-masuk.print-pdf', compact('barangMasuk'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('barang-masuk.pdf');
    }

    public function printExcel()
    {
        $barangMasuk = BarangMasuk::with(['pemasok', 'karyawan.user'])->get();
        return view('barang-masuk.print-excel', compact('barangMasuk'));
    }

    public function printDoc()
    {
        $barangMasuk = BarangMasuk::with(['pemasok', 'karyawan.user'])->get();
        return view('barang-masuk.print-doc', compact('barangMasuk'));
    }
}
