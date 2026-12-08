<?php 

namespace App\Http\Controllers\Web\ForeignNational;

use App\Models\ForeignNational;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ForeignNationalRouteResolver
{
    public function resolve(ForeignNational $foreignNational): string
    {
        $enrollment = $foreignNational->latestEnrollment;

        if (! $enrollment) {
            Log::warning('Foreign national has no enrollment', [
                'foreign_national_id' => $foreignNational->id,
            ]);

            Auth::guard('foreignNationals')->logout();

            return route('login');
        }

        $attempt = $enrollment->attempt;

        if (! $attempt) {
            Log::info('Redirecting to exam session setup...', [
                'enrollment_id' => $enrollment->id,
            ]);

            return route('exams-sessions.sound-setting', [
                'enrollment' => $enrollment,
            ]);
        }

        Log::info('Redirect to attempt', [
            'attempt_id' => $attempt->id,
            'attempt_status' => $attempt->status,
            'enrollment' => $enrollment->id,
        ]);

        return route('attempts.show', ['attempt' => $attempt]);
    }
    
}