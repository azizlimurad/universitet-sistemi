@extends('layout')

@section('content')
<h1>Tələbə Siyahısı</h1>
<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Yeni Tələbə Əlavə Et</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Ad</th>
            <th>Soyad</th>
            <th>Sinif</th>
            <th>Email</th>
            <th>Telefon</th>
            <th>Əməliyyatlar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->ad }}</td>
            <td>{{ $student->soyad }}</td>
            <td>{{ $student->sinif }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->telefon }}</td>
            <td>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Düzəlt</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline">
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