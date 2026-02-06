<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Walu\Core\Request;

final class RequestTest extends TestCase
{
    public function testJsonPayloadParsing(): void
    {
        $request = Request::create(
            '/api',
            'POST',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['name' => 'Walu'], JSON_THROW_ON_ERROR)
        );

        $this->assertSame('POST', $request->method());
        $this->assertSame('Walu', $request->input('name'));
        $this->assertSame(['name' => 'Walu'], $request->json());
    }

    public function testAllMergesQueryAndJson(): void
    {
        $request = Request::create(
            '/search',
            'GET',
            ['q' => 'walu'],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['page' => 2], JSON_THROW_ON_ERROR)
        );

        $all = $request->all();
        $this->assertSame('walu', $all['q']);
        $this->assertSame(2, $all['page']);
    }
}
