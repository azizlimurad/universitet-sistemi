@extends('layout')

@section('content')
<h1>Yeni Dərs Əlavə Et</h1>
<form action="{{ route('schedules.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Müəllim</label>
        <select name="teacher_id" class="form-control" required>
            <option value="">Müəllim seçin</option>
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->ad }} {{ $teacher->soyad }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Fənn</label>
        <input type="text" name="fenn" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Sinif</label>
        <input type="text" name="sinif" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Gün</label>
        <select name="gun" class="form-control" required>
            <option value="">Gün seçin</option>
            <option value="Bazar ertəsi">Bazar ertəsi</option>
            <option value="Çərşənbə axşamı">Çərşənbə axşamı</option>
            <option value="Çərşənbə">Çərşənbə</option>
            <option value="Cümə axşamı">Cümə axşamı</option>
            <option value="Cümə">Cümə</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Başlama saatı</label>
        <input type="time" name="baslama_saati" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Bitmə saatı</label>
        <input type="time" name="bitis_saati" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Otaq nömrəsi</label>
        <input type="text" name="otaq" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Saxla</button>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Geri</a>
</form>
@endsection