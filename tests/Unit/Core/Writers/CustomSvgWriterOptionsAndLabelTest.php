<?php

declare(strict_types=1);

namespace HeroQR\Tests\Unit\Core\Writers;

use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use HeroQR\Core\QRCodeGenerator;
use HeroQR\Core\Writers\CustomSvgWriter;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CustomSvgWriterOptionsAndLabelTest extends TestCase
{
    #[Test]
    public function itRespectsRequestedSizeAndRendersLabelInCustomSvg(): void
    {
        $qr = (new QRCodeGenerator())
            ->setSize(800)
            ->setLabel('Hello SVG')
            ->generate('svg', ['Shape' => 'S2', 'Marker' => 'M2', 'Cursor' => 'C2']);

        $svg = $qr->getString();

        $this->assertStringContainsString('width="820px"', $svg);
        $this->assertStringContainsString('Hello SVG', $svg);
        $this->assertStringContainsString('<text', $svg);
    }

    #[Test]
    public function itRespectsExcludeWidthAndHeightAndCentersLogo(): void
    {
        $logoPath = __DIR__ . '/../../../../assets/Markers/Marker-1.png';
        $qrCode = new QrCode(data: 'https://github.com/AmirezaEb/HeroQR', size: 800, margin: 10);
        $logo = new Logo($logoPath, 80, 80);

        $writer = new CustomSvgWriter('M2', 'C2', 'S2');
        $svg = $writer->write($qrCode, $logo, null, ['exclude_svg_width_and_height' => true])->getString();

        $this->assertDoesNotMatchRegularExpression('/<svg[^>]*\swidth="/', $svg);
        $this->assertDoesNotMatchRegularExpression('/<svg[^>]*\sheight="/', $svg);
        $this->assertStringContainsString('x="370" y="370"', $svg);
    }
}
