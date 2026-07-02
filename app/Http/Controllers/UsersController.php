<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UsersController extends Controller
{
    /**
     * Display all jamaah (users)
     */
    public function index()
    {
        $users = User::all();

        return response()->json($users);
    }

    /**
     * Store a newly created jamaah (user)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nik' => 'required|digits:16|unique:users,nik',
            'wa' => 'required|digits_between:10,15',
            'paket' => 'required|in:haji,umroh',
            'status_dokumen' => 'required|in:kurang,pending,lengkap',
            'status_bayar' => 'required|in:belum,dp,lunas',
            'tanggal_keberangkatan' => 'required|date',
            'tanggal_pulang' => 'required|date|after:tanggal_keberangkatan',
        ]);

        $user = User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'wa' => $request->wa,
            'paket' => $request->paket,
            'status_dokumen' => $request->status_dokumen,
            'status_bayar' => $request->status_bayar,
            'tanggal_keberangkatan' => $request->tanggal_keberangkatan,
            'tanggal_pulang' => $request->tanggal_pulang,
        ]);

        return response()->json([
            'message' => 'Jamaah berhasil ditambahkan',
            'data' => $user,
        ], 201);
    }

    /**
     * Display the specified jamaah (user)
     */
    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user);
    }

    /**
     * Update the specified jamaah (user)
     */
    public function update(Request $request, $id)
    {
     
      $user = User::findOrFail($id);

    $request->validate([
        'name' => 'sometimes|required|string',
        'nik' => 'sometimes|required|digits:16|unique:users,nik,'.$id,
        'wa' => 'sometimes|required|digits_between:10,15',
        'paket' => 'sometimes|required|in:haji,umroh',
        'status_dokumen' => 'sometimes|required|in:kurang,pending,lengkap',
        'status_bayar' => 'sometimes|required|in:belum,dp,lunas',
        'tanggal_keberangkatan' => 'sometimes|required|date',
        'tanggal_pulang' => 'sometimes|required|date|after:tanggal_keberangkatan',
    ]);

    // Simpan status lama SEBELUM update
    $statusDokumenLama = $user->status_dokumen;
    $statusBayarLama = $user->status_bayar;

   

    $user->update($request->only([
        'name', 'nik', 'wa', 'paket',
        'status_dokumen', 'status_bayar',
        'tanggal_keberangkatan', 'tanggal_pulang',
    ]));

    // Cek perubahan status dokumen
    if ($statusDokumenLama !== $user->status_dokumen) {
        $pesan = match($user->status_dokumen) {
            'pending' => "Assalamu'alaikum {$user->name}, dokumen {$user->paket} Anda sedang diverifikasi 📋",
            'lengkap' => "Assalamu'alaikum {$user->name}, dokumen {$user->paket} Anda telah lengkap ✅",
            'kurang'  => "Assalamu'alaikum {$user->name}, dokumen {$user->paket} Anda masih kurang, segera lengkapi ya! 📋",
        };
        $this->kirimWA($user->wa, $pesan);
    }

    // Cek perubahan status bayar
    if ($statusBayarLama !== $user->status_bayar) {
        $pesan = match($user->status_bayar) {
            'dp'    => "Assalamu'alaikum {$user->name}, pembayaran DP {$user->paket} Anda telah diterima ✅",
            'lunas' => "Assalamu'alaikum {$user->name}, pembayaran {$user->paket} Anda telah lunas ✅",
            'belum' => null,
        };
        if ($pesan) $this->kirimWA($user->wa, $pesan);
    }

    return response()->json([
        'message' => 'Jamaah berhasil diupdate',
        'data' => $user,
    ]);
}

private function kirimWA($nomor, $pesan)
{
    $response = Http::withHeaders([   // ← tambahkan "$response ="
        'Authorization' => env('FONNTE_TOKEN'),
    ])->post('https://api.fonnte.com/send', [
        'target' => $nomor,
        'message' => $pesan,
    ]);

    \Log::info('Fonnte response: ' . $response->body());
    
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'Jamaah berhasil dihapus',
        ]);
    }
}
