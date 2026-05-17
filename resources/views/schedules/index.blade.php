@extends('layout')

@section('content')
<h1>Dərs Cədvəli</h1>
<a href="{{ route('schedules.create') }}" class="btn btn-primary mb-3">Yeni Dərs Əlavə Et</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Müəllim</th>
            <th>Fənn</th>
            <th>Sinif</th>
            <th>Gün</th>
            <th>Başlama</th>
            <th>Bitmə</th>
            <th>Otaq</th>
            <th>Əməliyyatlar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($schedules as $schedule)
        <tr>
            <td>{{ $schedule->id }}</td>
            <td>{{ $schedule->teacher->ad }} {{ $schedule->teacher->soyad }}</td>
            <td>{{ $schedule->fenn }}</td>
            <td>{{ $schedule->sinif }}</td>
            <td>{{ $schedule->gun }}</td>
            <td>{{ $schedule->baslama_saati }}</td>
            <td>{{ $schedule->bitis_saati }}</td>
            <td>{{ $schedule->otaq }}</td>
            <td>
                <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-warning btn-sm">Düzəlt</a>
                <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" style="display:inline">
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