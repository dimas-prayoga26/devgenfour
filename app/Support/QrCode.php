<?php

namespace App\Support;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Draws QR codes as SVG, which stays sharp at any size on a printed certificate.
 */
final class QrCode
{
    /**
     * Render the content as an SVG QR code in a data URI, ready for an image's src.
     *
     * The code has no margin because the certificate draws its own white box around it, and error correction
     * level M keeps a printed code readable when it is slightly smudged or creased.
     */
    public static function svgDataUri(string $content): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(300, 0), new SvgImageBackEnd));
        $svg = $writer->writeString($content, Encoder::DEFAULT_BYTE_MODE_ENCODING, ErrorCorrectionLevel::M());

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
