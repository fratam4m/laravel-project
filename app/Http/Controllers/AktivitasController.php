<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index()
    {
        $aktivitas = Aktivitas::latest()->get();
        return view('aktivitas.index', compact('aktivitas'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_aktivitas' => 'required',
            'deskripsi' => 'required',
            'waktu' => 'required|date',
        ]);

        Aktivitas::create($request->all());

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    public function show(Aktivitas $aktivita)
    {
        return view('aktivitas.show', compact('aktivita'));
    }

    public function edit(Aktivitas $aktivita)
    {
        return view('aktivitas.edit', compact('aktivita'));
    }

    public function update(Request $request, Aktivitas $aktivita)
    {
        $request->validate([
            'nama_aktivitas' => 'required',
            'deskripsi' => 'required',
            'waktu' => 'required|date',
        ]);

        $aktivita->update($request->all());

        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function destroy(Aktivitas $aktivita)
    {
        $aktivita->delete();
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus.');
    }   
}
