@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Materi Kampanye</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-4 rounded-2xl shadow">
        <h3 class="font-semibold text-lg">Agenda Kampanye</h3>
        <p class="text-sm mt-2 text-gray-600">Input dan edit jadwal kampanye.</p>
        <a href="#" class="text-blue-500 mt-3 inline-block">Kelola</a>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow">
        <h3 class="font-semibold text-lg">Target Wilayah</h3>
        <p class="text-sm mt-2 text-gray-600">Atur fokus area kampanye.</p>
        <a href="#" class="text-blue-500 mt-3 inline-block">Kelola</a>
    </div>

    <div class="bg-white p-4 rounded-2xl shadow">
        <h3 class="font-semibold text-lg">Kebutuhan Logistik</h3>
        <p class="text-sm mt-2 text-gray-600">Checklist perlengkapan kegiatan.</p>
        <a href="#" class="text-blue-500 mt-3 inline-block">Kelola</a>
    </div>

</div>
@endsection
