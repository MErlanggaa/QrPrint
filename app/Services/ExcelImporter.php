<?php

namespace App\Services;

use ZipArchive;

class ExcelImporter
{
    /**
     * Parse an uploaded file (.xlsx or .csv) into an array of associative rows.
     *
     * @param string $filePath
     * @param string $extension
     * @return array
     */
    public static function parse(string $filePath, string $extension): array
    {
        $ext = strtolower($extension);

        if ($ext === 'csv') {
            return self::parseCsv($filePath);
        }

        if ($ext === 'xlsx') {
            return self::parseXlsx($filePath);
        }

        throw new \InvalidArgumentException("Format file tidak didukung: {$extension}. Gunakan file .xlsx atau .csv.");
    }

    /**
     * Parse CSV file.
     */
    protected static function parseCsv(string $filePath): array
    {
        $rows = [];
        if (($handle = fopen($filePath, 'r')) !== false) {
            // Check for UTF-8 BOM
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }

            // Detect delimiter: comma, semicolon, or tab
            $firstLine = fgets($handle);
            rewind($handle);
            if ($bom === "\xEF\xBB\xBF") {
                fread($handle, 3);
            }

            $delimiter = ',';
            if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                $delimiter = ';';
            } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
                $delimiter = "\t";
            }

            $header = null;
            while (($data = fgetcsv($handle, 2000, $delimiter)) !== false) {
                if (!$header) {
                    $header = array_map(fn($h) => strtolower(trim((string)$h)), $data);
                    continue;
                }

                if (empty(array_filter($data, fn($v) => trim((string)$v) !== ''))) {
                    continue;
                }

                $row = [];
                foreach ($header as $i => $key) {
                    $row[$key] = isset($data[$i]) ? trim((string)$data[$i]) : '';
                }
                $rows[] = $row;
            }
            fclose($handle);
        }

        return $rows;
    }

    /**
     * Parse XLSX file using native ZipArchive and XML reader.
     */
    protected static function parseXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Gagal membuka file XLSX.');
        }

        // 1. Read shared strings
        $sharedStrings = [];
        $sharedStringXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringXml !== false) {
            $xml = simplexml_load_string($sharedStringXml);
            if ($xml) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string)$si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string)$r->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Read first worksheet
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            $zip->close();
            throw new \RuntimeException('Worksheet 1 tidak ditemukan dalam file XLSX.');
        }

        $xml = simplexml_load_string($sheetXml);
        $zip->close();

        if (!$xml || !isset($xml->sheetData)) {
            return [];
        }

        $matrix = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rNum = (int)$rowNode['r'];
            $rowCells = [];

            foreach ($rowNode->c as $cNode) {
                $cellRef = (string)$cNode['r'];
                preg_match('/^([A-Z]+)(\d+)$/', $cellRef, $matches);
                $colLetter = $matches[1] ?? 'A';
                $colIdx = self::letterToColumnIndex($colLetter);

                $cellType = (string)$cNode['t'];
                $val = '';

                if (isset($cNode->v)) {
                    $rawVal = (string)$cNode->v;
                    if ($cellType === 's') {
                        // Shared string index
                        $sIdx = (int)$rawVal;
                        $val = $sharedStrings[$sIdx] ?? '';
                    } else {
                        $val = $rawVal;
                    }
                } elseif (isset($cNode->is->t)) {
                    $val = (string)$cNode->is->t;
                }

                $rowCells[$colIdx] = trim($val);
            }

            if (!empty($rowCells)) {
                $maxCol = max(array_keys($rowCells));
                $fullRow = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $fullRow[$c] = $rowCells[$c] ?? '';
                }
                $matrix[$rNum] = $fullRow;
            }
        }

        if (empty($matrix)) {
            return [];
        }

        // Extract header from first available row
        ksort($matrix);
        $headerRow = array_shift($matrix);
        $headers = array_map(fn($h) => strtolower(trim((string)$h)), $headerRow);

        $results = [];
        foreach ($matrix as $dataRow) {
            if (empty(array_filter($dataRow, fn($v) => trim((string)$v) !== ''))) {
                continue;
            }

            $rowObj = [];
            foreach ($headers as $idx => $key) {
                $rowObj[$key] = isset($dataRow[$idx]) ? trim((string)$dataRow[$idx]) : '';
            }
            $results[] = $rowObj;
        }

        return $results;
    }

    /**
     * Convert Excel column letters (A, B, ..., Z, AA, AB) to 0-based index.
     */
    protected static function letterToColumnIndex(string $letter): int
    {
        $letter = strtoupper($letter);
        $len = strlen($letter);
        $idx = 0;
        for ($i = 0; $i < $len; $i++) {
            $idx = $idx * 26 + (ord($letter[$i]) - 64);
        }
        return $idx - 1;
    }
}
