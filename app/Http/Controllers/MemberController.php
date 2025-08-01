<?php
namespace App\Http\Controllers;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;use Illuminate\Support\Facades\Http;


class MemberController extends Controller
{
    /**
     * Kirim barcode ke nomor HP member via API WhatsApp
     */
  public function sendBarcode($id)
{
    $member = Member::findOrFail($id);

    if (!$member->barcode || !file_exists(public_path($member->barcode))) {
        return redirect()->route('member.list')->with('error', 'Barcode tidak ditemukan');
    }

    $barcodePath = public_path($member->barcode);

    $response = Http::withHeaders([
            'Authorization' => 'MgWLoAKSwG9kD4sYVRb4', // Pakai format TOKEN, bukan Bearer
        ])
        ->attach(
            'file',
            file_get_contents($barcodePath),
            'barcode-' . $member->name . '.png'
        )
        ->post('https://api.fonnte.com/send', [
            'target' => $member->no_hp,
            'message' => 'Halo ' . $member->name . ", berikut adalah barcode keanggotaan kamu. Gunakan 10 sesi untuk klaim main gratis!",
            'filename' => 'barcode-' . $member->name . '.png',
            'countryCode' => '62',
            'delay' => '2',
            'typing' => false,
        ]);

    if ($response->failed()) {
        return redirect()->route('member.list')->with('error', 'Gagal mengirim barcode: ' . $response->body());
    }

    return redirect()->route('member.list')->with('success', 'Barcode berhasil dikirim ke WhatsApp member!');
}


    public function showRegisterForm()
    {
        return view('member.register');
    }


    // Reset sesi member
    public function resetSesi($id)
    {
        \App\Models\Session::where('user_id', $id)->delete();
        return redirect()->route('member.list')->with('success', 'Sesi member berhasil direset');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'no_hp' => 'required|string|max:20',
        ]);


        $member = new Member();
        $member->name = $request->name;
        $member->email = $request->email;
        $member->no_hp = $request->no_hp;
        // password sudah tidak digunakan

        $member->save();

        // Generate barcode setelah member tersimpan
        $qrCode = new QrCode($member->id);
        $writer = new PngWriter();
        $barcodePath = 'barcodes/member_' . $member->id . '.png';
        $fullPath = public_path($barcodePath);
        if (!file_exists(public_path('barcodes'))) {
            mkdir(public_path('barcodes'), 0777, true);
        }

        $result = $writer->write($qrCode)->saveToFile($fullPath);
        Log::info('QR code generated', [
            'member_id' => $member->id,
            'barcode_path' => $barcodePath,
            'file_exists' => file_exists($fullPath),
            'full_path' => $fullPath
        ]);
        $member->barcode = $barcodePath;
        $member->save();

        return redirect()->route('member.list')->with('success', 'Pendaftaran berhasil!');
    }
    /**
     * Menampilkan daftar member beserta jumlah sesi
     */
    public function index()
    {
        $members = Member::withCount('sessions')->get();
        return view('member.list', compact('members'));
    }

    /**
     * Tampilkan form edit member
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('member.edit', compact('member'));
    }

    /**
     * Update data member
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $id,
            'no_hp' => 'required|string|max:20',
        ]);
        $member = Member::findOrFail($id);
        $member->name = $request->name;
        $member->email = $request->email;
        $member->no_hp = $request->no_hp;
        if ($request->filled('password')) {
            $member->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        $member->save();
        return redirect()->route('member.list')->with('success', 'Data member berhasil diupdate');
    }

    /**
     * Hapus member
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        // Hapus barcode file jika ada
        if ($member->barcode && file_exists(public_path($member->barcode))) {
            unlink(public_path($member->barcode));
        }
        $member->delete();
        return redirect()->route('member.list')->with('success', 'Member berhasil dihapus');
    }
}