<?php

namespace App\Http\Controllers;

use App\Models\Users1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Users1Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = Users1::all();
        return view('users1.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users1.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users1s',
            'password' => 'required',
            'nama_petugas' => 'required'
        ]);

        Users1::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nama_petugas' => $request->nama_petugas
        ]);
        return redirect()->route('users1.index');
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
        $user = Users1::findOrFail($id);
        return view('users1.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = Users1::findOrFail($id);

        $data = ['username' => $request->username, 'nama_petugas' => $request->nama_petugas];
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('users1.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Users1::findOrFail($id)->delete();
        return redirect()->route('users1.index');
    }
}
