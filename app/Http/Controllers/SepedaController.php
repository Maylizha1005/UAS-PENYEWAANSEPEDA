<?php

namespace App\Http\Controllers;

use App\Models\Sepeda;
use App\Models\JenisSepeda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SepedaController extends Controller
{
    public function index()
    {
        $sepedas = Sepeda::with('jenisSepeda')->get();
        return view('admin.sepeda.index', compact('sepedas'));
    }

    public function create()
    {
        $jenisSepedas = JenisSepeda::all();
        return view('admin.sepeda.create', compact('jenisSepedas'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_sepeda' => 'required|string|max:20|unique:sepeda',
            'jenis_id' => 'required|exists:jenis_sepeda,id',
            'merk' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:30',
            'status' => 'required|in:tersedia,disewa,perbaikan',
            'stok' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Sepeda::create($request->all());

        return redirect()->route('sepeda.index')
            ->with('success', 'Sepeda berhasil ditambahkan');
    }

    public function show(Sepeda $sepeda)
    {
        $sepeda->load('jenisSepeda');
        return view('admin.sepeda.show', compact('sepeda'));
    }

    public function edit(Sepeda $sepeda)
    {
        $jenisSepedas = JenisSepeda::all();
        return view('admin.sepeda.edit', compact('sepeda', 'jenisSepedas'));
    }

    public function update(Request $request, Sepeda $sepeda)
    {
        $validator = Validator::make($request->all(), [
            'kode_sepeda' => 'required|string|max:20|unique:sepeda,kode_sepeda,' . $sepeda->id,
            'jenis_id' => 'required|exists:jenis_sepeda,id',
            'merk' => 'nullable|string|max:50',
            'warna' => 'nullable|string|max:30',
            'status' => 'required|in:tersedia,disewa,perbaikan',
            'stok' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $sepeda->update($request->all());

        return redirect()->route('sepeda.index')
            ->with('success', 'Sepeda berhasil diperbarui');
    }

    public function destroy(Sepeda $sepeda)
    {
        // Check if sepeda has active rentals
        if ($sepeda->penyewaans()->where('status', 'aktif')->count() > 0) {
            return redirect()->route('sepeda.index')
                ->with('error', 'Sepeda tidak dapat dihapus karena sedang disewa');
        }

        $sepeda->delete();

        return redirect()->route('sepeda.index')
            ->with('success', 'Sepeda berhasil dihapus');
    }
}
