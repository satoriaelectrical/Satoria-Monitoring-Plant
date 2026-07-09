<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Revolution\Google\Sheets\Facades\Sheets;

class sheetLine4
{
    private $spreadSheetId = '1iMcfBr5z-bcYf2yGkt06HmlDNJmWTxGL6qbsSjMSgKU';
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

        // Prepare the data array to match the headers
        $values = [];
        foreach ($headers as $header) {
            // Ensure that the header exists in the data array
            $values[] = $data[1][$header] ?? '';
        }
//        Log::info([$values]);
        // Append the data to the Google Sheet
        Sheets::spreadsheet($spreadSheetId)
            ->sheet($sheetName)->range('A1')
            ->append([$values]);

        return "Data inserted successfully";
    }
}
