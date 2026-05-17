@extends('layout')

@section('content')
<h1>Hesabatlar</h1>
<a href="{{ route('hesabatlar.export') }}" class="btn btn-success mb-3">CSV İxrac Et</a>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Ümumi Tələbə</div>
            <div class="card-body">
                <h2 class="card-title">{{ $telebe_sayi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Ümumi Müəllim</div>
            <div class="card-body">
                <h2 class="card-title">{{ $muellim_sayi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">İştirak</div>
            <div class="card-body">
                <h2 class="card-title">{{ $istirak_sayi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3">
            <div class="card-header">Qayib</div>
            <div class="card-body">
                <h2 class="card-title">{{ $qayib_sayi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-header">Gecikmə</div>
            <div class="card-body">
                <h2 class="card-title">{{ $gecikme_sayi }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <h4>İştirak Statistikası (Donut)</h4>
        <canvas id="istirakChart"></canvas>
    </div>
    <div class="col-md-6">
        <h4>Ümumi Statistika (Bar)</h4>
        <canvas id="umumiChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Donut chart
    const ctx1 = document.getElementById('istirakChart').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['İştirak', 'Qayib', 'Gecikmə'],
            datasets: [{
                data: [{{ $istirak_sayi }}, {{ $qayib_sayi }}, {{ $gecikme_sayi }}],
                backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
            }]
        }
    });

    // Bar chart
    const ctx2 = document.getElementById('umumiChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Tələbələr', 'Müəllimlər', 'İştirak', 'Qayib', 'Gecikmə'],
            datasets: [{
                label: 'Say',
                data: [{{ $telebe_sayi }}, {{ $muellim_sayi }}, {{ $istirak_sayi }}, {{ $qayib_sayi }}, {{ $gecikme_sayi }}],
                backgroundColor: ['#007bff', '#28a745', '#17a2b8', '#dc3545', '#ffc107'],
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection