// API Wilayah Indonesia
const provinsiSelect = document.getElementById('provinsi');
const kotaSelect     = document.getElementById('kota');
const kecSelect      = document.getElementById('kecamatan');
const kelSelect      = document.getElementById('kelurahan');

provinsiSelect.addEventListener("change", function() {
    let id = this.value;

    kotaSelect.innerHTML = `<option value="">Memuat...</option>`;
    kecSelect.innerHTML = `<option value="">Pilih Kecamatan</option>`;
    kelSelect.innerHTML = `<option value="">Pilih Kelurahan</option>`;

    fetch(`/api/wilayah/cities/${id}`)
        .then(res => res.json())
        .then(data => {
            kotaSelect.innerHTML = `<option value="">Pilih Kota/Kabupaten</option>`;
            data.forEach(c => {
                kotaSelect.innerHTML += `<option value="${c.id}">${c.nama}</option>`;
            });
        });
});

kotaSelect.addEventListener("change", function() {
    let id = this.value;

    kecSelect.innerHTML = `<option value="">Memuat...</option>`;
    kelSelect.innerHTML = `<option value="">Pilih Kelurahan</option>`;

    fetch(`/api/wilayah/districts/${id}`)
        .then(res => res.json())
        .then(data => {
            kecSelect.innerHTML = `<option value="">Pilih Kecamatan</option>`;
            data.forEach(k => {
                kecSelect.innerHTML += `<option value="${k.id}">${k.nama}</option>`;
            });
        });
});

kecSelect.addEventListener("change", function() {
    let id = this.value;

    kelSelect.innerHTML = `<option value="">Memuat...</option>`;

    fetch(`/api/wilayah/villages/${id}`)
        .then(res => res.json())
        .then(data => {
            kelSelect.innerHTML = `<option value="">Pilih Kelurahan</option>`;
            data.forEach(v => {
                kelSelect.innerHTML += `<option value="${v.id}">${v.nama}</option>`;
            });
        });
});

window.addEventListener("load", function() {
    let jakartaID = provinsiSelect.value;
    if (jakartaID) {
        fetch(`/api/wilayah/cities/${jakartaID}`)
            .then(res => res.json())
            .then(data => {
                kotaSelect.innerHTML = `<option value="">Pilih Kota/Kabupaten</option>`;
                data.forEach(c => {
                    kotaSelect.innerHTML += `<option value="${c.id}">${c.nama}</option>`;
                });
            });
    }
});