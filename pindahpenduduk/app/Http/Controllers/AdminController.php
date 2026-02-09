<?php

namespace App\Http\Controllers;

use App\Models\Pindah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display a listing of all pengajuan for admin.
     */
    public function index()
    {
        // Cek apakah user adalah admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $pindahs = Pindah::with(['user', 'keluargas', 'verifiedBy'])
            ->latest()
            ->get();

        return view('admin.index', compact('pindahs'));
    }

    /**
     * Show the form for verifying a pengajuan.
     */
    public function show($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $pindah = Pindah::with(['user', 'keluargas', 'verifiedBy'])->findOrFail($id);
        
        return view('admin.show', compact('pindah'));
    }

    /**
     * Update the verification status of a pengajuan.
     */
    public function verify(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:diajukan,verifikasi,diterima,ditolak',
            'catatan_verifikasi' => 'nullable|string|max:1000',
            'dokumen_pendukung.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $pindah = Pindah::findOrFail($id);
        
        $updateData = [
            'status' => $request->status,
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ];

        // Handle upload dokumen pendukung
        if ($request->hasFile('dokumen_pendukung')) {
            $dokumenPaths = [];
            
            // Ambil dokumen lama jika ada
            $existingDokumen = $pindah->dokumen_pendukung ? json_decode($pindah->dokumen_pendukung, true) : [];
            
            // Upload file baru
            foreach ($request->file('dokumen_pendukung') as $file) {
                $path = $file->store('dokumen_pendukung', 'public');
                $dokumenPaths[] = $path;
            }
            
            // Gabungkan dengan dokumen lama
            $allDokumen = array_merge($existingDokumen, $dokumenPaths);
            $updateData['dokumen_pendukung'] = json_encode($allDokumen);
        }
        
        $pindah->update($updateData);

        return redirect()->route('admin.index')
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    /**
     * Accept and verify the pengajuan.
     */
    public function accept(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'catatan_verifikasi' => 'nullable|string|max:1000',
        ]);

        $pindah = Pindah::findOrFail($id);
        
        $pindah->update([
            'status' => 'verifikasi',
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Pengajuan telah diterima dan lanjut verifikasi.');
    }

    /**
     * Reject the pengajuan.
     */
    public function reject(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'catatan_verifikasi' => 'required|string|max:1000',
        ]);

        $pindah = Pindah::findOrFail($id);
        
        $pindah->update([
            'status' => 'ditolak',
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Pengajuan telah ditolak dengan catatan.');
    }
}

