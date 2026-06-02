<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatans = Peralatan::latest()->get();
        return view('peralatan.index', compact('peralatans'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peralatan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:1',
            'kondisi' => 'required|string|max:100',
        ]);

        Peralatan::create($validated);

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil ditambahkan.');
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $validated = $request->validate([
            'nama_peralatan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:1',
            'kondisi' => 'required|string|max:100',
        ]);

        $peralatan->update($validated);

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil diupdate.');
    }

    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();

        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil dihapus.');
    }
}