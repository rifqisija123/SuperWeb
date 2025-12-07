<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Relawan</title>

    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background: #f1f5f1;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .detail-card {
            width: 100%;
            max-width: 750px;
            background: white;
            padding: 40px;
            border-radius: 22px;
            border: 1px solid #dcefe1;
            box-shadow: 0 6px 22px rgba(0,0,0,0.08);
        }

        .title {
            font-size: 30px;
            font-weight: 700;
            color: #2d5e25;
            text-align: center;
            margin-bottom: 30px;
        }

        /* SECTION HEADER */
        .section-header {
            margin-top: 30px;
            margin-bottom: 12px;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #2f6b33;
        }

        .section-header span.icon {
            font-size: 20px;
        }

        /* INFO GRID */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-box {
            background: #f8fcf9;
            border: 1px solid #d7ead3;
            padding: 16px 18px;
            border-radius: 12px;
        }

        .full {
            grid-column: span 2;
        }

        .info-label {
            font-weight: 600;
            color: #355e34;
            font-size: 14px;
        }

        .info-value {
            margin-top: 3px;
            font-size: 16px;
            color: #333;
        }

        /* BUTTONS */
        .btn-row {
            margin-top: 35px;
            display: flex;
            gap: 15px;
            
        }

        .btn-edit {
            border: 1px solid rgba(242, 225, 43, 1);
            color: rgba(242, 225, 43, 1);
            padding: 12px 26px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete {
            border: 1px solid #f84f4fff;
            color: #f84f4fff;
            padding: 12px 26px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-export {
            border: 1px solid #2d5e25;
            color: #2d5e25;
            padding: 12px 26px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-back {
            background: #e7e7e7;
            padding: 12px 26px;
            border-radius: 10px;
            font-size: 15px;
            color: #555;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-edit:hover { 
            background: rgba(242, 225, 43, 1);
            color: white; 
        }

        .btn-delete:hover { 
            background: #f84f4fff;
            color: white; 
        }

        .btn-export:hover {
            background: #2d5e25;
            color: white;
        }

        .btn-back:hover { background: #d5d5d5; }

        @media (max-width: 700px) {
            .info-grid { grid-template-columns: 1fr; }
            .full { grid-column: span 1; }
        }
    </style>

</head>
<body>

<div class="detail-card">

    <div class="title">Detail Relawan</div>

    <!-- KOORDINATOR -->
    <div class="section-header">
        <span class="icon">👤</span> Koordinator
    </div>

    <div class="info-grid">
        <div class="info-box full">
            <div class="info-label">Nama Koordinator</div>
            <div class="info-value">{{ $relawan->koordinator->nama }}</div>
        </div>
    </div>


    <!-- INFORMASI PERSONAL -->
    <div class="section-header">
        <span class="icon">📄</span> Informasi Relawan
    </div>

    <div class="info-grid">

        <div class="info-box">
            <div class="info-label">Nama</div>
            <div class="info-value">{{ $relawan->nama }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">NIK</div>
            <div class="info-value">{{ $relawan->nik }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">No HP</div>
            <div class="info-value">{{ $relawan->no_hp }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">TPS</div>
            <div class="info-value">{{ $relawan->tps }}</div>
        </div>

        <div class="info-box full">
            <div class="info-label">Alamat</div>
            <div class="info-value">{{ $relawan->alamat }}</div>
        </div>

        <div class="info-box full">
            <div class="info-label">Email Login</div>
            <div class="info-value">{{ $relawan->user->email }}</div>
        </div>

        <div class="info-box full">
            <div class="info-label">Password Login</div>
            <div class="info-value">{{ $relawan->user->plain_password }}</div>
        </div>

    </div>


    <!-- WILAYAH -->
    <div class="section-header">
        <span class="icon">📍</span> Wilayah Penugasan
    </div>

    <div class="info-grid">

        <div class="info-box">
            <div class="info-label">Provinsi</div>
            <div class="info-value">{{ $relawan->province->nama }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Kota / Kabupaten</div>
            <div class="info-value">{{ $relawan->city->nama }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Kecamatan</div>
            <div class="info-value">{{ $relawan->district->nama }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Kelurahan</div>
            <div class="info-value">{{ $relawan->village->nama }}</div>
        </div>

    </div>


    <!-- ORMAS -->
    <div class="section-header">
        <span class="icon">🏛️</span> Ormas
    </div>

    <div class="info-grid">
        <div class="info-box full">
            <div class="info-value">{{ $relawan->ormas->nama_ormas }} - ({{ $relawan->ormas->naungan }})</div>
        </div>
    </div>

    <!-- STATUS -->
    <div class="section-header">
        <span class="icon">✔️</span> Status
    </div>

    <div class="info-grid">
        <div class="info-box full">
            <div class="info-value">{{ $relawan->status == 'active' ? 'Aktif' : 'Tidak Aktif' }}</div>
        </div>
    </div>


    <!-- KETERANGAN -->
    <div class="section-header">
        <span class="icon">🕒</span> Keterangan Sistem
    </div>

    <div class="info-grid">

        <div class="info-box">
            <div class="info-label">Dibuat pada</div>
            <div class="info-value">{{ $relawan->created_at->translatedFormat('d F Y, H:i') }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Diperbarui pada</div>
            <div class="info-value">{{ $relawan->updated_at->translatedFormat('d F Y, H:i') }}</div>
        </div>

    </div>


    <!-- BUTTON -->
    <div class="btn-row">
        <a href="/relawan/edit" class="btn-edit">Edit</a>
        <a href="#" class="btn-delete">Delete</a>
        <a href="{{ route('relawan.export.detail', $relawan->id) }}" class="btn-export">Export Akun</a>
        <a href="/relawan" class="btn-back">Kembali</a> 
    </div>

</div>

</body>
</html>
