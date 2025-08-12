# QR code reader
Read the QR code from PDF or PNG files

## How to run
* Run `docker build -t php-barcode-reader .` to build the container
* Run `docker run --rm -v $(pwd):/app php-barcode-reader` to execute the script

## How to switch from PDF to PNG
* Open the `read_barcodes.php` file
* Change the `$file = __DIR__ . '/resources/pdf/sample.pdf';` to `$file = __DIR__ . '/resources/png/sample.png';`
