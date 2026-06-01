<?php

namespace App\Helpers;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QRCodeHelper
{
    /**
     * Generate an SVG QR code from the given data.
     */
    public static function generate(string $data, int $size = 150): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'svgViewBoxSize' => $size,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 5,
            'imageBase64' => false,
        ]);

        $qrcode = new QRCode($options);
        return $qrcode->render($data);
    }

    /**
     * Generate a QR code as a base64-encoded SVG data URI.
     */
    public static function generateDataUri(string $data, int $size = 150): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'svgViewBoxSize' => $size,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 5,
            'imageBase64' => true,
        ]);

        $qrcode = new QRCode($options);
        return $qrcode->render($data);
    }
}
