<?php

namespace App\Http\Controllers;

use App\Models\JenisSepeda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JenisSepedaController extends Controller
{
    public function index()
    {
        $jenisSepedas = JenisSepeda::withCount('sepedas')->get();
        return view('admin.jenis-sepeda.index', compact('jenisSepedas'));
    }

    public function create()
    {
        return view('admin.jenis-sepeda.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_jenis' => 'required|string|max:50|unique:jenis_sepeda',
            'tarif_per_jam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        JenisSepeda::create($request->all());

        return redirect()->route('jenis-sepeda.index')
            ->with('success', 'Jenis sepeda berhasil ditambahkan');
    }

    public function show(JenisSepeda $jenisSepeda)
    {
        $jenisSepeda->load('sepedas');
        return view('admin.jenis-sepeda.show', compact('jenisSepeda'));
    }

    public function edit(JenisSepeda $jenisSepeda)
    {
        return view('admin.jenis-sepeda.edit', compact('jenisSepeda'));
    }

    public function update(Request $request, JenisSepeda $jenisSepeda)
    {
        $validator = Validator::make($request->all(), [
            'nama_jenis' => 'required|string|max:50|unique:jenis_sepeda,nama_jenis,' . $jenisSepeda->id,
            'tarif_per_jam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $jenisSepeda->update($request->all());

        return redirect()->route('jenis-sepeda.index')
            ->with('success', 'Jenis sepeda berhasil diperbarui');
    }

    public function destroy(JenisSepeda $jenisSepeda)
    {
        // Check if jenis sepeda has sepedas
        if ($jenisSepeda->sepedas()->count() > 0) {
            return redirect()->route('jenis-sepeda.index')
                ->with('error', 'Jenis sepeda tidak dapat dihapus karena masih memiliki sepeda');
        }

        $jenisSepeda->delete();

        return redirect()->route('jenis-sepeda.index')
            ->with('success', 'Jenis sepeda berhasil dihapus');
    }
}
