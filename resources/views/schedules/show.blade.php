@extends('layout')

@section('content')
<h1>Dərs Məlumatları</h1>
<table class="table table-bordered">
    <tr>
        <th>Müəllim</th>
        <td>{{ $schedule->teacher->ad }} {{ $schedule->teacher->soyad }}</td>
    </tr>
    <tr>
        <th>Fənn</th>
        <td>{{ $schedule->fenn }}</td>
    </tr>
    <tr>
        <th>Sinif</th>
        <td>{{ $schedule->sinif }}</td>
    </tr>
    <tr>
        <th>Gün</th>
        <td>{{ $schedule->gun }}</td>
    </tr>
    <tr>
        <th>Başlama saatı</th>
        <td>{{ $schedule->baslama_saati }}</td>
    </tr>
    <tr>
        <th>Bitmə saatı</th>
        <td>{{ $schedule->bitis_saati }}</td>
    </tr>
</table>
<a href="{{ route('schedules.index') }}" class="btn btn-secondary">Geri</a>
@endsection