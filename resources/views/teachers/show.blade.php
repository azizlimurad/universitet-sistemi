@extends('layout')

@section('content')
<h1>Müəllim Məlumatları</h1>
<table class="table table-bordered">
    <tr>
        <th>Ad</th>
        <td>{{ $teacher->ad }}</td>
    </tr>
    <tr>
        <th>Soyad</th>
        <td>{{ $teacher->soyad }}</td>
    </tr>
    <tr>
        <th>Fənn</th>
        <td>{{ $teacher->fenn }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $teacher->email }}</td>
    </tr>
    <tr>
        <th>Telefon</th>
        <td>{{ $teacher->telefon }}</td>
    </tr>
</table>
<a href="{{ route('teachers.index') }}" class="btn btn-secondary">Geri</a>
@endsection