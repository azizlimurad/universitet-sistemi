@extends('layout')

@section('content')
<h1>Müəllim Siyahısı</h1>
<a href="{{ route('teachers.create') }}" class="btn btn-primary mb-3">Yeni Müəllim Əlavə Et</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Ad</th>
            <th>Soyad</th>
            <th>Fənn</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>Əməliyyatlar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($teachers as $teacher)
        <tr>
            <td>{{ $teacher->id }}</td>
            <td>{{ $teacher->ad }}</td>
            <td>{{ $teacher->soyad }}</td>
            <td>{{ $teacher->fenn }}</td>
            <td>{{ $teacher->email }}</td>
            <td>{{ $teacher->telefon }}</td>
            <td>
                <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-warning btn-sm">Düzəlt</a>
                <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline">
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