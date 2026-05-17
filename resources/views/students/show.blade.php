@extends('layout')

@section('content')
<h1>Tələbə Məlumatları</h1>
<table class="table table-bordered">
    <tr>
        <th>Ad</th>
        <td>{{ $student->ad }}</td>
    </tr>
    <tr>
        <th>Soyad</th>
        <td>{{ $student->soyad }}</td>
    </tr>
    <tr>
        <th>Sinif</th>
        <td>{{ $student->sinif }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $student->email }}</td>
    </tr>
    <tr>
        <th>Telefon</th>
        <td>{{ $student->telefon }}</td>
    </tr>
</table>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Geri</a>
@endsection