@extends('layouts.main')

@section('content')
<div class="text-2xl font-semibold mb-6 text-gray-800">Dashboard</div>

<!-- Toggle Button -->
<div class="flex justify-center gap-2 mb-6 bg-gray-100 p-1 rounded-full w-max mx-auto">
    <button id="btn-chart" class="toggle-btn active bg-[#609966] text-white shadow-inner rounded-full px-4 py-1.5 text-sm font-semibold">Chart</button>
    <button id="btn-map" class="toggle-btn text-gray-600 rounded-full px-4 py-1.5 text-sm font-semibold">Map</button>
</div>

<div class="w-full flex justify-center mt-6 relative">
    <div class="dashboard-card w-full max-w-5xl relative">
        
        <!-- Chart Container -->
        <canvas id="dashboardChart" class="w-full h-[400px] rounded-lg mb-6"></canvas>

        <!-- Map -->
        <div id="map" class="w-full h-[500px] rounded-lg relative z-0 hidden"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script> <!-- Map asli -->

<script>
const ctx = document.getElementById('dashboardChart').getContext('2d');

// Data dummy 30 batang
const labels = Array.from({length: 30}, (_, i) => `Item ${i+1}`);
const dataValues = Array.from({length: 30}, () => Math.floor(Math.random() * 20) + 5);

// Warna gradient hijau berbeda-beda
const colors = [
    '#609966', '#9DC08B', '#609966', '#9DC08B', '#609966',
    '#9DC08B', '#609966', '#9DC08B', '#609966', '#9DC08B',
    '#609966', '#9DC08B', '#609966', '#9DC08B', '#609966',
    '#9DC08B', '#609966', '#9DC08B', '#609966', '#9DC08B',
    '#609966', '#9DC08B', '#609966', '#9DC08B', '#609966',
    '#9DC08B', '#609966', '#9DC08B', '#609966', '#9DC08B'
];

const dashboardChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Aktivitas',
            data: dataValues,
            backgroundColor: colors,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#609966',
                titleColor: '#fff',
                bodyColor: '#fff'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 5 }
            }
        }
    }
});

// Toggle Button Logic GPT-style warna ijo
const btnChart = document.getElementById('btn-chart');
const btnMap = document.getElementById('btn-map');
const chartEl = document.getElementById('dashboardChart');
const mapEl = document.getElementById('map');

btnChart.addEventListener('click', () => {
    chartEl.style.display = 'block';
    mapEl.style.display = 'none';

    btnChart.classList.add('bg-[#609966]','text-white','shadow-inner');
    btnChart.classList.remove('text-gray-600');
    btnMap.classList.remove('bg-[#609966]','text-white','shadow-inner');
    btnMap.classList.add('text-gray-600');
});

btnMap.addEventListener('click', () => {
    chartEl.style.display = 'none';
    mapEl.style.display = 'block';

    btnMap.classList.add('bg-[#609966]','text-white','shadow-inner');
    btnMap.classList.remove('text-gray-600');
    btnChart.classList.remove('bg-[#609966]','text-white','shadow-inner');
    btnChart.classList.add('text-gray-600');

    setTimeout(() => {
        if (typeof map !== "undefined") map.invalidateSize();
    }, 100);
});

// Default tampil chart dulu
chartEl.style.display = 'block';
mapEl.style.display = 'none';
</script>

<style>
.toggle-btn {
    cursor: pointer;
    transition: all 0.25s ease-in-out;
}
.toggle-btn:hover {
    transform: translateY(-1px);
}
</style>
@endsection
