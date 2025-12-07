<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Kunjungan Warga</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e5e9e4;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .form-card {
            width: 100%;
            max-width: 750px;
            background: #ffffff;
            padding: 40px;
            border-radius: 25px;
            border: 1px solid #d9f2d3;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .form-title {
            font-size: 32px;
            font-weight: bold;
            color: #2d5e25ff;
            margin-bottom: 25px;
            text-align: center;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 35px;
            row-gap: 25px;
        }

        label {
            font-weight: 600;
            font-size: 17px;
            color: #85c47b;
            margin-bottom: 6px;
            display: block;
        }

        .full {
            grid-column: span 2;
        }

        .select-wrapper {
            position: relative;
            width: 100%;
        }

        /* HIDE DEFAULT ARROW */
        .select-wrapper select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        /* CUSTOM SELECT */
        .select-wrapper select {
            width: 100%;
            padding: 12px 14px;
            padding-right: 40px;
            border: 1px solid #c9e6c5;
            border-radius: 10px;
            background: #ffffff;
            font-size: 15px;
            color: #747474ff;
            cursor: pointer;
            transition: 0.2s;
        }

        .select-wrapper select:hover {
            background: #f6fbf6;
        }

        .select-wrapper select:focus {
            border-color: #8bc58a;
            box-shadow: 0 0 4px rgba(130,190,123,.4);
            outline: none;
        }

        /* CUSTOM DROPDOWN ICON */
        .select-wrapper::after {
            content: "▾"; 
            font-size: 16px;
            color: #527c4c;
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .input-group {
            position: relative;
            width: 100%;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            height: 46px;
            border-radius: 10px;
            border: 1px solid #c9e6c5;
            background: #ffffff;
            outline: none;
            font-size: 15px;
            box-sizing: border-box;
            transition: 0.2s;
        }

        input.valid, select.valid {
            border-color: #8bc58a !important;
        }

        input.invalid, select.invalid {
            border-color: #ff6b6b !important;
        }

        .error-icon {
            display: none;
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-100%);
            width: 18px;
            height: 18px;
            border: 2px solid #ff6b6b;
            color: #ff6b6b;
            background: transparent;
            font-size: 12px;
            border-radius: 50%;
            text-align: center;
            line-height: 17px;
            font-weight: bold;
        }

        .error-text {
            display: none;
            color: #ff6b6b;
            font-size: 13px;
            margin-top: 5px;
        }

        /* UPLOAD CAMERA UI */
        .upload-box {
            border: 2px dashed #b7d7b5;
            background: #f7fcf7;
            border-radius: 16px;
            padding: 35px;
            text-align: center;
            cursor: pointer;
            transition: .3s;
        }

        .upload-box:hover {
            background: #eef8ee;
            border-color: #8fbc8f;
        }

        .upload-icon {
            font-size: 40px;
            color: #88b687;
            margin-bottom: 10px;
        }

        .upload-text {
            font-size: 15px;
            color: #527c4c;
        }

        .photo-preview {
            width: 180px;
            height: 180px;
            border-radius: 14px;
            object-fit: cover;
            display: none;
            margin-top: 20px;
            border: 1px solid #c7e6c1;
        }

        .form-buttons {
            margin-top: 35px;
            display: flex;
            gap: 15px;
        }

        .btn-save {
            background: #85c47b;
            color: white;
            font-weight: bold;
            padding: 12px 30px;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #6eab65;
        }
        
        @media (max-width: 700px) {
            .grid-2 { grid-template-columns: 1fr; }
            .full { grid-column: span 1; }
        }
    </style>
</head>

<body>

