<?php

namespace App\Services;

use App\Models\CompletionCertificate;

class PdfCertificateBuilder
{
    public function build(CompletionCertificate $cert): string
    {
        $name = $this->pdfText($cert->recipient_name);
        $program = $this->pdfText($cert->program_label);
        $no = $this->pdfText($cert->certificate_no);
        $date = $this->pdfText(optional($cert->issued_on)->toFormattedDateString() ?: '');

        $lines = [
            'CERTIFICATE OF COMPLETION',
            'Clean Pathways',
            $program,
            'This certifies that',
            $name,
            'has completed the required discipleship curriculum.',
            'Certificate No. '.$no,
            'Issued '.$date,
        ];

        $content = "BT /F1 18 Tf 72 720 Td (".$lines[0].") Tj ET\n";
        $content .= "BT /F1 12 Tf 72 690 Td (".$lines[1].") Tj ET\n";
        $content .= "BT /F1 11 Tf 72 670 Td (".$lines[2].") Tj ET\n";
        $content .= "BT /F1 11 Tf 72 640 Td (".$lines[3].") Tj ET\n";
        $content .= "BT /F1 16 Tf 72 610 Td (".$lines[4].") Tj ET\n";
        $content .= "BT /F1 11 Tf 72 580 Td (".$lines[5].") Tj ET\n";
        $content .= "BT /F1 10 Tf 72 540 Td (".$lines[6].") Tj ET\n";
        $content .= "BT /F1 10 Tf 72 520 Td (".$lines[7].") Tj ET\n";

        $objects = [];
        $objects[] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>';
        $objects[] = '<< /Length '.strlen($content)." >>\nstream\n".$content."endstream";
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $i => $obj) {
            $offsets[$i + 1] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n".$obj."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1).' /Root 1 0 R >>'."\n";
        $pdf .= "startxref\n".$xref."\n%%EOF";

        return $pdf;
    }

    private function pdfText(string $value): string
    {
        $value = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);

        return preg_replace('/[^\x20-\x7E]/', '?', $value) ?? '';
    }
}
