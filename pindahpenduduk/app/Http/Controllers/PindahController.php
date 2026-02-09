<?php

namespace App\Http\Controllers;

use App\Models\Pindah;
use Illuminate\Http\Request;
use App\Http\Requests\PindahRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PindahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Hanya tampilkan data milik user yang login
        $pindahs = Pindah::where('user_id', auth()->id())
            ->latest()
            ->get();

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
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pindah_fotos', 'public');
        }

        if ($request->hasFile('kk_file')) {
            $data['kk_file'] = $request->file('kk_file')->store('kk_files', 'public');
        }

        // Pastikan user_id diisi dengan user yang login
        $data['user_id'] = auth()->id();

        $pindah = Pindah::create($data);

        foreach ($request->keluargas as $keluargaData) {
            $pindah->keluargas()->create($keluargaData);
        }

        return to_route('pindahs.index')
            ->with('success', 'Pengajuan berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Hanya bisa akses data milik user yang login
        $pindah = Pindah::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('pindahs.show', compact('pindah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Hanya bisa edit data milik user yang login
        $pindah = Pindah::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('pindahs.edit', compact('pindah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Hanya bisa update data milik user yang login
        $pindah = Pindah::where('user_id', auth()->id())
            ->findOrFail($id);

        // Update data pindah
        $data = $request->except(['keluargas', '_token', '_method']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($pindah->foto) {
                Storage::disk('public')->delete($pindah->foto);
            }
            $data['foto'] = $request->file('foto')->store('pindah_fotos', 'public');
        }

        if ($request->hasFile('kk_file')) {
            // Hapus file KK lama jika ada
            if ($pindah->kk_file) {
                Storage::disk('public')->delete($pindah->kk_file);
            }
            $data['kk_file'] = $request->file('kk_file')->store('kk_files', 'public');
        }

        $pindah->update($data);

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
        if (auth()->user()->role === 'admin') {
            $pindah = Pindah::findOrFail($id);
        } else {
            $pindah = Pindah::where('user_id', auth()->id())
                ->findOrFail($id);
        }

        return view('pindahs.print', compact('pindah'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Hanya bisa hapus data milik user yang login
        $pindah = Pindah::where('user_id', auth()->id())
            ->findOrFail($id);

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
}
