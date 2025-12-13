<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasok;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class PemasokController extends Controller
{

    public function index()
    {
        return view('pemasok.index');
    }

    public function getPemasok(Request $request)
    {
        if($request->ajax()) {
            $pemasok = Pemasok::all();
            return DataTables::of($pemasok)
                ->addIndexColumn()
                ->editColumn('action', function($pemasok) {
                    return view('partials._action', [
                        'model' => $pemasok,
                        'url_edit' => route('pemasok.edit', $pemasok->id),
                        'url_destroy' => route('pemasok.destroy', $pemasok->id)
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
        return view('pemasok.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pemasok'   => 'required',
            'nama_kontak'          => 'required',
            'nomor_hp'          => 'required',
            'alamat'        => 'required',
        ]);

        Pemasok::create($request->all());

        Alert::success('Pemasok berhasil ditambahkan', 'success');
        return redirect()->route('pemasok.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pemasok = Pemasok::where('id', $id)->first();
        return view('pemasok.show', compact('pemasok'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pemasok = Pemasok::where('id', $id)->first();
        return view('pemasok.edit', compact('pemasok'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pemasok = Pemasok::where('id', $id)->first();
        $pemasok->update($request->all());

        Alert::success('Pemasok berhasil diubah', 'success');
        return redirect()->route('pemasok.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pemasok = Pemasok::where('id', $id)->first();
        $pemasok->delete();

        Alert::success('Pemasok berhasil dihapus', 'success');
        return redirect()->route('pemasok.index');
    }
}
