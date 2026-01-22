<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mock/exams/{id}.pdf', function (string $id) {
    $content = "%PDF-1.4\n"
        . "1 0 obj\n"
        . "<< /Type /Catalog /Pages 2 0 R >>\n"
        . "endobj\n"
        . "2 0 obj\n"
        . "<< /Type /Pages /Kids [3 0 R] /Count 1 >>\n"
        . "endobj\n"
        . "3 0 obj\n"
        . "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 300 200] /Contents 4 0 R >>\n"
        . "endobj\n"
        . "4 0 obj\n"
        . "<< /Length 55 >>\n"
        . "stream\n"
        . "BT /F1 12 Tf 20 120 Td (Mock Exam PDF: {$id}) Tj ET\n"
        . "endstream\n"
        . "endobj\n"
        . "xref\n"
        . "0 5\n"
        . "0000000000 65535 f \n"
        . "0000000010 00000 n \n"
        . "0000000061 00000 n \n"
        . "0000000112 00000 n \n"
        . "0000000201 00000 n \n"
        . "trailer\n"
        . "<< /Size 5 /Root 1 0 R >>\n"
        . "startxref\n"
        . "300\n"
        . "%%EOF\n";

    return response($content, 200, [
        'Content-Type' => 'application/pdf',
    ]);
});

Route::get('/mock/listening.mp3', function () {
    return response('', 200, [
        'Content-Type' => 'audio/mpeg',
    ]);
});
