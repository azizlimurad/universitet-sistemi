<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;

class HesabatController extends Controller
{
    public function index()
    {
        $telebe_sayi = Student::count();
        $muellim_sayi = Teacher::count();
        $istirak_sayi = Attendance::where('status', 'istirak')->count();
        $qayib_sayi = Attendance::where('status', 'qayib')->count();
        $gecikme_sayi = Attendance::where('status', 'gecikme')->count();

        return view('hesabatlar', compact('telebe_sayi', 'muellim_sayi', 'istirak_sayi', 'qayib_sayi', 'gecikme_sayi'));
    }
    public function exportCsv()
{
    $students = \App\Models\Student::all();
    
    $filename = 'telebe_siyahisi.csv';
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="'.$filename.'"',
    ];
    
    $callback = function() use ($students) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['ID', 'Ad', 'Soyad', 'Sinif', 'Email', 'Telefon']);
        foreach ($students as $student) {
            fputcsv($file, [$student->id, $student->ad, $student->soyad, $student->sinif, $student->email, $student->telefon]);
        }
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
}
}
