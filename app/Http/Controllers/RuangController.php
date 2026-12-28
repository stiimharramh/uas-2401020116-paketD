<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'gedung_id' => ['nullable', 'integer', 'exists:gedungs,id'],
        ]);

        $ruangs = Ruang::with('gedung')
            ->when($request->cari, function ($query, $cari) {
                $query->where('nama', 'like', '%' . $cari . '%');
            })
            ->when($request->gedung_id, function ($query, $gedungId) {
                $query->where('gedung_id', $gedungId);
            })
            ->orderBy('kode')
            ->get();

        $gedungs = Gedung::orderBy('nama')->get();

        return view('ruang.index', compact('ruangs', 'gedungs'));
    }

    public function create()
    {
        $ruang = new Ruang();
        $gedungs = Gedung::orderBy('nama')->get();

        return view('ruang.form', compact('ruang', 'gedungs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:10', 'unique:ruangs,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'gedung_id' => ['required', 'exists:gedungs,id'],
        ]);

        Ruang::create($validated);

        return redirect('/ruang')->with('success', 'Ruang berhasil ditambahkan.');
    }

    public function edit(Ruang $ruang)
    {
        $gedungs = Gedung::orderBy('nama')->get();

        return view('ruang.form', compact('ruang', 'gedungs'));
    }

    public function update(Request $request, Ruang $ruang)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('ruangs', 'kode')->ignore($ruang->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'gedung_id' => ['required', 'exists:gedungs,id'],
        ]);

        $ruang->update($validated);

        return redirect('/ruang')->with('success', 'Ruang berhasil diperbarui.');
    }

    public function destroy(Ruang $ruang)
    {
        $ruang->delete();

        return redirect('/ruang')->with('success', 'Ruang berhasil dihapus.');
    }
}