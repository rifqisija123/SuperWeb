<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Relawan</title>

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
            color: #85c47b;
            margin-bottom: 6px;
            display: block;
        }

        .full {
            grid-column: span 2;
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

        select {
            padding: 12px 40px 12px 14px; /* supaya dropdown arrow tidak mepet */
        }

        input.valid, select.valid {
            border-color: #8bc58a !important;
        }

        input.invalid, select.invalid {
            border-color: #ff6b6b !important;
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
            color: #2f4f2f;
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
    </style>

</head>

<body>

<div class="form-card">
    <div class="form-title">Edit Relawan</div>

    <form action="" method="POST">
        @csrf
        @method('PUT')

        <div class="grid-2">

        

        <!-- Nama -->
            <div>
                <label>Nama</label>
                <div class="input-group">
                    <input type="text" name="nama" placeholder="Masukkan Nama"
                           value="#"
                           required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Nama tidak boleh kosong</small>
                </div>
            </div>
                
        <!-- NIK -->
            <div>
                <label>NIK</label>
                <div class="input-group">
                    <input type="text" name="nik" placeholder="Masukkan NIK"
                           value="#"
                           required minlength="16" maxlength="16" pattern="[0-9]+">
                    <span class="error-icon">!</span>
                    <small class="error-text">NIK harus 16 digit angka</small>
                </div>
            </div>

            <!-- Alamat -->
            <div class="full">
                <label>Alamat</label>
                <div class="input-group">
                    <input type="text" name="alamat" placeholder="Masukkan alamat lengkap"
                           value="#"
                           required>
                    <span class="error-icon">!</span>
                    <small class="error-text">Alamat harus diisi</small>
                </div>
            </div>

            <!-- Provinsi -->
            <div>
                <label>Provinsi</label>
                <div class="select-wrapper">
                    <select name="provinsi" required>
                        <option value="">Pilih Provinsi</option>
                        <!-- LOOP PROVINSI -->
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih provinsi</small>
                </div>
            </div>

            <!-- Kota -->
            <div>
                <label>Kota / Kabupaten</label>
                <div class="select-wrapper">
                    <select name="kota" required>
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
                    <select name="kecamatan" required>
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
                    <select name="village_id" required>
                        <option value="">Pilih Kelurahan</option>
                    </select>
                    <span class="error-icon">!</span>
                    <small class="error-text">Pilih kelurahan</small>
                </div>
            </div>

            <!-- No HP -->
            <div class="full">
                <label>No HP</label>
                <div class="input-group">
                    <input type="text" name="no_hp" placeholder="08xxxxxxxx"
                           value="#"
                           required minlength="10" maxlength="13" pattern="[0-9]+">
                    <span class="error-icon">!</span>
                    <small class="error-text">Nomor HP harus 10–13 digit</small>
                </div>
            </div>


        </div>

        <div class="form-buttons">
            <button type="submit" class="btn-save">Update</button>
            <a href="/relawan/detail/1" class="btn-cancel">Batal</a>
        </div>

    </form>
</div>


<!-- JS VALIDATION (sama seperti create koordinator/relawan) -->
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
</script>

</body>
</html>
