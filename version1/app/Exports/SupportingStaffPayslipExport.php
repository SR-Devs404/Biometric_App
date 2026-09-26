<?php

namespace App\Exports;

use App\Models\PayRoll;
use App\Models\PayRollItems;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SupportingStaffPayslipExport
{
    /**
     * Build and stream the staff salary payment sheet, laid out exactly like
     * the client's original Excel:
     * S.NO / NAME / SALARY / LLP / (-)LLP Salary / BASIC 50% / DA / Conveyance /
     * Medical / HRA / Gross Salary / ESI Employee / EPF Employee / DOUBLE DUTY /
     * Salary Advance/Loans (-) / NET Salary
     *
     * Covers every employee in the payroll run — there's no staff-category
     * branching in the calculation, so this single layout applies to all.
     *
     * @param string $title Headline text shown at the top of the sheet.
     *                       Defaults to a generic label; pass something like
     *                       "CLC Staff Salary Payment" if you want a specific one.
     */
    public function export(PayRoll $payRoll, string $title = 'Staff Salary Payment')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Salary Report');

        $daysInMonth = \Carbon\Carbon::parse($payRoll->start_date)->daysInMonth;

        // -------------------------------
        // Title row
        // -------------------------------
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells('A1:B1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);

        $sheet->setCellValue('C1', $daysInMonth);
        $sheet->setCellValue('D1', 'Days');

        // -------------------------------
        // Header row
        // -------------------------------
        $headers = [
            'A2' => 'S.NO.',
            'B2' => 'NAME OF THE STAFF',
            'C2' => 'SALARY',
            'D2' => 'LLP',
            'E2' => '(-) LLP Salary',
            'F2' => 'BASIC 50%',
            'G2' => "DA (calculated on basic wage) 40%",
            'H2' => 'Conveyance allowances (Salary-Basic-HRA/3)',
            'I2' => 'Medical allowances (Salary-Basic-HRA/3)',
            'J2' => 'HRA allowances (Salary-Basic-HRA/3)',
            'K2' => 'Gross Salary',
            'L2' => 'ESI Employee 0.75%',
            'M2' => 'EPF Employee 12%',
            'N2' => 'DOUBLE DUTY',
            'O2' => 'Salary Advance / Loans (-)',
            'P2' => 'NET Salary',
        ];
        foreach ($headers as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }
        $sheet->getStyle('A2:P2')->getFont()->setBold(true);
        $sheet->getStyle('A2:P2')->getAlignment()->setWrapText(true)->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:P2')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9E1F2');

        // -------------------------------
        // Data rows — pulled directly from pay_roll_items (already computed
        // and saved by payRollItemCreation), not recalculated with formulas
        // -------------------------------
        $items = PayRollItems::where('pr_id', $payRoll->id)->with('userInfo')->get();

        $row = 3;
        foreach ($items as $item) {
            $employee = $item->userInfo;

            $sheet->setCellValue("A{$row}", $row - 2);
            $sheet->setCellValue("B{$row}", $employee->name ?? 'Unknown');
            $sheet->setCellValue("C{$row}", $employee->base_salary ?? 0);
            $sheet->setCellValue("D{$row}", $item->leave_days);
            $sheet->setCellValue("E{$row}", $item->leave_days > 0
                ? round(($employee->base_salary ?? 0) / $daysInMonth * $item->leave_days, 2)
                : 0
            );
            $sheet->setCellValue("F{$row}", $item->basic_amount);
            $sheet->setCellValue("G{$row}", $item->da_amount);
            $sheet->setCellValue("H{$row}", $item->conveyance_amount);
            $sheet->setCellValue("I{$row}", $item->medical_amount);
            $sheet->setCellValue("J{$row}", $item->hra_amount);
            $sheet->setCellValue("K{$row}", $item->total_amount); // Gross Salary
            $sheet->setCellValue("L{$row}", $item->esi_amount);
            $sheet->setCellValue("M{$row}", $item->pf_amount);
            // Double Duty = the existing ExtraDay pay already computed in payRollItemCreation
            $sheet->setCellValue("N{$row}", $item->ed_amount);
            $sheet->setCellValue("O{$row}", $item->advance_amount);
            $sheet->setCellValue("P{$row}", $item->net_amount);

            $row++;
        }

        // -------------------------------
        // Formatting
        // -------------------------------
        $lastRow = $row - 1;
        $sheet->getStyle("C3:P{$lastRow}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("A2:P{$lastRow}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getStyle("A1:P{$lastRow}")->getFont()->setName('Arial');

        // -------------------------------
        // Stream as download
        // -------------------------------
        $fileName = 'Staff_Salary_Payment_' . \Carbon\Carbon::parse($payRoll->start_date)->format('M_Y') . '.xlsx';

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
