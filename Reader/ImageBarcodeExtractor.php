<?php

use Zxing\QrReader;

/**
 * Image extractor - convert the PDF pages into a PNG and scan for the barcodes
 */
class ImageBarcodeExtractor implements BarcodeExtractorInterface {
    /**
     * Extract by reading the image
     *
     * @param string $pdfPath
     * @return array
     * @throws ImagickException
     */
    public function extract(string $pdfPath): array {
        $barcodes = [];
        $imagick = new Imagick();
        $imagick->setResolution(300, 300); // Reading resolution
        $imagick->readImage($pdfPath);

        foreach ($imagick as $pageNumber => $page) {
            $page->setImageFormat('png');
            $tmpImg = sys_get_temp_dir() . "/page_{$pageNumber}.png";
            $page->writeImage($tmpImg);

            $qrcode = new QrReader($tmpImg);
            $decoded = $qrcode->text();
            if ($decoded) {
                $barcodes[] = $decoded;
            }

            unlink($tmpImg);
        }

        $imagick->clear();

        return $barcodes;
    }
}
