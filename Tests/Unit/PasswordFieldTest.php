<?php

declare(strict_types=1);

namespace Tests\Unit;

use Codeception\Test\Unit;
use Input\PasswordField;

final class PasswordFieldTest extends Unit
{
    public function testReadsThePlainFieldAsTyped(): void
    {
        $this->assertSame('correct horse battery', PasswordField::read(['pass' => 'correct horse battery'], 'pass'));
    }

    public function testDecodesTheHexField(): void
    {
        $this->assertSame('abc', PasswordField::read(['pass_hex' => bin2hex('abc')], 'pass'));
    }

    public function testDecodesAPasswordTheFirewallRefuses(): void
    {
        $password = 'x$abc(x)y';
        $this->assertSame($password, PasswordField::read(['pass_hex' => bin2hex($password)], 'pass'));
    }

    public function testDecodesMultiByteUtf8(): void
    {
        $password = "pässwörd-日本語-🔑";
        $this->assertSame($password, PasswordField::read(['pass_hex' => bin2hex($password)], 'pass'));
    }

    public function testHexUpperCaseIsAccepted(): void
    {
        $this->assertSame('abc', PasswordField::read(['pass_hex' => '616263'], 'pass'));
        $this->assertSame("\xAB", PasswordField::read(['pass_hex' => 'AB'], 'pass'));
    }

    public function testBadHexGivesEmptyAndNeverTheLeftoverPlainField(): void
    {
        foreach (['', 'abc', 'zz', '61 62', ['61']] as $bad) {
            $this->assertSame('', PasswordField::read(['pass_hex' => $bad, 'pass' => 'plain'], 'pass'));
        }
    }

    public function testAPlainPasswordThatLooksLikeHexIsNotDecoded(): void
    {
        $this->assertSame('deadbeef', PasswordField::read(['pass' => 'deadbeef'], 'pass'));
    }

    public function testTheHexFieldWinsOverThePlainOne(): void
    {
        $this->assertSame('abc', PasswordField::read(['pass' => 'plain', 'pass_hex' => bin2hex('abc')], 'pass'));
    }

    public function testMissingOrNonStringGivesEmpty(): void
    {
        $this->assertSame('', PasswordField::read([], 'pass'));
        $this->assertSame('', PasswordField::read(['pass' => ['x']], 'pass'));
        $this->assertSame('', PasswordField::read(null, 'pass'));
    }
}
