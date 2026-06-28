<?php

namespace App\Support;

use App\Models\Admin;
use App\Models\PsfmQaCycle;
use App\Models\PsfmQaExportLog;
use Illuminate\Http\Response;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use ZipArchive;

class PsfmQaHubExporter
{
    public const FORMATS = ['csv', 'xlsx', 'docx', 'pdf'];

    public function rows(PsfmQaCycle $cycle): array
    {
        return [
            ['Completed Fixes', $cycle->task_title, $cycle->status, $cycle->completed_fixes ?: 'No completed fixes recorded yet.', 'No automatic public change.'],
            ['Double-Check Results', 'First verification', $cycle->first_check_result ?: 'Pending', $cycle->first_checked_at?->toDateTimeString() ?: 'Not recorded.', 'First check required before completion.'],
            ['Double-Check Results', 'Second verification', $cycle->second_check_result ?: 'Pending', $cycle->second_checked_at?->toDateTimeString() ?: 'Not recorded.', 'Second check required before completion.'],
            ['Issues Found', 'QA issue summary', $cycle->status, $cycle->issues_found ?: 'No issue summary recorded.', 'Escalate confirmed defects only.'],
            ['Duplicates Detected', 'Duplicate control', $cycle->duplicate_summary ?: 'Pending', $cycle->duplicate_summary ?: 'No duplicate result recorded.', 'No duplicate cleanup without approval.'],
            ['Speed Improvements', 'Website performance/media', 'Review', $cycle->speed_media_summary ?: 'No speed/media summary recorded.', 'No file deletion from QA export.'],
            ['Missing Images Fixed', 'Image health', 'Review', $cycle->missing_images_summary ?: 'No missing image fix recorded.', 'Reuse existing media where possible.'],
            ['Export Features Verified', 'Export status', 'Review', $cycle->export_summary ?: 'No export verification recorded.', 'Sensitive exports require permission.'],
            ['CRM/SEO/Campaign Status', 'Workflow continuity', 'Review', $cycle->crm_seo_campaign_status ?: 'No CRM/SEO/campaign status recorded.', 'No CRM/campaign mutation from QA report.'],
            ['Notion/Coupler.io Sync Status', 'Connector governance', 'Review', $cycle->connector_sync_status ?: 'Not synced.', 'Live sync requires approval, dedupe key, and rollback note.'],
            ['Particl Market Research Improvement Notes', 'Market intelligence', 'Advisory', $cycle->particl_notes ?: 'No Particl note recorded.', 'No private PSFM data sent.'],
            ['Remaining Risks', 'Risk register', 'Review', $cycle->remaining_risks ?: 'No remaining risk recorded.', 'Risky actions stay approval-gated.'],
            ['Admin Approval Needed', 'Approval gate', 'Required', $cycle->approval_requirements ?: 'No approval item recorded.', 'Publishing, deletion, SEO changes, campaigns, sensitive export, and sync need approval.'],
            ['Next Small Improvement Step', 'Controlled iteration', 'Next', $cycle->next_safe_step ?: 'Record the next small verification cycle.', 'Keep improvements small and logged.'],
        ];
    }

    public function filename(PsfmQaCycle $cycle, string $format): string
    {
        return 'psfm-qa-hub-' . $cycle->cycle_uid . '-' . now()->format('Ymd-His') . '.' . $format;
    }

    public function log(PsfmQaCycle $cycle, string $format, string $filename, int $rowCount, ?Admin $admin): PsfmQaExportLog
    {
        return PsfmQaExportLog::create([
            'psfm_qa_cycle_id' => $cycle->id,
            'format' => $format,
            'scope' => 'single_cycle',
            'file_name' => $filename,
            'row_count' => $rowCount,
            'filters' => ['cycle_uid' => $cycle->cycle_uid],
            'exported_by_admin_id' => $admin?->id,
            'permission_key' => 'qa_hub.export',
            'exported_at' => now(),
        ]);
    }

