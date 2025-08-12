<?php

ini_set('memory_limit', '1G');

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/Reader/BarcodeExtractorInterface.php';
require __DIR__ . '/Reader/TextBarcodeExtractor.php';
require __DIR__ . '/Reader/ImageBarcodeExtractor.php';
require __DIR__ . '/Reader/BarcodeReaderFacade.php';

$file = __DIR__ . '/resources/pdf/sample.pdf';

$reader = new BarcodeReaderFacade([
    new TextBarcodeExtractor(),
    new ImageBarcodeExtractor(),
]);

$barcodes = $reader->readAll($file);

echo "Barcode seeking:\n";
print_r($barcodes);
