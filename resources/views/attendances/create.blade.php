@extends('layout')

@section('content')
<h1>Yeni İştirak Qeyd Et</h1>
<form action="{{ route('attendances.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Tələbə</label>
        <select name="student_id" class="form-control" required>
            <option value="">Tələbə seçin</option>
            @foreach($students as $student)
            <option value="{{ $student->id }}">{{ $student->ad }} {{ $student->soyad }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Dərs</label>
        <select name="schedule_id" class="form-control" required>
            <option value="">Dərs seçin</option>
            @foreach($schedules as $schedule)
            <option value="{{ $schedule->id }}">{{ $schedule->fenn }} - {{ $schedule->sinif }} ({{ $schedule->gun }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Tarix</label>
        <input type="date" name="tarix" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="istirak">İştirak</option>
            <option value="qayib">Qayib</option>
            <option value="gecikme">Gecikmə</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Gecikmə (dəqiqə)</label>
        <input type="number" name="gecikme_daqiqe" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Saxla</button>
    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Geri</a>
</form>
@endsection