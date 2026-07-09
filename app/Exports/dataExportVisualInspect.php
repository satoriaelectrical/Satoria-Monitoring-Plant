<?php

namespace App\Exports;

use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class dataExportVisualInspect implements ShouldAutoSize,WithChunkReading,FromCollection,WithHeadings,WithMapping
{
    use Exportable;
    protected $modelData;
    protected $typeFormat;

    public function __construct($rows,$type = 'xlsx')
    {
        $this->modelData = $rows;
        $this->typeFormat = $type;
    }

    public function collection()
    {
        return $this->modelData;
    }

    public function chunkSize(): int
    {
        if ($this->type == 'pdf'){
            return 500;
        } else {
            return 2000;
        }
    }

    public function headings(): array
    {
        return ['Created at', 'Bottle', 'Reject', 'Reset', 'Speed Conveyor Bottle After', 'Speed Conveyor Bottle A', 'Speed Conveyor Bottle B', 'Total', 'Bottle A', 'Bottle B'];
    }

    public function map($row): array
    {
        return [
            $row['created_at'],
            $row['bottle'],
            $row['reject'],
            $row['reset'],
            $row['speedbottle'],
            $row['speedbottlea'],
            $row['speedbottleb'],
            $row['total'],
            $row['bottlea'],
            $row['bottleb'],
        ];
    }
}
