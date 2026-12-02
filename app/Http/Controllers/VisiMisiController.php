<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VisiMisiController extends Controller
{
    public function index()
    {
        $data = VisiMisi::first();
        return view('admin.visimisi', compact('data'));
    }

    public function store(Request $request)
    {
        $payload = [
            'visi' => $request->visi,
            'misi' => $request->misi,
            'deskripsi' => $request->deskripsi,
        ];

        $visimisi = VisiMisi::first();
        if ($visimisi) {
            $visimisi->update($payload);
        } else {
            VisiMisi::create($payload);
        }

        Cache::forget('site_visimisi');

        return back()->with('success', 'Berhasil disimpan');
    }

    public function edit()
    {
        $data = VisiMisi::first();
        return view('admin.visimisi_edit', compact('data'));
    }

    public function update(Request $request)
    {
        $payload = [
            'visi' => $request->visi,
            'misi' => $request->misi,
            'deskripsi' => $request->deskripsi,
        ];

        $visimisi = VisiMisi::first();
        if ($visimisi) {
            $visimisi->update($payload);
        } else {
            VisiMisi::create($payload);
        }

        Cache::forget('site_visimisi');

        return redirect('/admin/visimisi/edit')->with('success', 'Berhasil diupdate');
    }

    public function destroy()
    {
        VisiMisi::query()->delete();
        Cache::forget('site_visimisi');

        return redirect()->route('admin.visimisi')->with('success', 'Data Visi, Misi & Deskripsi Kampus berhasil dihapus / dikosongkan.');
    }
}