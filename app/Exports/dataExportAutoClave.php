<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class dataExportAutoClave implements FromCollection, WithChunkReading, WithHeadings, WithMapping
{
    private $rows;

    private $type;

    public function __construct(mixed $rows, string $type = 'xlsx')
    {
        $this->rows = $rows;
        $this->type = $type;
    }

    public function collection(): \Illuminate\Support\Collection
    {
        return $this->rows;
    }

    public function chunkSize(): int
    {
        if ($this->type == 'pdf') {
            return 500;
        } else {
            return 2000;
        }
    }

    public function headings(): array
    {
        if ($this->type == 'pdf') {
            return [
                'Created At',
                'Valve V1',
                'Valve V2',
                'Valve V3',
                'Valve V4',
                'Valve V5',
                'Valve V6',
                'Valve V7',
                'Valve V8',
                'Valve V9',
                'Valve V10',
                'Valve V11',
                'Valve V12',
                'Valve V14',
                'Valve V15',
                'Valve V16',
                'Valve V17',
                'Temp-T1',
                'Temp-T2',
                'Temp-T3',
                'Temp-T4',
                'Temp-T5',
                'Temp-T6',
                'Temp-TH',
                'Temp-TM',
                'Temp-TL',
                'Pressure',
            ];
        } else {
            return [
                'ID Name',
                'Start',
                'End',
                'Status',
                'Last Stage',
                'Created At',
                'Valve V1',
                'Valve V2',
                'Valve V3',
                'Valve V4',
                'Valve V5',
                'Valve V6',
                'Valve V7',
                'Valve V8',
                'Valve V9',
                'Valve V10',
                'Valve V11',
                'Valve V12',
                'Valve V14',
                'Valve V15',
                'Valve V16',
                'Valve V17',
                'WATER LEVEL',
                'FRONT DOOR CONTACT',
                'BACK DOOR CONTACT',
                'FRONT DOOR CART FORWARD BUTTON',
                'OPEN FRONT DOOR CONTACT MOTOR',
                'CLOSE FRONT DOOR CONTACT MOTOR',
                'OPEN BACK DOOR CONTACT MOTOR',
                'CLOSE BACK DOOR CONTACT MOTOR',
                'Temp-T1',
                'Temp-T2',
                'Temp-T3',
                'Temp-T4',
                'Temp-T5',
                'Temp-T6',
                'Temp-TH',
                'Temp-TM',
                'Temp-TL',
                'Pressure',
                'Proccess-PREPARE',
                'Proccess-FILLING',
                'Proccess-HEATING',
                'Proccess-STERILIZATION',
                'Proccess-COOLING',
                'Proccess-DRAIN',
                'Proccess-END',
                'Proccess-FILLING-TIME',
                'Proccess-HEATING-TIME',
                'Proccess-STERILIZATION-TIME',
                'Proccess-COOLING-TIME',
                'Proccess-DRAIN-TIME',
                'ALARM COOLING TIME OVER LIMIT',
                'ALARM SIRCULATION WATER PUMP OVERLOAD BROKEN',
                'ALARM DOOR CANT CLOSED',
                'ALARM DOOR OVERPRESSURE',
                'ALARM EXCESSIVE PRESSURE',
                'ALARM ELECTRICITY POWER FAULT',
                'ALARM HEATING TIME OVER LIMIT',
                'ALARM NOT SEALED DOOR',
                'ALARM OPEN DOOR TEMPERATURE HIGHT',
                'ALARM PRESSURE BROKEN',
                'ALARM STERILIZATION LOW TEMPERATURE DIBAWAH DARI 121 C',
                'ALARM STERILIZATION LOW TEMPERATURE DIBAWAH DARI 121 C',
                'ALARM STERILIZATION OVER TEMPERATURE LEBIH DARI 123.5 C',
                'ALARM STERILIZATION OVER TEMPERATURE LEBIH DARI 124 C',
            ];
        }
    }

    public function map($row): array
    {
        if ($this->type == 'pdf') {
            return [
                $row['created_at'],
                $row['v1'] ? 1 : 0,
                $row['v2'] ? 1 : 0,
                $row['v3'] ? 1 : 0,
                $row['v4'] ? 1 : 0,
                $row['v5'] ? 1 : 0,
                $row['v6'] ? 1 : 0,
                $row['v7'] ? 1 : 0,
                $row['v8'] ? 1 : 0,
                $row['v9'] ? 1 : 0,
                $row['v10'] ? 1 : 0,
                $row['v11'] ? 1 : 0,
                $row['v12'] ? 1 : 0,
                $row['v14'] ? 1 : 0,
                $row['v15'] ? 1 : 0,
                $row['v16'] ? 1 : 0,
                $row['v17'] ? 1 : 0,
                $row['temp-t1'] / 10,
                $row['temp-t2'] / 10,
                $row['temp-t3'] / 10,
                $row['temp-t4'] / 10,
                $row['temp-t5'] / 10,
                $row['temp-t6'] / 10,
                $row['temp-th'] / 10,
                $row['temp-tm'] / 10,
                $row['temp-tl'] / 10,
                $row['pressure'] / 10,
            ];
        } else {
            return [
                $row['idName'],
                $row['start'],
                $row['end'],
                $row['status'],
                $row['last_stage'],
                $row['created_at'],
                $row['v1'] ? 1 : 0,
                $row['v2'] ? 1 : 0,
                $row['v3'] ? 1 : 0,
                $row['v4'] ? 1 : 0,
                $row['v5'] ? 1 : 0,
                $row['v6'] ? 1 : 0,
                $row['v7'] ? 1 : 0,
                $row['v8'] ? 1 : 0,
                $row['v9'] ? 1 : 0,
                $row['v10'] ? 1 : 0,
                $row['v11'] ? 1 : 0,
                $row['v12'] ? 1 : 0,
                $row['v14'] ? 1 : 0,
                $row['v15'] ? 1 : 0,
                $row['v16'] ? 1 : 0,
                $row['v17'] ? 1 : 0,
                $row['wl'] ? 'active' : '0',
                $row['fdc'] ? 'active' : '0',
                $row['bdc'] ? 'active' : '0',
                $row['fdcfc'] ? 'active' : '0',
                $row['ofdm'] ? 'active' : '0',
                $row['cfdm'] ? 'active' : '0',
                $row['obdm'] ? 'active' : '0',
                $row['cbdm'] ? 'active' : '0',
                $row['temp-t1'] / 10,
                $row['temp-t2'] / 10,
                $row['temp-t3'] / 10,
                $row['temp-t4'] / 10,
                $row['temp-t5'] / 10,
                $row['temp-t6'] / 10,
                $row['temp-th'] / 10,
                $row['temp-tm'] / 10,
                $row['temp-tl'] / 10,
                $row['pressure'] / 10,
                $row['proccess-p'] ? 1 : 0,
                $row['proccess-f'] ? 1 : 0,
                $row['proccess-h'] ? 1 : 0,
                $row['proccess-s'] ? 1 : 0,
                $row['proccess-c'] ? 1 : 0,
                $row['proccess-d'] ? 1 : 0,
                $row['proccess-e'] ? 1 : 0,
                round($row['proccess-ft'], 2),
                round($row['proccess-ht'], 2),
                round($row['proccess-st'], 2),
                round($row['proccess-ct'], 2),
                round($row['proccess-dt'], 2),
                $row['actol'] ? 1 : 0,
                $row['acwpob'] ? 1 : 0,
                $row['adcc'] ? 1 : 0,
                $row['adop'] ? 1 : 0,
                $row['aep'] ? 1 : 0,
                $row['aepf'] ? 1 : 0,
                $row['ahtol'] ? 1 : 0,
                $row['ansd'] ? 1 : 0,
                $row['aodth'] ? 1 : 0,
                $row['apb'] ? 1 : 0,
                $row['asltdd121'] ? 1 : 0,
                $row['asltdd121c'] ? 1 : 0,
                $row['asotld1235'] ? 1 : 0,
                $row['asotld124'] ? 1 : 0,
            ];
        }
    }
}
