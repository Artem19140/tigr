<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Requests\Memorandum\MemorandumSecurityRequest;
use App\Http\Resources\ExamType\ExamTypeCompactResource;
use App\Models\ExamType;
use App\Modules\Report\MemorandumToSecurityPostDataBuilder;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;
use Spatie\RouteAttributes\Attributes\Get;

#[Middleware('auth:web')]
class MemorandumToSecurityPostController
{
    #[Get('memorandums/security-post/availability', 'memorandums.security-post.availability')]
    #[Authorize('memorandums-security')]
    public function availability(MemorandumSecurityRequest $request)
    {
        return response()->json([
            'redirectUrl' => route('memorandums.security-post', [
                'date' => $request->validated('date')
            ])
        ]);
    }

    #[Get('memorandums/security-post', 'memorandums.security-post')]
    #[Authorize('memorandums-security')]
    public function download(
        MemorandumSecurityRequest $request,
        MemorandumToSecurityPostDataBuilder $bulder
    ) {
        
        $date = Carbon::parse($request->input('date'));
        $data = $bulder->build(
            $date,
            $request->input('examTypeId')
        );
        
        return Pdf::loadView('pdf.exam.memorandum-security', [
            'date' => $date->copy(),
            'director' => $data['director'],
            'enrollments' => $data['enrollments'],
            'earliestTime' => $data['earliestTime'],
            'latestTime' => $data['latestTime']
        ])->stream();
    }

    #[Get('reports/memorandums',  'memorandums.index')]
    public function view() 
    {
        return Inertia::render('Report/Memorandums', [
            'securityPost' => [
                'url' => route('memorandums.security-post.availability'),
                'method' => 'get'
            ],
            'viceRectorForSecurity' => [
                'url' => route('memorandums.vice-rector-for-security.availability'),
                'method' => 'get'
            ],
            'examTypes' => ExamTypeCompactResource::collection(ExamType::all())
        ]);
    }
    
}