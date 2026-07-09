<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Revolution\Google\Sheets\Facades\Sheets;

class sheetLine1
{
    private string $spreadSheetId = '1K64TryLRmAp1HlOIcY_u5KcwP9yX0yXy8QYpFjdzf24';
    private string $sheet;
    public function __construct($str = 'C form')
    {
        $this->sheet = $str;
    }

    public function readSheet()
    {
        $values = Sheets::spreadsheet($this->spreadSheetId)->sheet($this->sheet)->all();
        return $values;
    }

    public function readSheetWithHeader()
    {
        $values = Sheets::spreadsheet($this->spreadSheetId)->sheet($this->sheet)->get();
        $header = $values->pull(0);
        $values = Sheets::collection($header,$values);
        return $values;
    }

    public function insertDataToSheet($data)
    {
        $spreadSheetId = $this->spreadSheetId;
        $sheetName = $this->sheet;

        // Retrieve existing headers from the sheet
        $headers = Sheets::spreadsheet($spreadSheetId)
            ->sheet($sheetName)
            ->get()
            ->pull(0);

//        foreach ($data['1'] as $key => $value) {
//            $formattedKey = $this->formatKey($key);
//            $formattedData[$formattedKey] = $value;
//        }
//
//        $data = $formattedData;

        // Prepare the data array to match the headers
        $values = [];
        foreach ($headers as $header) {
            // Ensure that the header exists in the data array
//            $header = $this->formatKey($header);
//            Log::info($header);
            $values[] = $data[1][$header] ?? '';
        }
//        Log::info($data);
//        Log::info([$values]);
        // Append the data to the Google Sheet
        Sheets::spreadsheet($spreadSheetId)
            ->sheet($sheetName)->range('A1')
            ->append([$values]);

        return "Data inserted successfully";
    }

    function formatKey($key) {
        // Mengubah kunci menjadi huruf kecil
        $key = strtolower($key);
        // Menghilangkan spasi dan mengganti dengan angka
        $key = preg_replace('/\s+/', '', $key);
        return $key;
    }
}
