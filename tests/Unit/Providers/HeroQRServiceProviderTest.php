<?php

declare(strict_types=1);

namespace Illuminate\Support {
    if (!class_exists(ServiceProvider::class)) {
        abstract class ServiceProvider
        {
            public function __construct(protected mixed $app) {}
        }
    }
}

namespace HeroQR\Tests\Unit\Providers {

    use HeroQR\Core\QRCodeGenerator;
    use HeroQR\Providers\HeroQRServiceProvider;
    use PHPUnit\Framework\Attributes\Test;
    use PHPUnit\Framework\TestCase;

    class HeroQRServiceProviderTest extends TestCase
    {
        #[Test]
        public function itBindsFreshQRCodeGeneratorInstancePerResolution(): void
        {
            $container = new class {
                private array $bindings = [];
                private array $instances = [];

                public function singleton(string $abstract, callable $concrete): void
                {
                    $this->bindings[$abstract] = ['concrete' => $concrete, 'shared' => true];
                }

                public function bind(string $abstract, callable $concrete): void
                {
                    $this->bindings[$abstract] = ['concrete' => $concrete, 'shared' => false];
                }

                public function make(string $abstract): mixed
                {
                    $entry = $this->bindings[$abstract];
                    if ($entry['shared']) {
                        return $this->instances[$abstract] ??= ($entry['concrete'])($this);
                    }

                    return ($entry['concrete'])($this);
                }
            };

            $provider = new HeroQRServiceProvider($container);
            $provider->register();

            /** @var QRCodeGenerator $first */
            $first = $container->make(QRCodeGenerator::class);
            $first->setData('https://user-a.example.com')->setSize(300)->setLabel('User A');

            /** @var QRCodeGenerator $second */
            $second = $container->make(QRCodeGenerator::class);

            $this->assertNotSame($first, $second);
            $this->assertSame('https://github.com/AmirezaEb/HeroQR', $second->getData());
            $this->assertSame(800, $second->getSize());
            $this->assertSame('', $second->getLabel());
        }
    }
}
