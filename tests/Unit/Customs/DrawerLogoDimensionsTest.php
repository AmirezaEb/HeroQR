<?php

declare(strict_types=1);

namespace HeroQR\Tests\Unit\Customs;

use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use HeroQR\Contracts\Customs\Drawers\AbstractDrawer;
use HeroQR\Contracts\Customs\Drawers\PngDrawer;
use HeroQR\Contracts\Customs\Drawers\SvgDrawer;
use HeroQR\Core\QRCodeGenerator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DrawerLogoDimensionsTest extends TestCase
{
    public static function blockSizeModeProvider(): array
    {
        return [
            'margin' => [RoundBlockSizeMode::Margin],
            'enlarge' => [RoundBlockSizeMode::Enlarge],
            'shrink' => [RoundBlockSizeMode::Shrink],
            'none' => [RoundBlockSizeMode::None],
        ];
    }

    #[Test]
    #[DataProvider('blockSizeModeProvider')]
    public function itCalculatesAccurateLogoBlockFootprintAcrossAllModes(RoundBlockSizeMode $mode): void
    {
        $logoPath = __DIR__ . '/../../../assets/Markers/Marker-1.png';
        $logo = new Logo($logoPath, 180, 180);

        $qrCode = new QrCode(
            data: 'https://github.com/AmirezaEb/HeroQR',
            size: 800,
            margin: 10,
            roundBlockSizeMode: $mode
        );

        $matrix = (new PngWriter())->write($qrCode)->getMatrix();
        $expectedMinBlocks = (int)ceil(180 / $matrix->getBlockSize());

        $ref = new \ReflectionMethod(AbstractDrawer::class, 'prepareLogoDimensions');
        $ref->setAccessible(true);

        [$pngW, $pngH] = $ref->invoke(null, $logo, $qrCode->getData(), $matrix->getBlockCount(), $matrix->getBlockSize(), PngDrawer::class);
        [$svgW, $svgH] = $ref->invoke(null, $logo, $qrCode->getData(), $matrix->getBlockCount(), $matrix->getBlockSize(), SvgDrawer::class);

        $this->assertSame($expectedMinBlocks, $pngW);
        $this->assertSame($expectedMinBlocks, $pngH);
        $this->assertSame($expectedMinBlocks, $svgW);
        $this->assertSame($expectedMinBlocks, $svgH);
    }

    #[Test]
    public function itGeneratesCustomPngAndSvgWithLargeLogoWithoutErrors(): void
    {
        $logoPath = __DIR__ . '/../../../assets/Markers/Marker-1.png';

        $png = (new QRCodeGenerator())
            ->setSize(800)
            ->setLogo($logoPath, 180)
            ->generate('png', ['Shape' => 'S2', 'Marker' => 'M2', 'Cursor' => 'C2'])
            ->getString();

        $svg = (new QRCodeGenerator())
            ->setSize(800)
            ->setLogo($logoPath, 180)
            ->generate('svg', ['Shape' => 'S2', 'Marker' => 'M2', 'Cursor' => 'C2'])
            ->getString();

        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
        $this->assertStringContainsString('<svg', $svg);
    }
}
