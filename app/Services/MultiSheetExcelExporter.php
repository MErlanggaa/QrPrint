<?php

namespace App\Services;

use ZipArchive;

class MultiSheetExcelExporter
{
    /**
     * Generate a multi-sheet XLSX file in memory and return temporary file path.
     *
     * @param array $sheets Array of ['title' => string, 'headers' => array, 'rows' => array]
     * @return string Temporary file path of the generated .xlsx
     */
    public static function createMultiSheetXlsx(array $sheets): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx_') . '.xlsx';
        $zip = new ZipArchive();

        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("Could not create temporary XLSX file at {$tempPath}");
        }

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $contentTypes .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
        $contentTypes .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
        $contentTypes .= '<Default Extension="xml" ContentType="application/xml"/>';
        $contentTypes .= '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
        $contentTypes .= '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $contentTypes .= '<Override PartName="/xl/worksheets/sheet' . $sheetNum . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        $contentTypes .= '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $rels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        $rels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>';
        $rels .= '</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $wbRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        $wbRels .= '<Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $wbRels .= '<Relationship Id="rIdSheet' . $sheetNum . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetNum . '.xml"/>';
        }
        $wbRels .= '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $wb .= '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';
        $wb .= '<sheets>';
        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $sheetTitle = htmlspecialchars($sheet['title'] ?? ('Sheet' . $sheetNum), ENT_XML1, 'UTF-8');
            // Sheet name length limit in Excel is 31 chars
            $sheetTitle = mb_substr($sheetTitle, 0, 31);
            $wb .= '<sheet name="' . $sheetTitle . '" sheetId="' . $sheetNum . '" r:id="rIdSheet' . $sheetNum . '"/>';
        }
        $wb .= '</sheets>';
        $wb .= '</workbook>';
        $zip->addFromString('xl/workbook.xml', $wb);

        // 5. xl/styles.xml (Header style: bold, dark blue background, white text)
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $styles .= '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $styles .= '<fonts count="2">';
        $styles .= '<font><sz val="11"/><color theme="1"/><name val="Calibri"/></font>'; // normal
        $styles .= '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'; // bold white
        $styles .= '</fonts>';
        $styles .= '<fills count="3">';
        $styles .= '<fill><patternFill patternType="none"/></fill>';
        $styles .= '<fill><patternFill patternType="gray125"/></fill>';
        $styles .= '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/></patternFill></fill>'; // dark blue (#1E3A8A)
        $styles .= '</fills>';
        $styles .= '<borders count="2">';
        $styles .= '<border><left/><right/><top/><bottom/></border>';
        $styles .= '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border>';
        $styles .= '</borders>';
        $styles .= '<cellStyleXfs count="1">';
        $styles .= '<xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>';
        $styles .= '</cellStyleXfs>';
        $styles .= '<cellXfs count="3">';
        $styles .= '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'; // 0: standard
        $styles .= '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'; // 1: header
        $styles .= '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'; // 2: data row with border
        $styles .= '</cellXfs>';
        $styles .= '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheetX.xml
        foreach ($sheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $headers = $sheet['headers'] ?? [];
            $rows = $sheet['rows'] ?? [];

            $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
            $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
            
            // Auto column widths
            $colCount = count($headers);
            if ($colCount > 0) {
                $xml .= '<cols>';
                for ($c = 1; $c <= $colCount; $c++) {
                    $xml .= '<col min="' . $c . '" max="' . $c . '" width="22" customWidth="1"/>';
                }
                $xml .= '</cols>';
            }

            $xml .= '<sheetData>';

            $rowIdx = 1;

            // Header row
            if (!empty($headers)) {
                $xml .= '<row r="' . $rowIdx . '" spans="1:' . max(1, count($headers)) . '">';
                foreach ($headers as $cIdx => $headerText) {
                    $colLetter = self::columnIndexToLetter($cIdx);
                    $cellRef = $colLetter . $rowIdx;
                    $cleanVal = htmlspecialchars((string)$headerText, ENT_XML1, 'UTF-8');
                    $xml .= '<c r="' . $cellRef . '" t="inlineStr" s="1"><is><t>' . $cleanVal . '</t></is></c>';
                }
                $xml .= '</row>';
                $rowIdx++;
            }

            // Data rows
            foreach ($rows as $rowData) {
                $xml .= '<row r="' . $rowIdx . '" spans="1:' . max(1, count($rowData)) . '">';
                $colIdx = 0;
                foreach ($rowData as $val) {
                    $colLetter = self::columnIndexToLetter($colIdx);
                    $cellRef = $colLetter . $rowIdx;
                    $cleanVal = htmlspecialchars((string)($val ?? ''), ENT_XML1, 'UTF-8');
                    $xml .= '<c r="' . $cellRef . '" t="inlineStr" s="2"><is><t>' . $cleanVal . '</t></is></c>';
                    $colIdx++;
                }
                $xml .= '</row>';
                $rowIdx++;
            }

            $xml .= '</sheetData>';
            $xml .= '</worksheet>';

            $zip->addFromString('xl/worksheets/sheet' . $sheetNum . '.xml', $xml);
        }

        $zip->close();

        return $tempPath;
    }

    private static function columnIndexToLetter(int $colIndex): string
    {
        $letter = '';
        $colIndex++;
        while ($colIndex > 0) {
            $rem = ($colIndex - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $colIndex = intval(($colIndex - $rem) / 26);
        }
        return $letter;
    }
}

