@extends('layout')

@section('content')
<h1>Yeni Tələbə Əlavə Et</h1>
<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Ad</label>
        <input type="text" name="ad" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Soyad</label>
        <input type="text" name="soyad" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Sinif</label>
        <input type="text" name="sinif" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label>Telefon</label>
        <input type="text" name="telefon" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Saxla</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Geri</a>
</form>
@endsection