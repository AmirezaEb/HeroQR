<?php

declare(strict_types=1);

namespace HeroQR\Tests\Unit\Core\Writers;

use HeroQR\Core\QRCodeGenerator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CustomPngWriterResourceCleanupTest extends TestCase
{
    #[Test]
    public function itGeneratesRepeatedCustomPngsWithLogoWithoutMemoryGrowth(): void
    {
        $logoPath = __DIR__ . '/../../../../assets/Markers/Marker-1.png';

        // Warm up once before measuring loop delta
        (new QRCodeGenerator())
            ->setSize(300)
            ->setLogo($logoPath, 50)
            ->generate('png', ['Shape' => 'S2', 'Marker' => 'M2', 'Cursor' => 'C2'])
            ->getString();

        gc_collect_cycles();
        $memBefore = memory_get_usage(true);

        for ($i = 0; $i < 5; $i++) {
            $png = (new QRCodeGenerator())
                ->setData('https://example.com/' . $i)
                ->setSize(300)
                ->setLogo($logoPath, 50)
                ->generate('png', ['Shape' => 'S2', 'Marker' => 'M2', 'Cursor' => 'C2'])
                ->getString();

            $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
            unset($png);
        }

        gc_collect_cycles();
        $memAfter = memory_get_usage(true);

        $this->assertLessThanOrEqual(8 * 1024 * 1024, $memAfter - $memBefore);
    }
}
