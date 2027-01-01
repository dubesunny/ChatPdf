<?php

namespace App\Services;

use RuntimeException;
use Smalot\PdfParser\Parser;

use function PHPUnit\Framework\fileExists;

class PdfTextExtractor
{
    public function extract(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new RuntimeException('PDF file not found.');
        }

        $parser = new Parser();

        $pdf = $parser->parseFile($filePath);

        $pages = $pdf->getPages();

        $extractedPages = [];

        foreach ($pages as $index => $page) {
            $extractedPages[] = [
                'page_number' => $index + 1,
                'content' => trim($page->getText())
            ];
        }

        return $extractedPages;
    }
}
