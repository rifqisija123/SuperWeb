<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Keluarga</title>

    <style>
        /* ==== PAGE WRAPPER ==== */
        body.keluarga-page {
            font-family: Arial, sans-serif;
            background: #e5e9e4;
            margin: 0;
            padding: 50px;
            display: flex;
            justify-content: center;
            min-height: 50vh;
            box-sizing: border-box;
        }

        /* ==== FORM CONTAINER ==== */
        .form-card {
            width: 100%;
            max-width: 750px;
            background: #ffffff;
            padding: 32px 40px;
            border-radius: 25px;
            border: 1px solid #d9f2d3;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #2d5e25;
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            font-weight: 600;
            font-size: 17px;
            color: #85c47b;
            margin-bottom: 6px;
            display: block;
        }

        .input-group {
            margin-bottom: 20px;
        }

        /* ===== INPUT & TEXTAREA STYLE ===== */
        input, textarea {
            width: 100%;
            padding: 15px 14px;
            border: 1px solid #c9e6c5;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
            background: #ffffff;
        }

        input:focus, textarea:focus {
            border-color: #8bc58a;
            box-shadow: 0 0 4px rgba(130,190,123,.4);
        }

        textarea {
            resize: none;
            height: 70px;
        }

        /* ===== FIX PLACEHOLDER ===== */
        input::placeholder,
        textarea::placeholder {
            
            font-family: Arial, sans-serif;
            color: #6b766b;
            font-size: 15px;
            opacity: 1;
        }

        /* ===== BUTTONS ===== */
        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 14px;
        }

        .btn-primary {
            background: #85c47b;
            color: white;
            padding: 12px 26px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            border: none;
            font-weight: bold;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #6eab65;
        }

        .btn-secondary {
            background: #dcdcdc;
            padding: 12px 26px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            color: #555;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
        }

        .btn-secondary:hover {
            background: #c4c4c4;
        }
    </style>

</head>
<body class="keluarga-page">

<div class="form-card">

    <div class="title">Data Keluarga</div>

    <form action="#" method="POST">

        <!-- HIDDEN kunjungan_id -->
        <input type="hidden" name="kunjungan_id" value="1">

        <!-- Jumlah Anggota -->
        <div class="input-group">
            <label>Jumlah Anggota Memiliki KTP</label>
            <input 
                type="number" 
                name="jumlah" 
                min="1" 
                required 
                placeholder="Masukkan jumlah anggota"
            >
        </div>

        <!-- Alamat Keluarga -->
        <div class="input-group">
            <label>Alamat Keluarga</label>
            <textarea 
                name="alamat" 
                required 
                placeholder="Masukkan alamat lengkap keluarga"
            ></textarea>
        </div>

        <div class="buttons">
            <button class="btn-primary" type="submit">Simpan & Lanjut</button>
            <a href="/kunjungan/create" class="btn-secondary">Kembali</a>
        </div>

    </form>
</div>

</body>
</html>
