@extends('layout')

@section('content')
<h1>İştirak Qeydiyyatı</h1>
<a href="{{ route('attendances.create') }}" class="btn btn-primary mb-3">Yeni İştirak Qeyd Et</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Tələbə</th>
            <th>Dərs</th>
            <th>Tarix</th>
            <th>Status</th>
            <th>Gecikmə (dəq)</th>
            <th>Əməliyyatlar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendances as $attendance)
        <tr>
            <td>{{ $attendance->id }}</td>
            <td>{{ $attendance->student->ad }} {{ $attendance->student->soyad }}</td>
            <td>{{ $attendance->schedule->fenn }}</td>
            <td>{{ $attendance->tarix }}</td>
            <td>{{ $attendance->status }}</td>
            <td>{{ $attendance->gecikme_daqiqe }}</td>
            <td>
                <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-warning btn-sm">Düzəlt</a>
                <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Sil</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection