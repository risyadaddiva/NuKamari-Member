<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Member;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    public function store(Request $request)
    {
        // cek data

        // Hitung jumlah sesi member
        $jumlahSesi = Session::where('user_id', $request->id)->count();
        $member = Member::find($request->id);

        // Jika sesi sudah 10, reset sesi
        if ($jumlahSesi >= 10) {
            Session::where('user_id', $request->id)->delete();
            return redirect()->route('dashboard')->with([
                'sukses' => 'Sesi telah direset setelah mencapai 10 kali scan!',
                'last_member' => [
                    'name' => $member?->name,
                    'email' => $member?->email,
                    'no_hp' => $member?->no_hp,
                    'sesi' => 0
                ]
            ]);
        }

        // Simpan sesi baru tanpa batas per hari
        Session::create([
            'user_id' => $request->id,
            'date' => date('Y-m-d'),
        ]);
        $totalSesi = Session::where('user_id', $request->id)->count();
        return redirect()->route('dashboard')->with([
            'sukses' => 'Data berhasil disimpan',
            'last_member' => [
                'name' => $member?->name,
                'email' => $member?->email,
                'no_hp' => $member?->no_hp,
                'sesi' => $totalSesi
            ]
        ]);
    }
}