    public function csv(PsfmQaCycle $cycle, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $rows = $this->rows($cycle);

        return response()->streamDownload(function () use ($cycle, $rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['PSFM Admin QA Hub Governance Report']);
            fputcsv($handle, ['Cycle UID', $cycle->cycle_uid]);
            fputcsv($handle, ['Generated At', now()->toDateTimeString()]);
            fputcsv($handle, []);
            fputcsv($handle, ['Section', 'Item', 'Status', 'Detail', 'Approval / Guardrail']);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function xlsx(PsfmQaCycle $cycle, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $path = $this->temporaryPath('xlsx');
        $rows = array_merge([
            ['PSFM Admin QA Hub Governance Report', '', '', '', ''],
            ['Cycle UID', $cycle->cycle_uid, '', '', ''],
            ['Generated At', now()->toDateTimeString(), '', '', ''],
            ['Section', 'Item', 'Status', 'Detail', 'Approval / Guardrail'],
        ], $this->rows($cycle));

        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $this->xlsxContentTypes());
        $zip->addFromString('_rels/.rels', $this->xlsxRootRels());
        $zip->addFromString('xl/workbook.xml', $this->xlsxWorkbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->xlsxWorkbookRels());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->xlsxSheet($rows));
        $zip->close();

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function docx(PsfmQaCycle $cycle, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $path = $this->temporaryPath('docx');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $this->docxContentTypes());
        $zip->addFromString('_rels/.rels', $this->docxRootRels());
        $zip->addFromString('word/document.xml', $this->docxDocument($cycle));
        $zip->close();

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function pdf(PsfmQaCycle $cycle, string $filename): Response
    {
        $html = '<h1>PSFM Admin QA Hub Governance Report</h1>';
        $html .= '<p><strong>Cycle UID:</strong> ' . e($cycle->cycle_uid) . '</p>';
        $html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
        $html .= '<thead><tr><th>Section</th><th>Item</th><th>Status</th><th>Detail</th><th>Approval / Guardrail</th></tr></thead><tbody>';

        foreach ($this->rows($cycle) as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td>' . e((string) $cell) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        $pdf = app('laravel-mpdf')->loadHTML((string) new HtmlString($html));

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function temporaryPath(string $extension): string
    {
        $dir = storage_path('app/qa-hub-exports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir . DIRECTORY_SEPARATOR . Str::uuid() . '.' . $extension;
    }

    private function xlsxSheet(array $rows): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

        foreach ($rows as $rowIndex => $row) {
            $xml .= '<row r="' . ($rowIndex + 1) . '">';
            foreach (array_values($row) as $colIndex => $value) {
                $cell = chr(65 + $colIndex) . ($rowIndex + 1);
                $xml .= '<c r="' . $cell . '" t="inlineStr"><is><t>' . $this->xml((string) $value) . '</t></is></c>';
            }
            $xml .= '</row>';
        }

        return $xml . '</sheetData></worksheet>';
    }

    private function docxDocument(PsfmQaCycle $cycle): string
    {
        $paragraphs = [
            'PSFM Admin QA Hub Governance Report',
            'Cycle UID: ' . $cycle->cycle_uid,
            'Task: ' . $cycle->task_title,
            'Status: ' . $cycle->status,
        ];

        foreach ($this->rows($cycle) as $row) {
            $paragraphs[] = implode(' | ', $row);
        }

        $body = collect($paragraphs)
            ->map(fn (string $line): string => '<w:p><w:r><w:t>' . $this->xml($line) . '</w:t></w:r></w:p>')
            ->implode('');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>' . $body . '</w:body></w:document>';
    }

    private function xlsxContentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>';
    }

    private function xlsxRootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>';
    }

    private function xlsxWorkbook(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="QA Hub Report" sheetId="1" r:id="rId1"/></sheets></workbook>';
    }

    private function xlsxWorkbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>';
    }

    private function docxContentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>';
    }

    private function docxRootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>';
    }

    private function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
