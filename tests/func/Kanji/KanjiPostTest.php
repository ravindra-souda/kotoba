<?php

declare(strict_types=1);

namespace App\Tests;

use ApiPlatform\Test\ApiTestCase;
use App\Document\Kanji;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpClient\Exception\ClientException;

/**
 * @phpstan-import-type KanjiType from Types
 *
 * @internal
 */
#[CoversNothing]
class KanjiPostTest extends ApiTestCase
{
    use Trait\BuildProviderTrait;

    private const POST_COMPLETE_VALID_KANJI = [
        'kanji' => [
            'kanji' => '人',
            'meaning' => [
                'en' => ['    person; human '],
                'fr' => ['  personne; humain    '],
            ],
            'kunyomi' => ['   hito', 'hitori', 'hitoto  '],
            'onyomi' => ['  jin', 'nin  '],
        ],
        'kanji_kana' => [
            'kanji' => '水',
            'meaning' => [
                'en' => [' water   '],
            ],
            'kunyomi' => ['  みず'],
            'onyomi' => ['  スイ'],
        ],
        'kanji_mixed' => [
            'kanji' => '日',
            'meaning' => [
                'en' => ['   day', ' sun', 'Japan  '],
            ],
            'kunyomi' => ['  hi', ' び  ', 'か   '],
            'onyomi' => ['  ニチ  ', ' jitsu   '],
        ],
        'long_wovel' => [
            'kanji' => '週',
            'meaning' => [
                'en' => ['    week '],
            ],
            'onyomi' => ['  shū  '],
        ],
        'kokuji_without_onyomi' => [
            'kanji' => '込',
            'meaning' => [
                'en' => ['    crowded; mixture; in bulk; included '],
            ],
            'kunyomi' => ['  ko  '],
        ],
    ];

    private const POST_COMPLETE_EXPECTED_KANJI = [
        'kanji' => [
            [
                'kanji' => '人',
                'meaning' => [
                    'en' => ['person; human'],
                    'fr' => ['personne; humain'],
                ],
                'kunyomi' => ['ひと', 'ひとり', 'ひとと'],
                'onyomi' => ['ジン', 'ニン'],
            ], 'person',
        ],
        'kanji_kana' => [
            [
                'kanji' => '水',
                'meaning' => [
                    'en' => ['water'],
                ],
                'kunyomi' => ['みず'],
                'onyomi' => ['スイ'],
            ], 'water',
        ],
        'kanji_mixed' => [
            [
                'kanji' => '日',
                'meaning' => [
                    'en' => ['day', 'sun', 'japan'],
                ],
                'kunyomi' => ['ひ', 'び', 'か'],
                'onyomi' => ['ニチ', 'ジツ'],
            ], 'day',
        ],
        'long_wovel' => [
            [
                'kanji' => '週',
                'meaning' => [
                    'en' => ['week'],
                ],
                'onyomi' => ['シュウ'],
            ], 'week',
        ],
        'kokuji_without_onyomi' => [
            [
                'kanji' => '込',
                'meaning' => [
                    'en' => ['crowded; mixture; in bulk; included'],
                ],
                'kunyomi' => ['こ'],
            ], 'crowded',
        ],
    ];

    private const POST_MINIMAL_VALID_KANJI = [
        'kanji' => '犬',
        'meaning' => [
            'en' => ['dog'],
        ],
        'kunyomi' => ['inu'],
        'onyomi' => ['ken'],
    ];

