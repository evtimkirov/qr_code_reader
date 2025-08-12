<?php

/**
 * Facade that combinate all the available extractors
 */
class BarcodeReaderFacade {
    public function __construct(private $extractors) {}

    /**
     * Read the entire PDF
     *
     * @param string $pdfPath
     * @return array
     */
    public function readAll(string $pdfPath): array {
        $allBarcodes = [];
        foreach ($this->extractors as $extractor) {
            $allBarcodes = array_merge($allBarcodes, $extractor->extract($pdfPath));
        }

        return array_unique($allBarcodes);
    }
}
