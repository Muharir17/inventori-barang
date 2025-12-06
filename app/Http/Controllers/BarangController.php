<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;


class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('barang.index');
    }

    public function getBarang(Request $request)
    {
        if($request->ajax()) {
            $barang = Barang::all();
            return DataTables::of($barang)
                ->addIndexColumn()
                ->editColumn('action', function($barang) {
                    return view('partials._action', [
                        'model' => $barang,
                        'url_edit' => route('barang.edit', $barang->id),
                        'url_destroy' => route('barang.destroy', $barang->id)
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
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ini untuk validasi
        $request->validate([
            'nama_barang'   => 'required',
            'merk'          => 'required',
            'tipe'          => 'required',
            'satuan'        => 'required',
        ]);

        Barang::create($request->all());

        Alert::success('Barang berhasil ditambahkan', 'success');
        return redirect()->route('barang.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        Alert::success('Barang berhasil diubah', 'success');
        return redirect()->route('barang.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        Alert::success('Barang berhasil dihapus', 'success');
        return redirect()->route('barang.index');
    }
}
