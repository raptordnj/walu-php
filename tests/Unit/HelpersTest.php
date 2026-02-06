<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    public function testDataGetAndSet(): void
    {
        $data = ['user' => ['name' => 'Walu']];

        $this->assertSame('Walu', data_get($data, 'user.name'));
        $this->assertNull(data_get($data, 'user.email'));

        data_set($data, 'user.email', 'walu@example.com');
        $this->assertSame('walu@example.com', data_get($data, 'user.email'));
    }

    public function testBlankFilled(): void
    {
        $this->assertTrue(blank(''));
        $this->assertTrue(blank(null));
        $this->assertTrue(blank([]));
        $this->assertFalse(blank('ok'));

        $this->assertTrue(filled('ok'));
        $this->assertFalse(filled(''));
    }

    public function testOptional(): void
    {
        $obj = (object) ['name' => 'Walu'];
        $this->assertSame('Walu', optional($obj)->name);
        $this->assertNull(optional(null)->name);
    }
}
