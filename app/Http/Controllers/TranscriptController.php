<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Transcript;
use Illuminate\Support\Carbon;

class TranscriptController extends Controller
{
    public function generate(Student $student)
    {
        $enrollments = $student->enrollments()->with(['grade', 'course'])->get();

        $totalPoints = 0;
        $totalUnits  = 0;

        foreach ($enrollments as $enrollment) {
            if ($enrollment->grade) {
                $totalPoints += $enrollment->grade->grade * $enrollment->course->units;
                $totalUnits  += $enrollment->course->units;
            }
        }

        $gpa = $totalUnits > 0 ? round($totalPoints / $totalUnits, 2) : 0;

        $transcript = Transcript::create([
            'student_id'     => $student->student_id,
            'generated_date' => now(),
            'cumulative_gpa' => $gpa,
            'status'         => 'Generated'
        ]);

        return view('transcripts.show', compact(
            'student',
            'enrollments',
            'gpa',
            'transcript'
        ));
    }
}
