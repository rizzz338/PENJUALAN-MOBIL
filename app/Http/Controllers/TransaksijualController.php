<?php

namespace App\Http\Controllers;

use App\Models\Transaksijual;
use App\Models\Users1;
use App\Models\Pelanggan;
use App\Models\Mobil;
use Illuminate\Http\Request;

class TransaksijualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksijual::with(['user', 'pelanggan', 'mobil'])->get();
        return view('transaksijual.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = Users1::all();
        $pelanggans = Pelanggan::all();
        $mobils = Mobil::all();
        return view('transaksijual.create', compact('users', 'pelanggans', 'mobils'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $mobil = Mobil::findOrFail($request->mobil_id);

        if ($mobil->stok < $request->jumlah_beli) {
            return back()->with('error', 'Stok mobil tidak mencukupi!');
        }

        $total_harga = $mobil->harga * $request->jumlah_beli;

        $request->validate([]);
        Transaksijual::create([
            'user_id' => $request->user_id,
            'pelanggan_id' => $request->pelanggan_id,
            'mobil_id' => $request->mobil_id,
            'tanggal_jual' => $request->tanggal_jual,
            'jumlah_beli' => $request->jumlah_beli,
            'total_harga' => $total_harga,
        ]);

        $mobil->decrement('stok', $request->jumlah_beli);

        return redirect()->route('transaksijual.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $transaksi = Transaksijual::findOrFail($id);
        $users = Users1::all();
        $pelanggans = Pelanggan::all();
        $mobils = Mobil::all();
        return view('transaksijual.edit', compact('transaksi', 'users', 'pelanggans', 'mobils'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required',
            'pelanggan_id' => 'required',
            'mobil_id' => 'required',
            'tanggal_jual' => 'required|date',
            'jumlah_beli' => 'required|numeric|min:1',
        ]);

        $transaksi = Transaksijual::findOrFail($id);

        $mobilOld = Mobil::findOrFail($transaksi->mobil_id);
        $mobilOld->increment('stok', $transaksi->jumlah_beli);

        $mobilNew = Mobil::findOrFail($request->mobil_id);

        $total_harga = $mobilNew->harga * $request->jumlah_beli;

        $transaksi->update([
            'user_id' => $request->user_id,
            'pelanggan_id' => $request->pelanggan_id,
            'mobil_id' => $request->mobil_id,
            'tanggal_jual' => $request->tanggal_jual,
            'jumlah_beli' => $request->jumlah_beli,
            'total_harga' => $total_harga,
        ]);

        $mobilNew->decrement('stok', $request->jumlah_beli);

        return redirect()->route('transaksijual.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $transaksi = Transaksijual::findOrFail($id);

        $mobil = Mobil::findOrFail($transaksi->mobil_id);
        $mobil->increment('stok', $transaksi->jumlah_beli);

        $transaksi->delete();
        return redirect()->route('transaksijual.index');
    }
}
