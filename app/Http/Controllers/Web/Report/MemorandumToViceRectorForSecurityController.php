<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Requests\Memorandum\MemorandumSecurityRequest;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Spatie\RouteAttributes\Attributes\Get;

class MemorandumToViceRectorForSecurityController
{
    #[Get(
        'memorandums/vice-rector-for-security/availability', 
        'memorandums.vice-rector-for-security.availability'
    )]
    #[Authorize('memorandums-security-vice-rector')]
    public function availability(MemorandumSecurityRequest $request)
    {

    }

    #[Get(
        'memorandums/vice-rector-for-security', 
        'memorandums.vice-rector-for-security'
    )]
    #[Authorize('memorandums-security-vice-rector')]
    public function download(MemorandumSecurityRequest $request)
    {

    }
}