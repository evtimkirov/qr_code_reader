<?php

/**
 * Common extractor interface
 */
interface BarcodeExtractorInterface {
    public function extract(string $pdfPath): array;
}
