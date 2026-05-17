@extends('layout')

@section('content')
<h1>İştirakı Düzəlt</h1>
<form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Tələbə</label>
        <select name="student_id" class="form-control" required>
            <option value="">Tələbə seçin</option>
            @foreach($students as $student)
            <option value="{{ $student->id }}" {{ $attendance->student_id == $student->id ? 'selected' : '' }}>
                {{ $student->ad }} {{ $student->soyad }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Dərs</label>
        <select name="schedule_id" class="form-control" required>
            <option value="">Dərs seçin</option>
            @foreach($schedules as $schedule)
            <option value="{{ $schedule->id }}" {{ $attendance->schedule_id == $schedule->id ? 'selected' : '' }}>
                {{ $schedule->fenn }} - {{ $schedule->sinif }} ({{ $schedule->gun }})
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Tarix</label>
        <input type="date" name="tarix" class="form-control" value="{{ $attendance->tarix }}" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="istirak" {{ $attendance->status == 'istirak' ? 'selected' : '' }}>İştirak</option>
            <option value="qayib" {{ $attendance->status == 'qayib' ? 'selected' : '' }}>Qayib</option>
            <option value="gecikme" {{ $attendance->status == 'gecikme' ? 'selected' : '' }}>Gecikmə</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Gecikmə (dəqiqə)</label>
        <input type="number" name="gecikme_daqiqe" class="form-control" value="{{ $attendance->gecikme_daqiqe }}">
    </div>
    <button type="submit" class="btn btn-success">Yenilə</button>
    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Geri</a>
</form>
@endsection