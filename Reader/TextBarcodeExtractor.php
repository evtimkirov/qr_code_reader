<?php

use Smalot\PdfParser\Parser;

/**
 * Text extractor - for barcodes, which are in text format in the PDF document
 */
class TextBarcodeExtractor implements BarcodeExtractorInterface {

    /**
     * Extract by reading the text from the PDF file
     *
     * @param string $pdfPath
     * @return array
     * @throws Exception
     */
    public function extract(string $pdfPath): array {
        $parser = new Parser();
        $pdf = $parser->parseFile($pdfPath);
        $text = $pdf->getText();

        // Detects the Code128 / Code39 string types
        preg_match_all('/[A-Z0-9]{8,}/', $text, $matches);

        return $matches[0] ?? [];
    }
}
