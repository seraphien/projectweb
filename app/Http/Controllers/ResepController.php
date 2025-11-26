<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::where('user_id', Auth::id())->get();
        return view('resep.index', compact('resep'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'waktu_masak' => 'required|integer',
            'tingkat_kesulitan' => 'required|in:mudah,sedang,sulit',
            'porsi' => 'required|integer',
            'isi_resep' => 'required|string',
        ]);

        Resep::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'waktu_masak' => $request->waktu_masak,
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'porsi' => $request->porsi,
            'isi_resep' => $request->isi_resep,
        ]);

        $user = Auth::user();
        $user->resep_count++;

        if ($user->resep_count >= 20) {
            $user->role = 'veteran';
        }

        $user->save();

        return redirect()->back()->with('success', 'Resep berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $resep = Resep::findOrFail($id);

        if ($resep->user_id !== Auth::id()) {
            abort(403);
        }

        $resep->delete();

        $user = Auth::user();
        $user->resep_count--;

        if ($user->resep_count < 20) {
            $user->role = 'pemula';
        }

        $user->save();

        return redirect()->back()->with('success', 'Resep berhasil dihapus!');
    }
}
