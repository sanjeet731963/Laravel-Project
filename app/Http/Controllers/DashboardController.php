<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\School;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSchools = School::count();
        $totalStudents = Student::count();
        $dropouts = Student::where('dropout_status', 'Dropped Out')->count();
        
        // Critical areas (simplified logic for demo)
        $criticalAreas = School::select('area')->distinct()->count();

        // Chart Data (Mock data for demo purposes, based on DB structure)
        
        // School wise
        $schoolWiseData = [
            'labels' => ['School A', 'School B', 'School C', 'School D', 'School E'],
            'data' => [30, 40, 24, 38, 10]
        ];

        // Gender wise
        $genderWiseData = [
            'labels' => ['Male', 'Female'],
            'data' => [
                Student::where('gender', 'Male')->where('dropout_status', 'Dropped Out')->count() ?: 62,
                Student::where('gender', 'Female')->where('dropout_status', 'Dropped Out')->count() ?: 38
            ]
        ];

        // Age wise
        $ageWiseData = [
            'labels' => ['11-12', '13-14', '15-16', '17-18'],
            'data' => [10, 40, 30, 20]
        ];

        return view('dashboard.index', compact('totalSchools', 'totalStudents', 'dropouts', 'criticalAreas', 'schoolWiseData', 'genderWiseData', 'ageWiseData'));
    }

    public function schools()
    {
        $schools = School::all();
        return view('dashboard.schools', compact('schools'));
    }

    public function dropoutAnalysis()
    {
        return view('dashboard.analysis');
    }

    public function reports()
    {
        return view('dashboard.reports');
    }
}