<div class="form-card">
    <div class="form-title">Input Kunjungan Warga</div>

    <form action="#" method="POST" enctype="multipart/form-data">

        <div class="grid-2">

            <!-- RELAWAN -->
            <div class="full">
                <label>Relawan ID</label>
                <div class="input-group">
                    <input type="text" name="relawan_id" required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Wajib diisi</small>
                </div>
            </div>

            <!-- FOTO KUNJUNGAN (KAMERA) -->
            <div class="full">
                <label>Foto Kunjungan</label>

                <div class="upload-box" onclick="document.getElementById('foto_kunjungan').click()">
                    <div class="upload-icon">📷</div>
                    <div class="upload-text">Klik untuk mengambil foto</div>
                </div>

                <input type="file"
                       id="foto_kunjungan"
                       name="foto_kunjungan"
                       accept="image/*"
                       capture="environment"
                       style="display:none;"
                       required>

                <img id="preview_kunjungan" class="photo-preview">
            </div>

            <!-- GPS -->
            <div>
                <label>Latitude</label>
                <input type="text" name="latitude" id="latitude" readonly required>
            </div>

            <div>
                <label>Longitude</label>
                <input type="text" name="longitude" id="longitude" readonly required>
            </div>

            <!-- NAMA KEPALA -->
            <div class="full">
                <label>Nama Kepala Keluarga</label>
                <div class="input-group">
                    <input type="text" name="nama" required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Nama wajib diisi</small>
                </div>
            </div>

            <!-- NIK -->
            <div class="full">
                <label>NIK</label>
                <div class="input-group">
                    <input type="text" name="nik" minlength="16" maxlength="16" pattern="[0-9]+" required>
                    <span class="error-icon">!</span>
                    <small class="error-text">NIK harus 16 digit angka</small>
                </div>
            </div>

            <!-- UMUR -->
            <div>
                <label>Umur</label>
                <div class="input-group">
                    <input type="number" name="umur" required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Umur wajib diisi</small>
                </div>
            </div>

            <!-- PENDIDIKAN -->
            <div>
                <label>Pendidikan</label>
                <div class ="select-wrapper">
                <select name="pendidikan" required>
                    <option value="">Pilih Pendidikan</option>
                    <option>SD</option>
                    <option>SMP</option>
                    <option>SMA/SMK</option>
                    <option>D3</option>
                    <option>S1</option>
                    <option>S2+</option>
                </select>
                </div>
            </div>

            <!-- PEKERJAAN -->
            <div>
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" required>
            </div>

            <!-- PENGHASILAN -->
            <div>
                <label>Penghasilan</label>
                <div class ="input-group">
                <input type="number" name="penghasilan" required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Penghasilan wajib diisi</small>
                </div>
            </div>

            <!-- FOTO KTP -->
            <div class="full">
                <label>Foto KTP</label>

                <div class="upload-box" onclick="document.getElementById('foto_ktp').click()">
                    <div class="upload-icon">📷</div>
                    <div class="upload-text">Klik untuk mengambil foto KTP</div>
                </div>

                <input type="file"
                       id="foto_ktp"
                       name="foto_ktp"
                       accept="image/*"
                       capture="environment"
                       style="display:none;"
                       required>

                <img id="preview_ktp" class="photo-preview">
            </div>

            <!-- WILAYAH -->
            <div>
                <label>Provinsi</label>
                <div class="select-wrapper">
                    <select name="provinsi" id="provinsi" disabled>
                        @foreach($provinces as $p)
                            <option value="{{ $p->id }}" {{ $p->nama == 'DKI JAKARTA' ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih provinsi</small>
                </div>
            </div>

            <div>
                <label>Kota / Kabupaten</label>
                <div class ="select-wrapper">
                    <select name="kota" id="kota" required>
                        <option value="">Pilih Kota/Kabupaten</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kota/kabupaten</small>
                </div>
            </div>

            <div>
                <label>Kecamatan</label>
                    <div class ="select-wrapper">
                    <select name="kecamatan" id="kecamatan" required>
                        <option value="">Pilih Kecamatan</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kecamatan</small>
                </div>
            </div>

            <div>
                <label>Kelurahan</label>
                    <div class ="select-wrapper">
                    <select name="kelurahan" id="kelurahan" required>
                        <option value="">Pilih Kelurahan</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kecamatan</small>
                </div>
            </div>

        </div>

        <div class="form-buttons">
            <button type="submit" class="btn-save">Simpan & Lanjut</button>
        </div>

    </form>
</div>

<script>
/* PREVIEW FOTO */
document.getElementById("foto_kunjungan").addEventListener("change", function(){
    const img = document.getElementById("preview_kunjungan");
    img.src = URL.createObjectURL(this.files[0]);
    img.style.display = "block";
});

document.getElementById("foto_ktp").addEventListener("change", function(){
    const img = document.getElementById("preview_ktp");
    img.src = URL.createObjectURL(this.files[0]);
    img.style.display = "block";
});

/* GPS AUTO */
navigator.geolocation.getCurrentPosition((pos) => {
    document.getElementById("latitude").value = pos.coords.latitude;
    document.getElementById("longitude").value = pos.coords.longitude;
});

/* VALIDASI */
document.querySelectorAll(".input-group input, .input-group select").forEach((field) => {
    const group = field.parentElement;
    const icon = group.querySelector(".error-icon");
    const text = group.querySelector(".error-text");

    function validate(){
        if (field.value === "") {
            field.classList.remove("valid", "invalid");
            icon.style.display = "none";
            text.style.display = "none";
            return;
        }

        if (field.checkValidity()) {
            field.classList.add("valid");
            field.classList.remove("invalid");
            icon.style.display = "none";
            text.style.display = "none";
        } else {
            field.classList.add("invalid");
            field.classList.remove("valid");
            icon.style.display = "block";
            text.style.display = "block";
        }
    }

    field.addEventListener("input", validate);
    field.addEventListener("blur", validate);
});
</script>
<script src="{{ asset('js/wilayah.js') }}"></script>
</body>
</html>
