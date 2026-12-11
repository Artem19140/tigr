<?php

namespace App\Http\Controllers\Web\ForeignNational;

use App\Http\Requests\ForeignNational\ExportRequest;
use App\Models\ForeignNational;
use App\Modules\ForeignNational\ForeignNationalExporter;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Spatie\RouteAttributes\Attributes\Get;

#[Middleware('auth:web')]
#[Authorize('export', ForeignNational::class)]
class ExportController
{
    public function __construct(
        protected ForeignNationalExporter $exporter
    ){}
    
    #[Get('foreign-nationals/export/availabilty', 'foreign-nationals.export-availabilty')]
    public function availabilty(ExportRequest $request) 
    {
        $dto = $request->toDto();

        $this->exporter->ensureAvailable($dto);

        return response()->json([
            'redirectUrl' => route('foreign-nationals.export', [
                'dateFrom' => $dto->dateFrom()->format('Y-m-d'),
                'dateTo' => $dto->dateTo()->format('Y-m-d'),
                'citizenship' => $dto->citizenship()
            ])
        ]);
    }

    #[Get('foreign-nationals/export', 'foreign-nationals.export')]
    public function export(ExportRequest $request) 
    {
        $dto = $request->toDto();

        $this->exporter->ensureAvailable($dto);
        
        $fileName = "Экспорт_{$dto->dateFrom()->format('d.m.Y')}_{$dto->dateTo()->format('d.m.Y')}.csv";

        return response()->streamDownload(fn ()=> $this->exporter->execute($dto), 
        $fileName,[
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }   
    
}
