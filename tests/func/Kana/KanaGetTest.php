<?php

declare(strict_types=1);

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Document\Kana;

/**
 * @internal
 *
 * @coversNothing
 *
 * @phpstan-import-type KanaType from Types
 */
class KanaGetTest extends ApiTestCase
{
    private const GET_SEARCH_FIXTURES = [
        'hiragana' => [
            'hiragana' => 'き',
        ],
        'hiragana_glide' => [
            'hiragana' => 'きゃ',
        ],
        'katakana' => [
            'katakana' => 'キ',
        ],
        'katakana_glide' => [
            'katakana' => 'キャ',
        ],
        'romaji' => [
            'hiragana' => 'く',
        ],
    ];
    private const GET_SORT_FIXTURES = [
        'romaji_asc' => [
            [
                'hiragana' => 'り',
            ],
            [
                'katakana' => 'ル',
            ],
            [
                'hiragana' => 'ら',
            ],
        ],
        'romaji_desc' => [
            [
                'katakana' => 'シ',
            ],
            [
                'katakana' => 'ス',
            ],
            [
                'hiragana' => 'そ',
            ],
        ],
    ];

    public static function setUpBeforeClass(): void
    {
        $fixtures = array_merge_recursive(
            array_values(self::GET_SEARCH_FIXTURES),
            ...array_values(self::GET_SORT_FIXTURES),
        );
        array_walk(
            $fixtures,
            fn (&$fixture) => $fixture['romaji'] = substr(
                'x'
                .Kana::toRomaji($fixture['hiragana'] ?? $fixture['katakana']),
                0,
                4
            )
        );
        foreach ($fixtures as $payload) {
            static::createClient()->request(
                'POST',
                '/api/cards/kana',
                [
                    'headers' => [
                        'Content-Type' => 'application/ld+json',
                    ],
                    'json' => $payload,
                ]
            );

            static::assertResponseStatusCodeSame(201);
            static::assertMatchesResourceItemJsonSchema(Kana::class);
        }
    }

    /**
     * @dataProvider searchKanaProvider
     *
     * @param list<KanaType> $expected
     */
    public function testKanaGetSearch(
        string $url,
        array $expected,
    ): void {
        $response = static::createClient()->request(
            'GET',
            '/api/cards/kana'.$url,
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json; charset=utf-8'
        );
        $content = json_decode($response->getContent(), true);

        $this->assertSame(count($expected), $content['totalItems']);
        $this->assertArraySubset(
            array_slice($expected, 0, $this->getItemsPerPage()),
            $content['member']
        );
        $this->assertMatchesResourceCollectionJsonSchema(Kana::class);
    }

