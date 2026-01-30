<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class HewanController extends Controller
{
    public function index(Request $request)
    {
        $query = Hewan::latest();
        if ($request->filled('kategori')) {
            $query->where('jenis', $request->kategori);
        }
        $hewans = $query->paginate(6)->withQueryString();
        return view('hewan.index', compact('hewans'));
    }

    public function create()
    {
        return view('hewan.create');
    }

    public function store(Request $request)
    {
        // Validasi input tambahan
        $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'kelamin' => 'required', // BARU
            'umur' => 'required|numeric',
            'vaksin' => 'required',  // BARU
            'steril' => 'required',  // BARU
            'deskripsi' => 'required',
            'no_hp' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gambar = $request->file('foto');
        $nama_gambar = time() . '_' . $gambar->getClientOriginalName();
        $gambar->storeAs('foto-hewan', $nama_gambar, 'public');

        Hewan::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'kelamin' => $request->kelamin, // BARU
            'umur' => $request->umur,
            'vaksin' => $request->vaksin,   // BARU
            'steril' => $request->steril,   // BARU
            'deskripsi' => $request->deskripsi,
            'no_hp' => $request->no_hp,
            'foto' => $nama_gambar
        ]);

        return redirect()->route('hewan.index')->with('success', 'Hewan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $hewan = Hewan::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $hewan->user_id !== Auth::id()) {
            abort(403, 'ANDA TIDAK MEMILIKI IZIN.');
        }
        return view('hewan.edit', compact('hewan'));
    }

    public function update(Request $request, $id)
    {
        $hewan = Hewan::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $hewan->user_id !== Auth::id()) {
            abort(403, 'ANDA TIDAK BERHAK.');
        }

        $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'kelamin' => 'required', // BARU
            'umur' => 'required|numeric',
            'vaksin' => 'required',  // BARU
            'steril' => 'required',  // BARU
            'deskripsi' => 'required',
            'no_hp' => 'required|numeric',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($hewan->foto) Storage::disk('public')->delete('foto-hewan/' . $hewan->foto);
            $gambar = $request->file('foto');
            $nama_gambar = time() . '_' . $gambar->getClientOriginalName();
            $gambar->storeAs('foto-hewan', $nama_gambar, 'public');
            $hewan->update(['foto' => $nama_gambar]);
        }

        $hewan->update([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'kelamin' => $request->kelamin, // BARU
            'umur' => $request->umur,
            'vaksin' => $request->vaksin,   // BARU
            'steril' => $request->steril,   // BARU
            'deskripsi' => $request->deskripsi,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('hewan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $hewan = Hewan::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $hewan->user_id !== Auth::id()) {
            abort(403, 'ANDA TIDAK MEMILIKI IZIN.');
        }
        if ($hewan->foto) Storage::disk('public')->delete('foto-hewan/' . $hewan->foto);
        $hewan->delete();
        return redirect()->route('hewan.index')->with('success', 'Data berhasil dihapus');
    }
}