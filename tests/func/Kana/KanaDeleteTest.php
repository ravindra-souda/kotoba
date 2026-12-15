<?php

declare(strict_types=1);

namespace App\Tests;

use ApiPlatform\Test\ApiTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

/**
 * @internal
 */
#[CoversNothing]
class KanaDeleteTest extends ApiTestCase
{
    private const DELETE_VALID_KANA = [
        'katakana' => 'キ',
    ];

    public function testKanaDelete(): void
    {
        $response = static::createClient()->request(
            'POST',
            '/api/cards/kana',
            [
                'headers' => ['Content-Type' => 'application/ld+json'],
                'json' => self::DELETE_VALID_KANA,
            ]
        );
        $this->assertResponseStatusCodeSame(201);
        $_id = json_decode($response->getContent(), true)['@id'];

        // delete once and be happy
        static::createClient()->request(
            'DELETE',
            $_id,
        );
        $this->assertResponseStatusCodeSame(204);

        // delete twice and be sorry
        static::createClient()->request(
            'DELETE',
            $_id,
        );
        $this->assertResponseStatusCodeSame(404);
    }
}
