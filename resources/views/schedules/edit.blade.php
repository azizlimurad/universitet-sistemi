@extends('layout')

@section('content')
<h1>Dərsi Düzəlt</h1>
<form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Müəllim</label>
        <select name="teacher_id" class="form-control" required>
            <option value="">Müəllim seçin</option>
            @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}" {{ $schedule->teacher_id == $teacher->id ? 'selected' : '' }}>
                {{ $teacher->ad }} {{ $teacher->soyad }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Fənn</label>
        <input type="text" name="fenn" class="form-control" value="{{ $schedule->fenn }}" required>
    </div>
    <div class="mb-3">
        <label>Sinif</label>
        <input type="text" name="sinif" class="form-control" value="{{ $schedule->sinif }}" required>
    </div>
    <div class="mb-3">
        <label>Gün</label>
        <select name="gun" class="form-control" required>
            <option value="">Gün seçin</option>
            <option value="Bazar ertəsi" {{ $schedule->gun == 'Bazar ertəsi' ? 'selected' : '' }}>Bazar ertəsi</option>
            <option value="Çərşənbə axşamı" {{ $schedule->gun == 'Çərşənbə axşamı' ? 'selected' : '' }}>Çərşənbə axşamı</option>
            <option value="Çərşənbə" {{ $schedule->gun == 'Çərşənbə' ? 'selected' : '' }}>Çərşənbə</option>
            <option value="Cümə axşamı" {{ $schedule->gun == 'Cümə axşamı' ? 'selected' : '' }}>Cümə axşamı</option>
            <option value="Cümə" {{ $schedule->gun == 'Cümə' ? 'selected' : '' }}>Cümə</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Başlama saatı</label>
        <input type="time" name="baslama_saati" class="form-control" value="{{ $schedule->baslama_saati }}" required>
    </div>
    <div class="mb-3">
        <label>Bitmə saatı</label>
        <input type="time" name="bitis_saati" class="form-control" value="{{ $schedule->bitis_saati }}" required>
    </div>
    <div class="mb-3">
        <label>Otaq nömrəsi</label>
        <input type="text" name="otaq" class="form-control" value="{{ $schedule->otaq }}">
    </div>
    <button type="submit" class="btn btn-success">Yenilə</button>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Geri</a>
</form>
@endsection