@extends('layouts.main')

@section('content')
    <style>
        .select-custom {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg width='10' height='6' viewBox='0 0 10 6' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%2360A06A' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px;
        }
    </style>

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-semibold text-[#2f4f2f]">Data Koordinator</h1>

        <div class="flex items-center gap-4">
            <button id="btnImport"
                class="bg-[#69a86d] hover:bg-[#5a935e] text-white px-5 py-2.5 rounded-full shadow-sm transition font-medium">
                Import Data Koordinator
            </button>

            <a href="/koordinator/create"
                class="flex items-center gap-2 bg-[#69a86d] hover:bg-[#5a935e] text-white px-5 py-2.5 rounded-full shadow-sm transition font-medium">
                <span>Tambah Koordinator</span>
                <span class="flex items-center justify-center w-6 h-6 text-lg font-bold">+</span>
            </a>
        </div>
    </div>

    <div class="p-3 rounded-xl flex items-end gap-3 overflow-x-auto">

        <!-- NIK -->
        <div class="flex flex-col">
            <label class="p-2 text-sm font-medium text-gray-700">NIK</label>
            <input type="text" placeholder="Cari NIK..."
                class="border border-[#69a86d] rounded-full px-6 py-2.5 w-48 
           focus:outline-none focus:ring-2 focus:ring-[#69a86d]"
                minlength="16" maxlength="16" pattern="[0-9]+">
        </div>

        <!-- Kota -->
        <div class="flex flex-col">
            <label class="p-2 text-sm font-medium text-gray-700">Kota</label>
            <select
                class="select-custom border border-[#69a86d] rounded-full px-4 py-2.5 w-60   
           focus:outline-none focus:ring-2 focus:ring-[#69a86d]"
                id="kota" name="city_id">
                <option value="">Pilih Kota/Kabupaten</option>
            </select>
        </div>

        <!-- Kecamatan -->
        <div class="flex flex-col">
            <label class="p-2 text-sm font-medium text-gray-700">Kecamatan</label>
            <select
                class="select-custom border border-[#69a86d] rounded-full px-4 py-2.5 w-60 
           focus:outline-none focus:ring-2 focus:ring-[#69a86d]"
                id="kecamatan" name="district_id">
                <option value="">Pilih Kecamatan</option>
            </select>
        </div>

        <!-- Kelurahan -->
        <div class="flex flex-col">
            <label class="p-2 text-sm font-medium text-gray-700">Kelurahan</label>
            <select
                class="select-custom border border-[#69a86d] rounded-full px-4 py-2.5 w-60 
           focus:outline-none focus:ring-2 focus:ring-[#69a86d]"
                id="kelurahan" name="village_id">
                <option value="">Pilih Kelurahan</option>
            </select>
        </div>

        <!-- TPS -->
        <div class="flex flex-col">
            <label class="p-2 text-sm font-medium text-gray-700">TPS</label>
            <input type="text" placeholder="Cari TPS..."
                class="border border-[#69a86d] rounded-full px-6 py-2.5 w-48 
        focus:outline-none focus:ring-2 focus:ring-[#69a86d]"
                minlength="3" maxlength="3" pattern="[0-9]{3}">
        </div>

        <!-- BUTTON -->
        <button
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-full shadow font-medium whitespace-nowrap">
            Terapkan Filter
        </button>

        @if ($koordinators->count() > 0)
            {{-- Menggunakan tag 'a' agar link berfungsi semestinya, diberi style button --}}
            <a href="{{ route('koordinator.export.akun') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-full shadow font-medium whitespace-nowrap">
                Export Akun
            </a>
        @else
            {{-- Button disabled tanpa link --}}
            <button type="button"
                class="bg-blue-600 text-white px-5 py-2.5 rounded-full shadow font-medium whitespace-nowrap cursor-not-allowed"
                disabled>
                Export Akun
            </button>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-[#e3f0e2] overflow-hidden">

        <!-- HEADER TABLE -->
        <table class="w-full">
            <thead class="bg-[#f5faf5] text-[#355e34] text-md border-b">
                <tr>
                    <th class="py-4 px-4 text-left font-semibold">Nama</th>
                    <th class="text-left font-semibold">NIK</th>
                    <th class="text-left font-semibold">Wilayah</th>
                    <th class="text-left font-semibold">No. HP</th>
                    <th class="text-left font-semibold">TPS</th>
                    <th class="text-left font-semibold">Status</th>
                    <th class="text-left font-semibold">Aksi</th>
                </tr>
            </thead>

            <!-- ISI TABLE -->
            <tbody class="divide-y divide-[#edf6ec] text-[#3c3c3c]">
                @foreach ($koordinators as $k)
                    <tr class="hover:bg-[#f9fdf9] transition">
                        <td class="py-4 px-4">{{ $k->nama }}</td>
                        <td>{{ $k->nik }}</td>
                        <td>{{ $k->village->nama ?? '-' }}</td>
                        <td>{{ $k->no_hp }}</td>
                        <td>{{ $k->tps }}</td>
                        <td>
                            @if ($k->status === 'active')
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="/koordinator/detail/{{ $k->id }}"
                                class="px-3 py-1.5 border border-[#3b82f6] text-[#3b82f6] 
                                rounded-lg text-sm hover:bg-[#3b82f6] hover:text-white 
                                transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    <!-- IMPORT MODAL -->
    <div id="importModal" class="hidden fixed inset-0 bg-black bg-opacity-40 z-50 flex items-center justify-center">

        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl p-8 relative space-y-4">

            <!-- Close button -->
            <button onclick="closeImportModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">
                &times;
            </button>

            <!-- TITLE -->
            <h2 class="text-3xl font-semibold text-[#2f4f2f] mb-3">
                Import Data Koordinator
            </h2>

            <!-- PENJELASAN -->
            <p class="text-md text-gray-600 leading-relaxed mb-4">
                Sebelum mengimport data, silakan:
                <br>1. Download template Excel terlebih dahulu
                <br>2. Isi data koordinator sesuai format kolom yang tersedia
                <br>3. Upload file yang sudah diisi, lalu klik tombol <b>Import</b>
            </p>

            <!-- BUTTON DOWNLOAD TEMPLATE -->
            <a href="{{ asset('template/Template_Koordinator.xlsx') }}"
                class="block w-full text-center border-2 border-blue-600 text-blue-600 
                    py-2.5 rounded-full font-semibold transition hover:bg-blue-600 hover:text-white mb-5">
                Download Template Excel
            </a>

            <!-- FORM IMPORT -->
            <form action="{{ route('koordinator.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="block mb-2 font-medium text-gray-700">
                    Upload File Excel
                </label>

                <input type="file" name="file" required accept=".xlsx,.xls"
                    class="border border-[#69a86d] rounded-xl px-4 py-2 w-full mb-4
                       focus:outline-none focus:ring-2 focus:ring-[#69a86d]">

                <button type="submit"
                    class="w-full bg-[#69a86d] hover:bg-[#5a935e] text-white py-2.5 rounded-full 
                       transition font-semibold">
                    Import Data
                </button>
            </form>

        </div>

    </div>


    <script>
        document.getElementById("btnImport").addEventListener("click", function() {
            document.getElementById("importModal").classList.remove("hidden");
        });

        function closeImportModal() {
            document.getElementById("importModal").classList.add("hidden");
        }

        const PROVINSI_JAKARTA = 31;

        fetch(`/api/wilayah/cities/${PROVINSI_JAKARTA}`)
            .then(res => res.json())
            .then(data => {
                let kotaSelect = document.getElementById("kota");
                kotaSelect.innerHTML = `<option value="">Pilih Kota/Kabupaten</option>`;

                data.forEach(city => {
                    kotaSelect.innerHTML += `<option value="${city.id}">${city.nama}</option>`;
                });
            });

        document.getElementById("kota").addEventListener("change", function() {
            let cityID = this.value;

            fetch(`/api/wilayah/districts/${cityID}`)
                .then(res => res.json())
                .then(data => {
                    let kec = document.getElementById("kecamatan");
                    kec.innerHTML = `<option value="">Pilih Kecamatan</option>`;

                    data.forEach(d => {
                        kec.innerHTML += `<option value="${d.id}">${d.nama}</option>`;
                    });

                    document.getElementById("kelurahan").innerHTML =
                        `<option value="">Pilih Kelurahan</option>`;
                });
        });

        document.getElementById("kecamatan").addEventListener("change", function() {
            let districtID = this.value;

            fetch(`/api/wilayah/villages/${districtID}`)
                .then(res => res.json())
                .then(data => {
                    let kel = document.getElementById("kelurahan");
                    kel.innerHTML = `<option value="">Pilih Kelurahan</option>`;

                    data.forEach(v => {
                        kel.innerHTML += `<option value="${v.id}">${v.nama}</option>`;
                    });
                });
        });

        document.querySelector("button.bg-green-600").addEventListener("click", function() {

            let nik = document.querySelector('input[placeholder="Cari NIK..."]').value;
            let city_id = document.getElementById("kota").value;
            let district_id = document.getElementById("kecamatan").value;
            let village_id = document.getElementById("kelurahan").value;
            let tps = document.querySelector('input[placeholder="Cari TPS..."]').value;

            let params = new URLSearchParams();

            if (nik) params.append("nik", nik);
            if (city_id) params.append("city_id", city_id);
            if (district_id) params.append("district_id", district_id);
            if (village_id) params.append("village_id", village_id);
            if (tps) params.append("tps", tps);

            window.location.href = `/koordinator?${params.toString()}`;
        });
    </script>

    <script src="{{ asset('js/wilayah.js') }}"></script>

    {{-- <script>
    console.log("FLASH SESSION:", {!! json_encode(session()->all()) !!});
    </script> --}}
@endsection
