<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Schedule;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
 public function index()
{
    $attendances = Attendance::all();
    return view('attendances.index', compact('attendances'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
  public function create()
{
    $students = Student::all();
    $schedules = Schedule::all();
    return view('attendances.create', compact('students', 'schedules'));
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
 public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required',
        'schedule_id' => 'required',
        'tarix' => 'required',
        'status' => 'required',
    ]);

    Attendance::create($request->all());

    return redirect()->route('attendances.index')->with('success', 'İştirak qeyd edildi!');
}
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
  public function show(Attendance $attendance)
{
    return view('attendances.show', compact('attendance'));
}
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function edit(Attendance $attendance)
{
    $students = Student::all();
    $schedules = Schedule::all();
    return view('attendances.edit', compact('attendance', 'students', 'schedules'));
}
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function update(Request $request, Attendance $attendance)
{
    $request->validate([
        'student_id' => 'required',
        'schedule_id' => 'required',
        'tarix' => 'required',
        'status' => 'required',
    ]);

    $attendance->update($request->all());

    return redirect()->route('attendances.index')->with('success', 'İştirak yeniləndi!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function destroy(Attendance $attendance)
{
    $attendance->delete();
    return redirect()->route('attendances.index')->with('success', 'İştirak silindi!');
}
}
