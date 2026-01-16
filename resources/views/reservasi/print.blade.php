@php
    $anggota = $reservasi->anggota_data ?? [];
    $maxRows = 10;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Registrasi Pendakian</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2d21; }
        .text-center { text-align: center; }
        .small { font-size: 10px; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header h3 { margin: 4px 0 0 0; font-size: 14px; }
        .meta { text-align: center; font-size: 10px; margin-bottom: 8px; }
        .section-title { font-weight: 700; text-transform: uppercase; text-align: center; margin: 12px 0 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #bfc4c9; padding: 6px; }
        th { background: #f3f4f6; }
        .no-border td { border: none; padding: 3px 6px; }
        .grid { display: grid; grid-template-columns: 140px 1fr; row-gap: 4px; column-gap: 6px; }
        .note { font-size: 10px; margin-top: 8px; line-height: 1.5; }
        .signature-row { display: grid; grid-template-columns: 1fr 1fr; column-gap: 12px; margin-top: 14px; }
        .signature-box { min-height: 80px; }
        .stamp { border: 1px dashed #bfc4c9; padding: 10px; text-align: center; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="display:flex; justify-content:center; align-items:center; gap:12px; margin-bottom:6px;">
            <img src="{{ public_path('images/basecamp.png') }}" alt="Basecamp" style="height:38px;">
            <img src="{{ public_path('images/rescue.jpg') }}" alt="Rescue" style="height:38px; border-radius:4px;">
        </div>
        <h2>BUKTI REGISTRASI PENDAKIAN</h2>
        <h3>BASECAMP GUNUNG SLAMET VIA DIPAJAYA</h3>
    </div>
    <div class="meta">
        Kode Pendakian: <strong>{{ $reservasi->kode_reservasi }}</strong> &nbsp;|&nbsp;
        Dicetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}
    </div>

    <div class="section-title">Surat Pernyataan Ketua Rombongan</div>
    <table class="no-border">
        <tr>
            <td style="width:140px;">Nama</td><td>: {{ $reservasi->nama }}</td>
            <td style="width:140px;">Jenis Kelamin</td><td>: {{ $reservasi->pendaki->jenis_kelamin ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td><td>: {{ $reservasi->alamat }}</td>
            <td>Nomor HP</td><td>: {{ $reservasi->no_telepon }}</td>
        </tr>
        <tr>
            <td>Nomor HP Keluarga</td><td>: {{ $reservasi->no_telepon_darurat ?? '-' }}</td>
            <td>Jenis Kegiatan</td><td>: {{ $reservasi->jenis_kegiatan }}</td>
        </tr>
        <tr>
            <td>Jumlah Anggota</td><td>: {{ $reservasi->jumlah_anggota }}</td>
            <td>Tanggal Naik / Turun</td><td>: {{ \Carbon\Carbon::parse($reservasi->tanggal_naik)->format('d M Y') }} s.d {{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</td>
        </tr>
    </table>

    <div class="section-title" style="margin-top: 12px;">Data Anggota</div>
    <table>
        <thead>
            <tr>
                <th style="width:28px;">No</th>
                <th>Nama</th>
                <th style="width:60px;">L/P</th>
                <th>Alamat</th>
                <th style="width:110px;">Nomor HP</th>
                <th style="width:130px;">Nomor HP Keluarga</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 0; $i < $maxRows; $i++)
                @php $row = $anggota[$i] ?? []; @endphp
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td>{{ $row['nama'] ?? '' }}</td>
                    <td style="text-align:center;">{{ $row['jenis_kelamin'] ?? '' }}</td>
                    <td>{{ $row['alamat'] ?? '' }}</td>
                    <td>{{ $row['no_hp'] ?? '' }}</td>
                    <td>{{ $row['no_hp_keluarga'] ?? '' }}</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="note">
        <strong>Menyatakan bahwa:</strong><br>
        1. Tidak memiliki penyakit berisiko (jantung, asma, epilepsi, dll) yang dapat kambuh saat pendakian.<br>
        2. Jika memiliki penyakit tersebut dan tetap mendaki, menjadi tanggung jawab pribadi.<br>
        3. Akan mendaki hanya di radius aman Gunung Slamet dan menaati seluruh peraturan BASECAMP DIPAJAYA.<br>
        4. Rombongan telah siap mendaki dalam keadaan sehat dan menanggung risiko bila melanggar pernyataan ini.
    </div>

    <div class="signature-row">
        <div class="signature-box">
            <p>Tanggal Turun: {{ \Carbon\Carbon::parse($reservasi->tanggal_turun)->format('d M Y') }}</p>
            <p>___________________________</p>
        </div>
        <div class="signature-box" style="text-align:center;">
            <p>Yang menyatakan, Ketua Rombongan</p>
            <div style="height:60px;"></div>
            <p>({{ $reservasi->nama ?? '___________________' }})</p>
        </div>
    </div>

    <div class="stamp" style="margin-top:10px;">
        Tempel materai & tanda tangan di area ini jika diperlukan.
    </div>
</body>
</html>
