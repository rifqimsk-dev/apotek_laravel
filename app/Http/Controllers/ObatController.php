<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Exports\ObatExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Data Obat';
        $obat = Obat::orderBy('id_obat', 'desc')->get();
        return view('obat.index', compact('obat','title'));
    }

    // load data by  Yajra
    public function data()
    {
        return DataTables::of(Obat::orderBy('id_obat','desc'))
            // ->addIndexColumn() // menambah nomor urut otomatis
            ->editColumn('harga', function($row) {
                return number_format($row->harga,0,",",".");
            })
            ->editColumn('harga_ppn', function($row) {
                return number_format($row->harga_ppn,0,",",".");
            })
            ->editColumn('harga_medis', function($row) {
                return number_format($row->harga_medis,0,",",".");
            })
            ->editColumn('harga_eceran', function($row) {
                return number_format($row->harga_eceran,0,",",".");
            })
            ->editColumn('stok', function($row) {
                if ($row->stok <= 1) {
                    return $row->stok.' <i class="fas fa-exclamation-triangle text-danger"></i> ';
                } elseif ($row->stok <= 5) {
                    return $row->stok.' <i class="fas fa-exclamation-triangle text-warning"></i> ';
                } else {
                    return $row->stok;
                }
            })
            ->rawColumns(['stok'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Obat Baru';
        return view('obat.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_batch' => 'required',
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'merk' => 'required',
            'jenis' => 'required',
            'expired' => 'required|date'
        ]);

        Obat::create($request->all());

        return redirect()->route('obat.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $title = 'Detail Obat';
        $obat = Obat::findOrFail($id);
        return view('obat.show', compact('title','obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Obat $obat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);
        $request->validate([
            'no_batch' => 'required|unique:obat,no_batch,'.$id.',id_obat',
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'merk' => 'required',
            'jenis' => 'required',
            'expired' => 'required|date',
        ]);

        $obat->update($request->all());
        return redirect()->route('obat.index')->with('success', 'Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Data berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new ObatExport, 'Data Obat.xlsx');
    }

    public function ajaxSearch(Request $req)
    {
        $keyword = $req->q;

        $data = Obat::where('nama', 'LIKE', "%$keyword%")
                    ->limit(20)          // hanya ambil 20 data per request
                    ->get();

        $results = [];

        foreach ($data as $item) {
            $results[] = [
                'id'   => $item->id_obat,
                'text' => $item->nama
            ];
        }

        return response()->json($results);
    }
}
