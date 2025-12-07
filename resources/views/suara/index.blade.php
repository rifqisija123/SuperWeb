@extends('layouts.main')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Perolehan Suara</h1>

<div class="bg-white p-6 rounded-2xl shadow w-full">
    <canvas id="chartSuara"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('chartSuara'), {
        type: 'bar',
        data: {
            labels: ['TPS 01', 'TPS 02', 'TPS 03'],
            datasets: [{
                label: 'Total Suara',
                data: [120, 90, 150],
                backgroundColor: ['#40513B', '#FFFFFF', '#40513B']
            }]
        }
    });
</script>
@endsection
