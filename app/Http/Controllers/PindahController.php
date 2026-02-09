<?php

namespace App\Http\Controllers;

use App\Models\Pindah;
use Illuminate\Http\Request;
use App\Http\Requests\PindahRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PindahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Jika admin, tampilkan SEMUA pengajuan. Jika user biasa, hanya pengajuan miliknya
        if (Auth::user() && Auth::user()->role === 'admin') {
            // Admin bisa lihat semua pengajuan dari semua user
            $pindahs = Pindah::with(['user', 'keluargas', 'verifiedBy'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Hitung jumlah pindahan per NIK untuk admin
            $pindahs = $pindahs->map(function ($pindah) {
                $pindah->jumlah_pindahan = Pindah::where('nik_pemohon', $pindah->nik_pemohon)->count();
                return $pindah;
            });
        } else {
            // User biasa hanya lihat pengajuan sendiri
            $pindahs = Pindah::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('pindahs.index', compact('pindahs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pindahs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PindahRequest $request)
    {
        try {
            $data = $request->validated();

            // Pastikan folder storage ada
            $this->ensureStorageDirectoriesExist();

            if ($request->hasFile('foto')) {
                try {
                    $data['foto'] = $request->file('foto')->store('pindah_fotos', 'public');
                } catch (\Exception $e) {
                    Log::error('Error uploading foto: ' . $e->getMessage());
                    return back()->withErrors(['foto' => 'Gagal mengupload foto. Pastikan folder storage writable dan symlink sudah dibuat.'])->withInput();
                }
            }

            if ($request->hasFile('kk_file')) {
                try {
                    $data['kk_file'] = $request->file('kk_file')->store('kk_files', 'public');
                } catch (\Exception $e) {
                    Log::error('Error uploading kk_file: ' . $e->getMessage());
                    return back()->withErrors(['kk_file' => 'Gagal mengupload file KK. Pastikan folder storage writable dan symlink sudah dibuat.'])->withInput();
                }
            }

            if ($request->hasFile('ttd_elektronik')) {
                try {
                    $data['ttd_elektronik'] = $request->file('ttd_elektronik')->store('ttd_elektronik', 'public');
                } catch (\Exception $e) {
                    Log::error('Error uploading ttd_elektronik: ' . $e->getMessage());
                    return back()->withErrors(['ttd_elektronik' => 'Gagal mengupload TTD elektronik. Pastikan folder storage writable dan symlink sudah dibuat.'])->withInput();
                }
            }

            // Pastikan user_id diisi dengan user yang login
            $data['user_id'] = Auth::id();

            $pindah = Pindah::create($data);

            foreach ($request->keluargas as $keluargaData) {
                $pindah->keluargas()->create($keluargaData);
            }

            return to_route('pindahs.index')
                ->with('success', 'Pengajuan berhasil dibuat');
        } catch (\Exception $e) {
            Log::error('Error in store method: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data. Pastikan semua folder storage sudah dibuat dan writable.'])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Admin bisa lihat semua, user biasa hanya miliknya
        if (Auth::user() && Auth::user()->role === 'admin') {
            $pindah = Pindah::findOrFail($id);
        } else {
            // User biasa hanya bisa akses data miliknya
            $pindah = Pindah::where('user_id', Auth::id())
                ->findOrFail($id);
        }

        return view('pindahs.show', compact('pindah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Admin bisa edit semua, user biasa hanya miliknya
        if (Auth::user() && Auth::user()->role === 'admin') {
            $pindah = Pindah::findOrFail($id);
        } else {
            // User biasa hanya bisa edit data miliknya
            $pindah = Pindah::where('user_id', Auth::id())
                ->findOrFail($id);
        }

        return view('pindahs.edit', compact('pindah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Admin bisa update semua, user biasa hanya miliknya
        if (Auth::user() && Auth::user()->role === 'admin') {
            $pindah = Pindah::findOrFail($id);
        } else {
            // User biasa hanya bisa update data miliknya
            $pindah = Pindah::where('user_id', Auth::id())
                ->findOrFail($id);
        }

        try {
            // Pastikan folder storage ada
            $this->ensureStorageDirectoriesExist();

            // Update data pindah
            $data = $request->except(['keluargas', '_token', '_method']);

            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($pindah->foto) {
                    Storage::disk('public')->delete($pindah->foto);
                }
                try {
                    $data['foto'] = $request->file('foto')->store('pindah_fotos', 'public');
                } catch (\Exception $e) {
                    Log::error('Error uploading foto: ' . $e->getMessage());
                    return back()->withErrors(['foto' => 'Gagal mengupload foto. Pastikan folder storage writable dan symlink sudah dibuat.'])->withInput();
                }
            }

            if ($request->hasFile('kk_file')) {
                // Hapus file KK lama jika ada
                if ($pindah->kk_file) {
                    Storage::disk('public')->delete($pindah->kk_file);
                }
                try {
                    $data['kk_file'] = $request->file('kk_file')->store('kk_files', 'public');
                } catch (\Exception $e) {
                    Log::error('Error uploading kk_file: ' . $e->getMessage());
                    return back()->withErrors(['kk_file' => 'Gagal mengupload file KK. Pastikan folder storage writable dan symlink sudah dibuat.'])->withInput();
                }
            }

            if ($request->hasFile('ttd_elektronik')) {
                // Hapus TTD lama jika ada
                if ($pindah->ttd_elektronik) {
                    Storage::disk('public')->delete($pindah->ttd_elektronik);
                }
                try {
                    $data['ttd_elektronik'] = $request->file('ttd_elektronik')->store('ttd_elektronik', 'public');
                } catch (\Exception $e) {
                    Log::error('Error uploading ttd_elektronik: ' . $e->getMessage());
                    return back()->withErrors(['ttd_elektronik' => 'Gagal mengupload TTD elektronik. Pastikan folder storage writable dan symlink sudah dibuat.'])->withInput();
                }
            }

            $pindah->update($data);
        } catch (\Exception $e) {
            Log::error('Error in update method: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengupdate data. Pastikan semua folder storage sudah dibuat dan writable.'])->withInput();
        }

        // Handle anggota keluarga
        if ($request->has('keluargas')) {
            // Ambil ID anggota keluarga yang ada di database
            $existingIds = $pindah->keluargas->pluck('id')->toArray();

            // Ambil ID anggota keluarga yang dikirim dari form
            $submittedIds = [];

            foreach ($request->keluargas as $keluargaData) {
                if (isset($keluargaData['id'])) {
                    // Update anggota keluarga yang sudah ada
                    $submittedIds[] = $keluargaData['id'];
                    $pindah->keluargas()->where('id', $keluargaData['id'])->update([
                        'nik' => $keluargaData['nik'],
                        'nama_lengkap' => $keluargaData['nama_lengkap'],
                    ]);
                } else {
                    // Tambah anggota keluarga baru
                    $pindah->keluargas()->create([
                        'nik' => $keluargaData['nik'],
                        'nama_lengkap' => $keluargaData['nama_lengkap'],
                    ]);
                }
            }

            // Hapus anggota keluarga yang tidak ada di form
            $idsToDelete = array_diff($existingIds, $submittedIds);
            if (!empty($idsToDelete)) {
                $pindah->keluargas()->whereIn('id', $idsToDelete)->delete();
            }
        }

        return redirect()->route('pindahs.index')
            ->with('success', 'Data berhasil diperbarui');
    }


    /**
     * Print surat keterangan pindah
     */
    public function print($id)
    {
        // User biasa hanya bisa print data miliknya, admin bisa print semua
        if (Auth::user()->role === 'admin') {
            $pindah = Pindah::findOrFail($id);
        } else {
            $pindah = Pindah::where('user_id', Auth::id())
                ->findOrFail($id);
        }

        return view('pindahs.print', compact('pindah'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Admin bisa hapus semua, user biasa hanya miliknya
        if (Auth::user() && Auth::user()->role === 'admin') {
            $pindah = Pindah::findOrFail($id);
        } else {
            // User biasa hanya bisa hapus data miliknya
            $pindah = Pindah::where('user_id', Auth::id())
                ->findOrFail($id);
        }

        // Hapus foto jika ada
        if ($pindah->foto) {
            Storage::disk('public')->delete($pindah->foto);
        }

        // Hapus file KK jika ada
        if ($pindah->kk_file) {
            Storage::disk('public')->delete($pindah->kk_file);
        }

        // Hapus anggota keluarga terlebih dahulu
        $pindah->keluargas()->delete();

        // Hapus data pindah
        $pindah->delete();

        return redirect()->route('pindahs.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /**
     * Ensure storage directories exist
     */
    private function ensureStorageDirectoriesExist()
    {
        $directories = [
            'pindah_fotos',
            'kk_files',
            'ttd_elektronik'
        ];

        foreach ($directories as $directory) {
            $path = storage_path('app/public/' . $directory);
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        }
    }
}
