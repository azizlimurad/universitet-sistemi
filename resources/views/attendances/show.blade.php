@extends('layout')

@section('content')
<h1>İştirak Məlumatları</h1>
<table class="table table-bordered">
    <tr>
        <th>Tələbə</th>
        <td>{{ $attendance->student->ad }} {{ $attendance->student->soyad }}</td>
    </tr>
    <tr>
        <th>Dərs</th>
        <td>{{ $attendance->schedule->fenn }}</td>
    </tr>
    <tr>
        <th>Tarix</th>
        <td>{{ $attendance->tarix }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ $attendance->status }}</td>
    </tr>
    <tr>
        <th>Gecikmə (dəq)</th>
        <td>{{ $attendance->gecikme_daqiqe }}</td>
    </tr>
</table>
<a href="{{ route('attendances.index') }}" class="btn btn-secondary">Geri</a>
@endsection