    /**
     * @return array<string,array<string,list<KanaType>|string>>
     */
    public function searchKanaProvider(): array
    {
        return [
            'hiragana' => [
                'url' => '?hiragana=き&romaji=x',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['hiragana'],
                ],
            ],
            'hiragana_glide' => [
                'url' => '?hiragana=きゃ&romaji=x',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['hiragana_glide'],
                ],
            ],
            'katakana' => [
                'url' => '?katakana=キ&romaji=x',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['katakana'],
                ],
            ],
            'katakana_glide' => [
                'url' => '?katakana=キャ&romaji=x',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['katakana_glide'],
                ],
            ],
            'romaji' => [
                'url' => '?romaji=xku',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['romaji'],
                ],
            ],
            'romaji_hiragana_and_katakana' => [
                'url' => '?romaji=xki',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['hiragana'],
                    self::GET_SEARCH_FIXTURES['katakana'],
                ],
            ],
            'romaji_start' => [
                'url' => '?romaji=xK&order[romaji]=asc',
                'expected' => [
                    self::GET_SEARCH_FIXTURES['hiragana'],
                    self::GET_SEARCH_FIXTURES['katakana'],
                    self::GET_SEARCH_FIXTURES['romaji'],
                    self::GET_SEARCH_FIXTURES['hiragana_glide'],
                    self::GET_SEARCH_FIXTURES['katakana_glide'],
                ],
            ],
        ];
    }

    /**
     * @dataProvider sortKanaProvider
     *
     * @param list<KanaType> $expected
     */
    public function testKanaGetSort(
        string $url,
        array $expected,
    ): void {
        $response = static::createClient()->request(
            'GET',
            '/api/cards/kana'.$url,
        );

        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json; charset=utf-8'
        );
        $content = json_decode($response->getContent(), true);

        $this->assertSame(count($expected), $content['totalItems']);
        for ($i = 0; $i < count($expected); ++$i) {
            $this->assertArraySubset(
                $expected[$i],
                $content['member'][$i]
            );
        }
        $this->assertMatchesResourceCollectionJsonSchema(Kana::class);
    }

    /**
     * @return array<string,array<string,list<KanaType>|string>>
     */
    public function sortKanaProvider(): array
    {
        return [
            'romaji_asc' => [
                'url' => '?romaji=xr&order[romaji]=asc',
                'expected' => [
                    self::GET_SORT_FIXTURES['romaji_asc'][2],
                    self::GET_SORT_FIXTURES['romaji_asc'][0],
                    self::GET_SORT_FIXTURES['romaji_asc'][1],
                ],
            ],
            'romaji_desc' => [
                'url' => '?romaji=xs&order[romaji]=desc',
                'expected' => [
                    self::GET_SORT_FIXTURES['romaji_desc'][1],
                    self::GET_SORT_FIXTURES['romaji_desc'][2],
                    self::GET_SORT_FIXTURES['romaji_desc'][0],
                ],
            ],
        ];
    }

    public function testKanaGetOneKana(): string
    {
        $response = static::createClient()->request(
            'GET',
            'api/cards/kana?romaji=x&katakana='
            .self::GET_SEARCH_FIXTURES['katakana_glide']['katakana']
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json; charset=utf-8'
        );

        $content = json_decode($response->getContent(), true);
        $this->assertSame(1, $content['totalItems']);
        $this->assertArraySubset(
            self::GET_SEARCH_FIXTURES['katakana_glide'],
            $content['member'][0]
        );
        $this->assertMatchesResourceCollectionJsonSchema(Kana::class);

        return $content['member'][0]['@id'];
    }

    /**
     * @depends testKanaGetOneKana
     */
    public function testKanaGetOneKanaByCode(string $code): void
    {
        $response = static::createClient()->request(
            'GET',
            $code
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json; charset=utf-8'
        );
        $content = json_decode($response->getContent(), true);

        $this->assertArrayNotHasKey('totalItems', $content);
        $this->assertJsonContains(
            self::GET_SEARCH_FIXTURES['katakana_glide']
        );

        $this->assertMatchesResourceItemJsonSchema(Kana::class);
    }

    public function testKanaGetUnknown(): void
    {
        static::createClient()->request(
            'GET',
            '/api/cards/kana/dummy',
        );

        $this->assertResponseStatusCodeSame(404);
    }

    /**
     * @dataProvider emptyCollectionProvider
     */
    public function testKanaGetEmptyCollection(string $url): void
    {
        static::createClient()->request(
            'GET',
            '/api/cards/kana'.$url,
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json; charset=utf-8'
        );

        $this->assertJsonContains([
            '@type' => 'Collection',
            'totalItems' => 0,
        ]);
    }

    /**
     * @return array<array<string>>
     */
    public function emptyCollectionProvider(): array
    {
        return [
            'field' => ['?romaji=dummy'],
        ];
    }

    public function testKanaGetPagination(): void
    {
        $totalItems = count(
            array_merge_recursive(
                array_values(self::GET_SEARCH_FIXTURES),
                ...array_values(self::GET_SORT_FIXTURES),
            )
        );
        $itemsPerPage = $this->getItemsPerPage();
        $lastPage = ceil($totalItems / $itemsPerPage);

        $response = static::createClient()->request(
            'GET',
            '/api/cards/kana?romaji=x',
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json; charset=utf-8'
        );
        $this->assertJsonContains([
            '@type' => 'Collection',
            'totalItems' => $totalItems,
            'view' => [
                '@type' => 'PartialCollectionView',
                'first' => '/api/cards/kana?romaji=x&page=1',
                'last' => '/api/cards/kana?romaji=x&page='.$lastPage,
                'next' => '/api/cards/kana?romaji=x&page=2',
            ],
        ]);
        $content = json_decode($response->getContent(), true);
        $this->assertCount($itemsPerPage, $content['member']);

        $response = static::createClient()->request(
            'GET',
            '/api/cards/kana?romaji=x&order[romaji]=desc&page=2',
        );
        $this->assertResponseStatusCodeSame(200);
        $content = json_decode($response->getContent(), true);
        $this->assertCount($itemsPerPage, $content['member']);
        $this->assertArraySubset(
            self::GET_SORT_FIXTURES['romaji_asc'][2],
            $content['member'][0]
        );

        // client-side pagination options should be disabled
        $response = static::createClient()->request(
            'GET',
            '/api/cards/kana?romaji=x&pagination=false',
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertJsonContains([
            '@type' => 'Collection',
            'totalItems' => $totalItems,
        ]);
        $content = json_decode($response->getContent(), true);
        $this->assertCount($itemsPerPage, $content['member']);

        $response = static::createClient()->request(
            'GET',
            '/api/cards/kana?romaji=x&itemsPerPage=1',
        );
        $this->assertResponseStatusCodeSame(200);
        $this->assertJsonContains([
            '@type' => 'Collection',
            'totalItems' => $totalItems,
        ]);
        $content = json_decode($response->getContent(), true);
        $this->assertCount($itemsPerPage, $content['member']);
    }

    private function getItemsPerPage(): int
    {
        return (int) $_ENV['ITEMS_PER_PAGE'];
    }
}
