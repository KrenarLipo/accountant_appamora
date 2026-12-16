<?php

namespace App\Services\Spreadsheets;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * The free family budget template offered in the guides, in the reader's language.
 */
class BudgetTemplateWriter
{
    private const MONEY_FORMAT = '#,##0';

    /**
     * @return string path of a temporary .xlsx file
     */
    public function write(): string
    {
        $text = trans('guides.template');
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet()->setTitle($text['sheet']);

        $sheet->setCellValue('A1', $text['heading']);
        $sheet->setCellValue('A2', $text['month']);
        $sheet->fromArray([[$text['category'], $text['planned'], $text['actual'], $text['difference']]], null, 'A4');
        $sheet->setCellValue('A5', $text['income']);

        $row = 6;
        foreach ($text['income_rows'] as $label) {
            $sheet->setCellValue("A{$row}", $label);
            $row++;
        }
        $incomeTotal = $row;
        $sheet->setCellValue("A{$incomeTotal}", $text['income_total']);
        $sheet->setCellValue("B{$incomeTotal}", '=SUM(B6:B'.($incomeTotal - 1).')');
        $sheet->setCellValue("C{$incomeTotal}", '=SUM(C6:C'.($incomeTotal - 1).')');

        $expenseHeader = $incomeTotal + 2;
        $sheet->setCellValue("A{$expenseHeader}", $text['expenses']);
        $row = $expenseHeader + 1;
        foreach ($text['expense_rows'] as $label) {
            $sheet->setCellValue("A{$row}", $label);
            $sheet->setCellValue("D{$row}", "=B{$row}-C{$row}");
            $row++;
        }
        $expenseTotal = $row;
        $sheet->setCellValue("A{$expenseTotal}", $text['expenses_total']);
        foreach (['B', 'C', 'D'] as $column) {
            $sheet->setCellValue("{$column}{$expenseTotal}", "=SUM({$column}".($expenseHeader + 1).":{$column}".($expenseTotal - 1).')');
        }

        $left = $expenseTotal + 2;
        $sheet->setCellValue("A{$left}", $text['left_over']);
        $sheet->setCellValue("B{$left}", "=B{$incomeTotal}-B{$expenseTotal}");
        $sheet->setCellValue("C{$left}", "=C{$incomeTotal}-C{$expenseTotal}");
        $sheet->setCellValue('A'.($left + 2), $text['help']);
        $sheet->setCellValue('A'.($left + 3), $text['made_by']);

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A4:D4')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A4:D4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF13235B');
        foreach ([5, $expenseHeader] as $sectionRow) {
            $sheet->getStyle("A{$sectionRow}")->getFont()->setBold(true);
        }
        foreach ([$incomeTotal, $expenseTotal, $left] as $totalRow) {
            $sheet->getStyle("A{$totalRow}:D{$totalRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$totalRow}:D{$totalRow}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF3FBE3');
        }
        $sheet->getStyle("B6:D{$left}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
        foreach (['A' => 34, 'B' => 16, 'C' => 16, 'D' => 16] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        $sheet->freezePane('A5');

        $path = tempnam(sys_get_temp_dir(), 'budget').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return $path;
    }
}