    private const POST_INVALID_KANJI = [
        'kanji_maxlength' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'kanji' => '犬猫',
            ],
            'message' => 'kanji: '.Kanji::VALIDATION_ERR_KANJI,
        ],
        'kanji_written_in_romaji' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'kanji' => 'kanji',
            ],
            'message' => 'kanji: '.Kanji::VALIDATION_ERR_KANJI,
        ],
        'meaning_mandatory_lang_missing' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'meaning' => [
                    'fr' => ['chien'],
                ],
            ],
            'message' => [
                'text' => 'meaning: '.Kanji::VALIDATION_ERR_MEANING[1],
                'values' => Kanji::ALLOWED_LANGS[0],
            ],
        ],
        'meaning_lang_unknown' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'meaning' => [
                    'en' => ['dog'],
                    'dummy' => ['🂡🂱🃁🃑'],
                ],
            ],
            'message' => [
                'text' => 'meaning: '.Kanji::VALIDATION_ERR_MEANING[2],
                'values' => Kanji::ALLOWED_LANGS,
            ],
        ],
        'meaning_empty' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'meaning' => [
                    'en' => [''],
                ],
            ],
            'message' => 'meaning: '.Kanji::VALIDATION_ERR_MEANING[3],
        ],
        'meaning_invalid' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'meaning' => [
                    'en' => 'dog',
                ],
            ],
            'message' => 'meaning: '.Kanji::VALIDATION_ERR_MEANING[3],
        ],
        'jlpt_min' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'jlpt' => 0,
            ],
            'message' => 'jlpt: '.Kanji::VALIDATION_ERR_JLPT,
        ],
        'jlpt_max' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'jlpt' => 6,
            ],
            'message' => 'jlpt: '.Kanji::VALIDATION_ERR_JLPT,
        ],
        'kanji_kunyomi_onyomi_empty' => [
            'payload' => [
                ...self::POST_MINIMAL_VALID_KANJI,
                'kunyomi' => [''],
                'onyomi' => [],
            ],
            'message' => 'kunyomi: '
                .Kanji::VALIDATION_ERR_NO_KUNYOMI_NOR_ONYOMI
                .PHP_EOL
                .'onyomi: '
                .Kanji::VALIDATION_ERR_NO_KUNYOMI_NOR_ONYOMI,
        ],
        'kanji_kunyomi_in_katakana' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'kunyomi' => ['ひと', 'ひとり', 'ヒトト'],
            ],
            'message' => 'kunyomi[2]: '.Kanji::VALIDATION_ERR_KUNYOMI,
        ],
        'kanji_kunyomi_in_kanji' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'kunyomi' => ['ひと', '人', 'ひとり'],
            ],
            'message' => 'kunyomi[1]: '.Kanji::VALIDATION_ERR_KUNYOMI,
        ],
        'kanji_kunyomi_romaji_mixed' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'kunyomi' => ['ひaと', 'ひとり'],
            ],
            'message' => 'kunyomi[0]: '.Kanji::VALIDATION_ERR_KUNYOMI,
        ],
        'kanji_kunyomi_katakana_mixed' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'kunyomi' => ['ひと', 'ひとリ'],
            ],
            'message' => 'kunyomi[1]: '.Kanji::VALIDATION_ERR_KUNYOMI,
        ],
        'kanji_kunyomi_kanji_mixed' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'kunyomi' => ['ひと', '人とり'],
            ],
            'message' => 'kunyomi[1]: '.Kanji::VALIDATION_ERR_KUNYOMI,
        ],
        'kanji_onyomi_in_hiragana' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'onyomi' => ['じん', 'ニン'],
            ],
            'message' => 'onyomi[0]: '.Kanji::VALIDATION_ERR_ONYOMI,
        ],
        'kanji_oyomi_in_kanji' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'onyomi' => ['ジン', '人'],
            ],
            'message' => 'onyomi[1]: '.Kanji::VALIDATION_ERR_ONYOMI,
        ],
        'kanji_onyomi_romaji_mixed' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'onyomi' => ['ジン', 'nン'],
            ],
            'message' => 'onyomi[1]: '.Kanji::VALIDATION_ERR_ONYOMI,
        ],
        'kanji_onyomi_hiragana_mixed' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'onyomi' => ['ジン', 'にン'],
            ],
            'message' => 'onyomi[1]: '.Kanji::VALIDATION_ERR_ONYOMI,
        ],
        'kanji_onyomi_kanji_mixed' => [
            'payload' => [
                ...self::POST_COMPLETE_VALID_KANJI['kanji'],
                'onyomi' => ['ジン', 'ニ人'],
            ],
            'message' => 'onyomi[1]: '.Kanji::VALIDATION_ERR_ONYOMI,
        ],
    ];

    /**
     * @param KanjiType $payload
     * @param KanjiType $expected
     */
    #[DataProvider('validKanjiProvider')]
    public function testKanjiPostValid(
        array $payload,
        array $expected,
        string $code,
    ): void {
        $response = static::createClient()->request(
            'POST',
            '/api/cards/kanji',
            [
                'headers' => ['Content-Type' => 'application/ld+json'],
                'json' => $payload,
            ]
        );

        $this->assertResponseStatusCodeSame(201);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/ld+json'
        );
        $this->assertJsonContains($expected);
        $this->assertMatchesResourceItemJsonSchema(Kanji::class);

        $content = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('createdAt', $content);
        $this->assertStringStartsWith(date('Y-m-d'), $content['createdAt']);
        $this->assertMatchesRegularExpression(
            '/\d+-'.$code.'/',
            $content['code']
        );
    }

    /**
     * @return array<string,array<KanjiType|string>>
     */
    public static function validKanjiProvider(): array
    {
        $provider = [];

        foreach (self::POST_COMPLETE_VALID_KANJI as $key => $value) {
            $expected = self::POST_COMPLETE_EXPECTED_KANJI[$key];
            $provider[$key] = [$value, ...$expected];
        }

        return $provider;
    }

    /**
     * @param KanjiType $payload
     */
    #[DataProvider('invalidKanjiProvider')]
    public function testKanjiPostInvalid(array $payload, string $message): void
    {
        $this->expectException(ClientException::class);
        $this->expectExceptionMessage($message);

        $response = static::createClient()->request(
            'POST',
            '/api/cards/kanji',
            [
                'headers' => ['Content-Type' => 'application/ld+json'],
                'json' => $payload,
            ]
        );

        $this->assertResponseStatusCodeSame(422);
        $this->assertResponseHeaderSame(
            'content-type',
            'application/problem+json'
        );

        // needed to trigger the exception
        $content = json_decode($response->getContent(), true);
    }

    /**
     * @return array<string,array<KanjiType|string>>
     */
    public static function invalidKanjiProvider(): array
    {
        return self::buildPostProvider(self::POST_INVALID_KANJI);
    }
}
