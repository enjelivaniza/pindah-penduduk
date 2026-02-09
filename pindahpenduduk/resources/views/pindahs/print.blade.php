<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Pindah - {{ $pindah->nomor_kartu_keluarga }}</title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }

        body {
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            line-height: 1.6;
            margin: 20px;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .header h2 {
            font-size: 12pt;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .header p {
            font-size: 10pt;
            margin: 2px 0;
        }

        .document-info {
            margin: 20px 0;
        }

        .document-info table {
            width: 100%;
            margin: 10px 0;
        }

        .document-info td {
            padding: 3px 10px;
            text-align: left;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            margin: 4px 0;
            line-height: 1.5;
        }

        .info-no {
            width: 30px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .info-label {
            width: 220px;
            font-weight: bold;
            flex-shrink: 0;
            word-wrap: break-word;
            line-height: 1.4;
        }

        .info-value {
            flex: 1;
            word-wrap: break-word;
        }

        .detail-alamat-container {
            display: flex;
            flex-wrap: wrap;
            margin-left: 30px;
            margin-top: 4px;
            margin-bottom: 4px;
        }

        .detail-alamat-item {
            display: flex;
            align-items: flex-start;
            width: 50%;
            margin: 4px 0;
            padding-right: 20px;
            box-sizing: border-box;
        }

        .detail-alamat-label {
            width: 150px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .detail-alamat-value {
            flex: 1;
            word-wrap: break-word;
        }

        .section {
            margin: 20px 0;
        }

        .section-title {
            font-weight: bold;
            font-size: 11pt;
            margin-bottom: 12px;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10pt;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: left;
        }

        table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .signature-box {
            width: 48%;
            position: relative;
        }

        .signature-box-left {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .signature-box p {
            margin: 3px 0;
            font-size: 10pt;
        }

        .signature-space {
            height: 60px;
            margin: 15px 0;
        }

        .photo-container {
            width: 100px;
            height: 120px;
            border: 2px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            flex-shrink: 0;
            margin-left: 15px;
        }

        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .signature-content {
            flex: 1;
            text-align: left;
        }

        .signature-content-center {
            text-align: center;
        }

        .qr-code-container {
            text-align: center;
            margin: 10px 0;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-code-container img {
            width: 80px;
            height: 80px;
        }

        .footer {
            margin-top: 30px;
            font-size: 9pt;
            text-align: center;
            font-style: italic;
        }

        .qr-code {
            text-align: center;
            margin: 20px 0;
        }

        .print-button {
            text-align: center;
            margin: 20px 0;
        }

        .print-button button {
            padding: 10px 20px;
            font-size: 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-button button:hover {
            background-color: #0056b3;
        }

        .table-keluarga {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }

        .table-keluarga th,
        .table-keluarga td {
            border: 1px solid #000;
            padding: 3px 5px;
            line-height: 1.2;
        }

        .table-keluarga th {
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="no-print print-button">
        <button onclick="window.print()">🖨️ Cetak Surat</button>
        <a href="{{ route('pindahs.show', $pindah->id) }}" style="margin-left: 10px; padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px;">← Kembali</a>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>PEMERINTAH KOTA PAYAKUMBUH</h1>
        <h2>DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</h2>
        <p>Jl. Soekarno Hatta No. 1, Payakumbuh</p>
        <p>Telp. (0752) 92420 | Email: disdukcapil@payakumbuh.go.id</p>
    </div>

    <!-- Document Info -->
    <div class="document-info">
        <div class="info-row">
            <div class="info-label">KABUPATEN / KOTA</div>
            <div class="info-value">: SUMATERA BARAT (13), KOTA PAYAKUMBUH (76)</div>
        </div>
        <div class="info-row">
            <div class="info-label">KECAMATAN</div>
            <div class="info-value">: {{ strtoupper($pindah->kecamatan_tujuan ?? 'PAYAKUMBUH SELATAN') }} (5)</div>
        </div>
        <div class="info-row">
            <div class="info-label">DESA / KELURAHAN</div>
            <div class="info-value">: {{ strtoupper($pindah->kelurahan_tujuan ?? 'KOTOTUO LIMOKAMPUANG') }} (1002)</div>
        </div>
        <div class="info-row">
            <div class="info-label">NOMOR</div>
            <div class="info-value">: SKPWNI/1376/{{ date('dmY', strtotime($pindah->created_at)) }}/{{ str_pad($pindah->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">JENIS PINDAH</div>
            <div class="info-value">: ANTAR KAB/KOTA</div>
        </div>
    </div>

    <!-- Title -->
    <div style="text-align: center; margin: 30px 0;">
        <h1 style="font-size: 14pt; font-weight: bold; text-transform: uppercase; text-decoration: underline;">
            SURAT KETERANGAN PINDAH
        </h1>
    </div>

    <!-- DATA DAERAH ASAL -->
    <div class="section">
        <div class="section-title">DATA DAERAH ASAL</div>

        <div class="info-row">
            <div class="info-no">1.</div>
            <div class="info-label">Nomor Kartu Keluarga</div>
            <div class="info-value">: {{ $pindah->nomor_kartu_keluarga }}</div>
        </div>

        <div class="info-row">
            <div class="info-no">2.</div>
            <div class="info-label">Nama Kepala Keluarga</div>
            <div class="info-value">: {{ strtoupper($pindah->nama_lengkap_pemohon) }}</div>
        </div>

        <div class="info-row">
            <div class="info-no">3.</div>
            <div class="info-label">Alamat</div>
            <div class="info-value">
                : {{ strtoupper($pindah->alamat_asal) }}
                RT {{ str_pad($pindah->rt_asal ?? '', 3, '0', STR_PAD_LEFT) }}
                RW {{ str_pad($pindah->rw_asal ?? '', 3, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <!-- DETAIL ALAMAT -->
        <div class="detail-alamat-container" style="margin-top: 0;">
            <div class="detail-alamat-item" style="width: 100%; padding-right: 0;">
                <div class="detail-alamat-label">Dusun / Kampung</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kelurahan_asal) }}</div>
            </div>
        </div>

        <div class="detail-alamat-container">
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">a. Desa / Kelurahan</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kelurahan_asal) }}</div>
            </div>
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">b. Kecamatan</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kecamatan_asal ?? '-') }}</div>
            </div>
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">c. Kabupaten / Kota</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kabupaten_asal) }}</div>
            </div>
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">d. Provinsi</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->provinsi_asal ?? 'SUMATERA BARAT') }}</div>
            </div>
        </div>

        <div class="detail-alamat-container">
            <div class="detail-alamat-item" style="width: 100%; padding-right: 0;">
                <div class="detail-alamat-label">Kode Pos</div>
                <div class="detail-alamat-value">: {{ $pindah->kode_pos_asal ?? '-' }}</div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-no">4.</div>
            <div class="info-label">NIK Pemohon</div>
            <div class="info-value">: {{ $pindah->nik_pemohon }}</div>
        </div>

        <div class="info-row">
            <div class="info-no">5.</div>
            <div class="info-label">Nama Lengkap</div>
            <div class="info-value">: {{ strtoupper($pindah->nama_lengkap_pemohon) }}</div>
        </div>
    </div>

    <!-- Data Kepindahan -->
    <div class="section">
        <div class="section-title">DATA KEPINDAHAN</div>

        <div class="info-row">
            <div class="info-no">1.</div>
            <div class="info-label">Alasan Pindah</div>
            <div class="info-value">: {{ strtoupper($pindah->alasan_pindah) }}</div>
        </div>

        <div class="info-row">
            <div class="info-no">2.</div>
            <div class="info-label">Alamat Tujuan Pindah</div>
            <div class="info-value">
                : {{ strtoupper($pindah->alamat_tujuan) }}
                RT {{ str_pad($pindah->rt_tujuan ?? '', 3, '0', STR_PAD_LEFT) }}
                RW {{ str_pad($pindah->rw_tujuan ?? '', 3, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <!-- DETAIL ALAMAT -->
        <div class="detail-alamat-container" style="margin-top: 0;">
            <div class="detail-alamat-item" style="width: 100%; padding-right: 0;">
                <div class="detail-alamat-label">Dusun / Kampung</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kelurahan_tujuan) }}</div>
            </div>
        </div>

        <div class="detail-alamat-container">
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">a. Desa / Kelurahan</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kelurahan_tujuan) }}</div>
            </div>
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">b. Kecamatan</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kecamatan_tujuan) }}</div>
            </div>
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">c. Kabupaten / Kota</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->kabupaten_tujuan) }}</div>
            </div>
            <div class="detail-alamat-item">
                <div class="detail-alamat-label">d. Provinsi</div>
                <div class="detail-alamat-value">: {{ strtoupper($pindah->provinsi_tujuan) }}</div>
            </div>
        </div>

        <div class="detail-alamat-container">
            <div class="detail-alamat-item" style="width: 100%; padding-right: 0;">
                <div class="detail-alamat-label">Kode Pos</div>
                <div class="detail-alamat-value">: {{ $pindah->kode_pos_tujuan ?? '-' }}</div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-no">3.</div>
            <div class="info-label">Klasifikasi Pindah</div>
            <div class="info-value">: ANTAR KAB/KOTA</div>
        </div>

        <div class="info-row">
            <div class="info-no">4.</div>
            <div class="info-label">Jenis Kepindahan</div>
            <div class="info-value">
                : {{ strtoupper(str_replace('_', ' ', $pindah->status_pindah_keluarga)) }}
            </div>
        </div>

        <div class="info-row">
            <div class="info-no">5.</div>
            <div class="info-label">Status KK Bagi Yang Tidak Pindah</div>
            <div class="info-value">: -</div>
        </div>

        <div class="info-row">
            <div class="info-no">6.</div>
            <div class="info-label">Status KK Bagi Yang Pindah</div>
            <div class="info-value">: Membuat KK Baru</div>
        </div>
    </div>

    <!-- Keluarga Yang Pindah -->
    <div class="section">
        <div class="section-title">KELUARGA YANG PINDAH</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">NO.</th>
                    <th style="width: 20%;">NIK</th>
                    <th style="width: 30%;">NAMA</th>
                    <th style="width: 15%;">TGL. LAHIR</th>
                    <th style="width: 30%;">SHDK</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                    // Cek apakah pemohon sudah ada di anggota keluarga
                    $pemohonExists = $pindah->keluargas->contains('nik', $pindah->nik_pemohon);
                    
                    // Jika pemohon belum ada di anggota keluarga, tambahkan sebagai kepala keluarga
                    if (!$pemohonExists) {
                        $allKeluarga = collect([(object)[
                            'nik' => $pindah->nik_pemohon,
                            'nama_lengkap' => $pindah->nama_lengkap_pemohon,
                            'hubungan' => 'KEPALA KELUARGA'
                        ]])->merge($pindah->keluargas);
                    } else {
                        // Jika sudah ada, gunakan data dari anggota keluarga dan set yang pertama sebagai kepala keluarga
                        $allKeluarga = $pindah->keluargas;
                        // Set yang pertama sebagai kepala keluarga jika belum ada hubungan
                        if ($allKeluarga->first() && !$allKeluarga->first()->hubungan) {
                            $allKeluarga->first()->hubungan = 'KEPALA KELUARGA';
                        }
                    }
                @endphp
                @foreach($allKeluarga as $keluarga)
                    @php
                        // Extract tanggal lahir from NIK (format: DDMMYY)
                        // NIK format: PPKKCCDDMMYYNNNN
                        // Posisi 7-8: Tanggal (DD)
                        // Posisi 9-10: Bulan (MM)
                        // Posisi 11-12: Tahun (YY)
                        $nik = $keluarga->nik;
                        if (strlen($nik) >= 12) {
                            $tgl = substr($nik, 6, 2);
                            $bln = substr($nik, 8, 2);
                            $thn = substr($nik, 10, 2);
                            // Cek jenis kelamin untuk menentukan abad (1-3 = laki-laki, 4-6 = perempuan)
                            $jenis_kelamin = (int)substr($nik, 6, 1);
                            $century = ($jenis_kelamin >= 4) ? '20' : '19';
                            // Jika tahun > 50, kemungkinan tahun 1900-an
                            if ((int)$thn > 50) {
                                $century = '19';
                            }
                            $tgl_lahir = $tgl . '-' . $bln . '-' . $century . $thn;
                        } else {
                            $tgl_lahir = '-';
                        }
                        
                        // Default hubungan jika tidak ada
                        $hubungan = $keluarga->hubungan ?? ($no == 1 ? 'KEPALA KELUARGA' : 'ANGGOTA KELUARGA');
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $no++ }}</td>
                        <td>{{ $keluarga->nik }}</td>
                        <td>{{ strtoupper($keluarga->nama_lengkap) }}</td>
                        <td style="text-align: center;">{{ $tgl_lahir }}</td>
                        <td>{{ strtoupper($hubungan) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p style="margin-top: 10px; font-size: 9pt;">1 dari 1</p>
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-box-left">
                <div class="signature-content">
                    <p><strong>Pemohon</strong></p>
                    <div class="signature-space"></div>
                    <p><strong>{{ strtoupper($pindah->nama_lengkap_pemohon) }}</strong></p>
                    <p>NIK. {{ $pindah->nik_pemohon }}</p>
                </div>
                <div class="photo-container">
                    @if($pindah->foto)
                        <img src="{{ Storage::url($pindah->foto) }}" alt="Foto Pemohon">
                    @else
                        <span style="font-size: 8pt; color: #999;">Foto<br>3x4</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="signature-box">
            <div class="signature-content-center">
                <p>KOTA PAYAKUMBUH, {{ date('d F Y', strtotime($pindah->created_at)) }}</p>
                <p><strong>Dikeluarkan Oleh:</strong></p>
                <p><strong>KEPALA DINAS KEPENDUDUKAN</strong></p>
                <p><strong>DAN PENCATATAN SIPIL</strong></p>
                <p><strong>KOTA PAYAKUMBUH</strong></p>
                <div class="qr-code-container">
                    <!-- QR Code akan ditambahkan di sini jika diperlukan -->
                </div>
                <div class="signature-space"></div>
                <p><strong>_________________________</strong></p>
                <p>NIP. _________________________</p>
            </div>
        </div>
    </div>

    <!-- QR Code Placeholder -->
    <div class="qr-code">
        <p style="font-size: 9pt; margin-top: 20px;">
            <strong>Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik 
            yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN</strong>
        </p>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>