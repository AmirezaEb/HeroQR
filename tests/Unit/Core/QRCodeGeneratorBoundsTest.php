<?php

declare(strict_types=1);

namespace HeroQR\Tests\Unit\Core;

use HeroQR\Core\QRCodeGenerator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class QRCodeGeneratorBoundsTest extends TestCase
{
    #[Test]
    public function itRejectsSizeAboveMaximum(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Size cannot exceed 4096.');

        (new QRCodeGenerator())->setSize(4097);
    }

    #[Test]
    public function itRejectsMarginAboveMaximum(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Margin cannot exceed 1000.');

        (new QRCodeGenerator())->setMargin(1001);
    }

    #[Test]
    public function itGeneratesCustomPngWithBlockSizeModeNoneWithinSafeMemory(): void
    {
        $qr = (new QRCodeGenerator())
            ->setData('https://github.com/AmirezaEb/HeroQR')
            ->setSize(800)
            ->setBlockSizeMode('none')
            ->generate('png', ['Shape' => 'S2', 'Marker' => 'M2', 'Cursor' => 'C2']);

        $png = $qr->getString();

        $this->assertNotEmpty($png);
        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
    }
}
