@extends('layout')

@section('content')
<h1>Tələbəni Düzəlt</h1>
<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Ad</label>
        <input type="text" name="ad" class="form-control" value="{{ $student->ad }}" required>
    </div>
    <div class="mb-3">
        <label>Soyad</label>
        <input type="text" name="soyad" class="form-control" value="{{ $student->soyad }}" required>
    </div>
    <div class="mb-3">
        <label>Sinif</label>
        <input type="text" name="sinif" class="form-control" value="{{ $student->sinif }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $student->email }}">
    </div>
    <div class="mb-3">
        <label>Telefon</label>
        <input type="text" name="telefon" class="form-control" value="{{ $student->telefon }}">
    </div>
    <button type="submit" class="btn btn-success">Yenilə</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Geri</a>
</form>
@endsection