<?php

declare(strict_types=1);

namespace HeroQR\Tests\Unit\DataTypes;

use HeroQR\DataTypes\PhoneValidator;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PhoneValidatorNumberParseExceptionTest extends TestCase
{
    #[Test]
    #[RunInSeparateProcess]
    public function itReturnsFalseWhenLibphonenumberThrowsNumberParseException(): void
    {
        if (!class_exists(\libphonenumber\NumberParseException::class)) {
            eval('namespace libphonenumber { class NumberParseException extends \Exception {} }');
        }

        if (!class_exists(\libphonenumber\PhoneNumberUtil::class)) {
            eval('
                namespace libphonenumber {
                    class PhoneNumberUtil {
                        public static function getInstance(): self { return new self(); }
                        public function parse(string $numberToParse, ?string $defaultRegion): mixed {
                            throw new NumberParseException("Invalid phone number");
                        }
                        public function isValidNumber(mixed $number): bool { return false; }
                    }
                }
            ');
        }

        $this->assertFalse(PhoneValidator::validate('not-a-phone'));
    }
}
