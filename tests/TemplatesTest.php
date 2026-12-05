<?php

declare(strict_types=1);

namespace KolaySms\Tests;

use KolaySms\Client;
use KolaySms\Module\Templates;
use PHPUnit\Framework\TestCase;

final class TemplatesTest extends TestCase
{
    public function testRenderReplacesPlaceholders(): void
    {
        $out = Templates::render('Hello {firstname}, order #{order_id}', [
            'firstname' => 'Ayşe',
            'order_id' => 42,
        ]);
        self::assertSame('Hello Ayşe, order #42', $out);
    }

    public function testHideOtp(): void
    {
        self::assertSame('[OTP message hidden]', Templates::hideOtp('otp', 'Your code is 123456'));
        self::assertSame('Hello', Templates::hideOtp('order_status', 'Hello'));
    }

    public function testBundledClientDefaultsAsciiOn(): void
    {
        $transport = new FakeTransport();
        $client = new Client('t', [], $transport);
        self::assertTrue($client->isAsciiMode());
        $client->send('905321234567', 'Çiğ');
        self::assertSame('Cig', $transport->lastFields()['mesaj']);
    }
}
