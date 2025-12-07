<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Koordinator</title>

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

        .form-buttons {
            margin-top: 35px;
            display: flex;
            gap: 15px;
            align-items: center;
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
            transition: 0.2s;
        }

        .btn-save:hover {
            background: #6eab65;
        }

        .btn-cancel {
            font-size: 16px;
            color: rgba(141, 141, 141, 1);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
        }

        .btn-cancel:hover {
            color: rgba(86, 86, 86, 1);
        }

        @media (max-width: 700px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>

<div class="form-card">
    <div class="form-title">Input Koordinator</div>

    <form action="{{ route('koordinator.store') }}" method="POST">
        @csrf

        <div class="grid-2">

            <!-- Nama -->
            <div class="full">
                <label>Nama</label>
                <div class="input-group">
                    <input type="text" name="nama" placeholder="Masukkan Nama" value="{{ old('nama') }}" required>
                    <span class="error-icon" style="{{ $errors->has('nama') ? 'display:block;' : '' }}">!</span>
                    <small class="error-text" style="{{ $errors->has('nama') ? 'display:block;' : '' }}">{{ $errors->first('nama') }}</small>
                </div>
            </div>
            
            <!-- NIK -->
            <div class="full">
                <label>NIK</label>
                <div class="input-group">
                    <input type="text" name="nik" placeholder="Masukkan NIK"
                        required minlength="16" maxlength="16" pattern="[0-9]+" value="{{ old('nik') }}">
                    <span class="error-icon" style="{{ $errors->has('nik') ? 'display:block;' : '' }}">!</span>
                    <small class="error-text" style="{{ $errors->has('nik') ? 'display:block;' : '' }}">{{ $errors->first('nik') ?: 'NIK harus 16 digit angka' }}</small>
                </div>
            </div>

            <!-- No HP -->
            <div>
                <label>No HP</label>
                <div class="input-group">
                    <input type="text" name="no_hp" placeholder="Cth: 08123456789 atau 0211234567"
                            required minlength="10" maxlength="13"pattern="0[0-9]{9,12}" value="{{ old('no_hp') }}">
                    <span class="error-icon">!</span>
                    <small class="error-text">Nomor harus dimulai dengan 0 dan berisi 10–13 digit angka.</small>
                </div>
            </div>

            <!-- TPS -->
            <div>
                <label>TPS</label>
                <div class="input-group">
                    <input type="text" name="tps" placeholder="Cth: 001"
                        required minlength="3" maxlength="3" pattern="[0-9]{3}" value="{{ old('tps') }}">
                    <span class="error-icon">!</span>
                    <small class="error-text">Nomor TPS harus 3 digit</small>
                </div>  
            </div>

            <!-- Alamat -->
            <div class="full">
                <label>Alamat</label>
                <div class="input-group">
                    <input type="text" name="alamat" placeholder="Masukkan alamat lengkap" value="{{ old('alamat') }}" required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Alamat harus diisi</small>
                </div>
            </div>
            
            <!-- Provinsi -->
            <div>
                <label>Provinsi</label>
                <div class="select-wrapper">
                    <select name="province_id" id="provinsi" required>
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

            <!-- Kota -->
            <div>
                <label>Kota / Kabupaten</label>
                <div class="select-wrapper">
                    <select name="city_id" id="kota" value="{{ old('city_id') }}" required>
                        <option value="">Pilih Kota/Kabupaten</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kota/kabupaten</small>
                </div>
            </div>

            <!-- Kecamatan -->
            <div>
                <label>Kecamatan</label>
                <div class="select-wrapper">
                    <select name="district_id" id="kecamatan" value="{{ old('district_id') }}" required>
                        <option value="">Pilih Kecamatan</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kecamatan</small>
                </div>
            </div>

            <!-- Kelurahan -->
            <div>
                <label>Kelurahan</label>
                <div class="select-wrapper">
                    <select name="village_id" id="kelurahan" value="{{ old('village_id') }}" required>
                        <option value="">Pilih Kelurahan</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kelurahan</small>
                </div>
            </div>

        </div>

        <div class="form-buttons">
            <button type="submit" class="btn-save">Simpan</button>
            <a href="/koordinator" class="btn-cancel">Batal</a>
        </div>

    </form>
</div>

<script>
document.querySelectorAll(".input-group input, .input-group select").forEach((field) => {

    const group = field.parentElement;
    const errorIcon = group.querySelector(".error-icon");
    const errorText = group.querySelector(".error-text");

    function validate() {

        if (field.value === "") {
            field.classList.remove("valid", "invalid");
            errorIcon.style.display = "none";
            errorText.style.display = "none";
            return;
        }

        if (field.checkValidity()) {
            field.classList.add("valid");
            field.classList.remove("invalid");
            errorIcon.style.display = "none";
            errorText.style.display = "none";
        } else {
            field.classList.add("invalid");
            field.classList.remove("valid");
            errorIcon.style.display = "block";
            errorText.style.display = "block";
        }
    }

    field.addEventListener("input", validate);
    field.addEventListener("blur", validate);
});

document.querySelector("input[name='tps']").addEventListener("input", function (e) {
        this.value = this.value.replace(/[^0-9]/g, ""); // hapus semua selain angka
    });
    
</script>
<script src="{{ asset('js/wilayah.js') }}"></script>
</body>
</html>
