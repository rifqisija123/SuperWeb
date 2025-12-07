<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Anggota Keluarga</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e5e9e4;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .page-container {
            width: 100%;
            max-width: 750px;
        }

        .form-card {
            width: 100%;
            background: #ffffff;
            padding: 32px 40px;
            border-radius: 25px;
            border: 1px solid #d9f2d3;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .form-title {
            font-size: 32px;
            font-weight: bold;
            color: #2d5e25ff;
            margin-bottom: 20px;
        }

        .subtitle {
            font-size: 14px;
            color: #7e9f79;
            margin-bottom: 25px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 30px;
            row-gap: 20px;
        }

        .full {
            grid-column: span 2;
        }

        label {
            font-weight: 600;
            color: #85c47b;
            margin-bottom: 6px;
            display: block;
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
            padding: 11px 14px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid #c9e6c5;
            background: #ffffff;
            outline: none;
            font-size: 14px;
            box-sizing: border-box;
            transition: 0.2s;
        }

        input:focus, select:focus {
            border-color: #8bc58a;
            box-shadow: 0 0 0 2px rgba(139, 197, 138, 0.2);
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
            font-size: 12px;
            margin-top: 4px;
        }

        /* Upload kamera */
        .upload-box {
            border: 2px dashed #b7d7b5;
            background: #f7fcf7;
            border-radius: 16px;
            padding: 26px;
            text-align: center;
            cursor: pointer;
            transition: .3s;
        }

        .upload-box:hover {
            background: #eef8ee;
            border-color: #8fbc8f;
        }

        .upload-icon {
            font-size: 30px;
            color: #88b687;
            margin-bottom: 8px;
        }

        .upload-text {
            font-size: 14px;
            color: #527c4c;
        }

        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 14px;
            object-fit: cover;
            display: none;
            margin-top: 14px;
            border: 1px solid #c7e6c1;
        }

        .form-buttons {
            margin-top: 25px;
            display: flex;
            gap: 12px;
        }

        .btn-primary {
            background: #85c47b;
            color: white;
            font-weight: bold;
            padding: 10px 22px;
            font-size: 15px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #6eab65;
        }

        .btn-secondary {
            background: transparent;
            color: #527c4c;
            border-radius: 10px;
            border: 1px solid #c9e6c5;
            padding: 10px 18px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-secondary:hover {
            background: #eef8ee;
        }

        /* List anggota - card */
        .list-title {
            font-size: 18px;
            font-weight: 600;
            color: #527c4c;
            margin-bottom: 16px;
        }

        .empty-text {
            font-size: 14px;
            color: #909090;
        }

        .anggota-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .anggota-card {
            display: flex;
            gap: 18px;
            padding: 16px 18px;
            background: #f7fcf7;
            border-radius: 14px;
            border: 1px solid #d4ecd0;
            align-items: center;
        }

        .anggota-photo {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #c7e6c1;
            background: #ffffff;
        }

        .anggota-info {
            flex: 1;
            font-size: 13px;
            color: #3f5f3d;
        }

        .anggota-info div {
            margin-bottom: 3px;
        }

        .anggota-name {
            font-weight: 700;
            font-size: 14px;
        }

        .anggota-actions {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .btn-small {
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #ffffff;
            border: 1px solid #c9e6c5;
            color: #527c4c;
        }

        .btn-edit:hover {
            background: #eef8ee;
        }

        .btn-delete {
            background: #ffecec;
            color: #d9534f;
            border: 1px solid #f5b5b3;
        }

        .btn-delete:hover {
            background: #ffdede;
        }

        @media (max-width: 720px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
            .full {
                grid-column: span 1;
            }
            .anggota-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .anggota-actions {
                flex-direction: row;
            }
        }
    </style>
</head>

<body>

<div class="page-container">

    <!-- FORM INPUT ANGGOTA -->
    <div class="form-card">
        <div class="form-title">Form Anggota Keluarga</div>
        <div class="subtitle">
            Tambahkan anggota keluarga yang memiliki KTP. Setelah selesai, lanjut ke form kuisioner.
        </div>

        <form id="anggotaForm">

            <div class="grid-2">

                <!-- Nama -->
                <div class="full">
                    <label>Nama</label>
                    <div class="input-group">
                        <input type="text" id="nama" required>
                        <span class="error-icon">!</span>
                        <small class="error-text">Nama wajib diisi</small>
                    </div>
                </div>

                <!-- NIK -->
                <div>
                    <label>NIK</label>
                    <div class="input-group">
                        <input type="text" id="nik" minlength="16" maxlength="16" pattern="[0-9]+" required>
                        <span class="error-icon">!</span>
                        <small class="error-text">NIK harus 16 digit angka</small>
                    </div>
                </div>

                <!-- Umur -->
                <div>
                    <label>Umur</label>
                    <div class="input-group">
                        <input type="number" id="umur" min="0" required>
                        <span class="error-icon">!</span>
                        <small class="error-text">Umur wajib diisi</small>
                    </div>
                </div>

                <!-- Pekerjaan -->
                <div>
                    <label>Pekerjaan</label>
                    <div class="input-group">
                        <input type="text" id="pekerjaan" required>
                        <span class="error-icon">!</span>
                        <small class="error-text">Pekerjaan wajib diisi</small>
                    </div>
                </div>

                <!-- Penghasilan -->
                <div>
                    <label>Penghasilan</label>
                        <div class ="input-group">
                            <input type="number" id="penghasilan" required>
                            <span class="error-icon">!</span>
                            <small class="error-text">Penghasilan wajib diisi</small>
                        </div>
                </div>

                <!-- Hubungan -->
                <div>
                    <label>Hubungan dalam Keluarga</label>
                    <div class="select-wrapper">
                    <select id="hubungan" required>
                        <option value="">Pilih Hubungan</option>
                        <option>Ayah</option>
                        <option>Ibu</option>
                        <option>Anak</option>
                        <option>Lainnya</option>
                    </select>
                    </div>
                </div>

                <!-- Foto KTP -->
                <div class="full">
                    <label>Foto KTP Anggota</label>
                    <div class="upload-box" onclick="document.getElementById('foto_ktp').click()">
                        <div class="upload-icon">📷</div>
                        <div class="upload-text">Klik untuk mengambil foto KTP</div>
                    </div>

                    <input type="file"
                           id="foto_ktp"
                           accept="image/*"
                           capture="environment"
                           style="display:none;">

                    <img id="preview_ktp" class="photo-preview">
                </div>

            </div>

            <div class="form-buttons">
                <button type="button" class="btn-primary" id="btnTambah">
                    Tambah Anggota
                </button>
                <button type="button" class="btn-secondary" onclick="alert('Nanti diarahkan ke form kuisioner 👀')">
                    Selesai & Lanjut ke Kuisioner
                </button>
            </div>
        </form>
    </div>

    <!-- LIST ANGGOTA -->
    <div class="form-card">
        <div class="list-title">Daftar Anggota Keluarga</div>
        <div id="emptyState" class="empty-text">
            Belum ada anggota keluarga yang ditambahkan.
        </div>
        <div class="anggota-list" id="anggotaList"></div>
    </div>

</div>

<script>
    // ------- PREVIEW FOTO KTP -------
    const fotoInput = document.getElementById("foto_ktp");
    const previewKtp = document.getElementById("preview_ktp");

    fotoInput.addEventListener("change", function () {
        if (this.files && this.files[0]) {
            previewKtp.src = URL.createObjectURL(this.files[0]);
            previewKtp.style.display = "block";
        }
    });

    // ------- VALIDASI INPUT (sama style dengan form lain) -------
    document.querySelectorAll(".input-group input").forEach((field) => {
        const group = field.parentElement;
        const icon = group.querySelector(".error-icon");
        const text = group.querySelector(".error-text");

        function validate() {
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

    // ------- DATA ANGGOTA (di memory) -------
    let anggotaList = [];
    let editingIndex = null;

    const namaEl = document.getElementById("nama");
    const nikEl = document.getElementById("nik");
    const umurEl = document.getElementById("umur");
    const penghasilanEl = document.getElementById("penghasilan");
    const pekerjaanEl = document.getElementById("pekerjaan");
    const hubunganEl = document.getElementById("hubungan");
    const btnTambah = document.getElementById("btnTambah");
    const listContainer = document.getElementById("anggotaList");
    const emptyState = document.getElementById("emptyState");

    btnTambah.addEventListener("click", function () {
        // cek validasi HTML standar
        if (!namaEl.value || !nikEl.checkValidity() || !umurEl.value || !pekerjaanEl.value) {
            alert("Lengkapi data anggota terlebih dahulu.");
            return;
        }

        // ambil data
        const data = {
            nama: namaEl.value,
            nik: nikEl.value,
            umur: umurEl.value,
            penghasilan: penghasilanEl.value,
            pekerjaan: pekerjaanEl.value,
            hubungan: hubunganEl.value,
            fotoUrl: previewKtp.src || ""   
        };

        if (editingIndex === null) {
            // tambah baru
            anggotaList.push(data);
        } else {
            // update data
            anggotaList[editingIndex] = data;
            editingIndex = null;
            btnTambah.textContent = "Tambah Anggota";
        }

        // reset form
        document.getElementById("anggotaForm").reset();
        previewKtp.style.display = "none";
        previewKtp.src = "";
        fotoInput.value = "";

        // render ulang
        renderAnggota();
    });

    function renderAnggota() {
        listContainer.innerHTML = "";

        if (anggotaList.length === 0) {
            emptyState.style.display = "block";
            return;
        } else {
            emptyState.style.display = "none";
        }

        anggotaList.forEach((item, index) => {
            const card = document.createElement("div");
            card.className = "anggota-card";

            const img = document.createElement("img");
            img.className = "anggota-photo";
            img.src = item.fotoUrl || "https://via.placeholder.com/80x80?text=KTP";
            card.appendChild(img);

            const info = document.createElement("div");
            info.className = "anggota-info";
            info.innerHTML = `
                <div class="anggota-name">${item.nama}</div>
                <div>NIK: ${item.nik}</div>
                <div>Umur: ${item.umur} tahun</div>
                <div>Pekerjaan: ${item.pekerjaan}</div>
                <div>Penghasilan: ${item.penghasilan || "-"}</div>
                <div>Hubungan: ${item.hubungan || "-"}</div>
            `;
            card.appendChild(info);

            const actions = document.createElement("div");
            actions.className = "anggota-actions";

            const btnE = document.createElement("button");
            btnE.textContent = "Edit";
            btnE.className = "btn-small btn-edit";
            btnE.onclick = () => editAnggota(index);

            const btnD = document.createElement("button");
            btnD.textContent = "Hapus";
            btnD.className = "btn-small btn-delete";
            btnD.onclick = () => deleteAnggota(index);

            actions.appendChild(btnE);
            actions.appendChild(btnD);
            card.appendChild(actions);

            listContainer.appendChild(card);
        });
    }

    function editAnggota(index) {
        const item = anggotaList[index];
        editingIndex = index;

        namaEl.value = item.nama;
        nikEl.value = item.nik;
        umurEl.value = item.umur;
        penghasilanEl.value = item.penghasilan;
        pekerjaanEl.value = item.pekerjaan;
        hubunganEl.value = item.hubungan;

        if (item.fotoUrl) {
            previewKtp.src = item.fotoUrl;
            previewKtp.style.display = "block";
        } else {
            previewKtp.style.display = "none";
        }

        btnTambah.textContent = "Simpan Perubahan";
    }

    function deleteAnggota(index) {
        if (!confirm("Hapus anggota ini?")) return;
        anggotaList.splice(index, 1);
        renderAnggota();
    }
</script>

</body>
</html>
