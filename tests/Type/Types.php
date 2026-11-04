<?php

declare(strict_types=1);

namespace App\Tests;

// Refactor Expected and Inside types when PHPStan will support unsealed array shapes
/**
 * @phpstan-type AdjectiveType array{
 *     hiragana?: string,
 *     katakana?: string,
 *     kanji?: string,
 *     romaji?: string,
 *     jlpt?: int,
 *     inflections?: AdjectiveInflectionsType,
 *     group?: string,
 *     meaning?: MeaningType,
 * }
 * @phpstan-type AdjectiveInsideDeckType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     kanji: string,
 *     romaji: string,
 *     jlpt: int,
 *     inflections: AdjectiveInflectionsType,
 *     group: string,
 *     meaning: MeaningType,
 * }
 * @phpstan-type AdjectiveExpectedType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     kanji: string,
 *     romaji: string,
 *     jlpt: int,
 *     inflections: AdjectiveInflectionsType,
 *     group: string,
 *     meaning: MeaningType,
 *     decks: list<DeckExpectedType>,
 * }
 * @phpstan-type DeckType array{
 *     title?: string,
 *     description?: string,
 *     type?: string,
 *     color?: string,
 * }
 * @phpstan-type DeckInsideCardType array{
 *     '@id': string,
 *     '@context'?: string,
 *     title: string,
 *     description: string,
 *     type: string,
 *     color: string,
 * }
 * @phpstan-type DeckExpectedType array{
 *     '@id': string,
 *     '@context'?: string,
 *     title: string,
 *     description: string,
 *     type: string,
 *     color: string,
 *     cards: list<CardInsideDeckType>,
 * }
 * @phpstan-type KanaType array{
 *     hiragana?: string,
 *     katakana?: string,
 *     romaji?: string,
 * }
 * @phpstan-type KanaInsideDeckType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     romaji: string,
 * }
 * @phpstan-type KanaExpectedType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     romaji: string,
 *     decks: list<DeckExpectedType>,
 * }
 * @phpstan-type KanjiType array{
 *     kanji?: string,
 *     meaning?: MeaningType,
 *     kunyomi?: list<string>,
 *     onyomi?: list<string>,
 * }
 * @phpstan-type KanjiInsideDeckType array{
 *     '@id': string,
 *     '@context'?: string,
 *     kanji: string,
 *     meaning: MeaningType,
 *     kunyomi: list<string>,
 *     onyomi: list<string>,
 * }
 * @phpstan-type KanjiExpectedType array{
 *     '@id': string,
 *     '@context'?: string,
 *     kanji: string,
 *     meaning: MeaningType,
 *     kunyomi: list<string>,
 *     onyomi: list<string>,
 *     decks: list<DeckExpectedType>,
 * }
 * @phpstan-type NounType array{
 *     hiragana?: string|null,
 *     katakana?: string|null,
 *     kanji?: string,
 *     romaji?: string,
 *     bikago?: string,
 *     jlpt?: int,
 *     meaning?: MeaningType,
 * }
 * @phpstan-type NounInsideDeckType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     kanji: string,
 *     romaji: string,
 *     bikago: string,
 *     jlpt: int,
 *     meaning: MeaningType,
 * }
 * @phpstan-type NounExpectedType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     kanji: string,
 *     romaji: string,
 *     bikago: string,
 *     jlpt: int,
 *     meaning: MeaningType,
 *     decks: list<DeckExpectedType>,
 * }
 * @phpstan-type VerbType array{
 *     hiragana?: string,
 *     katakana?: string,
 *     kanji?: string,
 *     romaji?: string,
 *     group?: string,
 *     jlpt?: int,
 *     meaning?: MeaningType,
 *     inflections?: VerbInflectionsType,
 * }
 * @phpstan-type VerbInsideDeckType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     kanji: string,
 *     romaji: string,
 *     group: string,
 *     jlpt: int,
 *     meaning: MeaningType,
 *     inflections: VerbExpectedInflectionsType,
 * }
 * @phpstan-type VerbExpectedType array{
 *     '@id': string,
 *     '@context'?: string,
 *     hiragana: string,
 *     katakana: string,
 *     kanji: string,
 *     romaji: string,
 *     group: string,
 *     jlpt: int,
 *     meaning: MeaningType,
 *     inflections: VerbExpectedInflectionsType,
 *     decks: list<DeckExpectedType>,
 * }
 * @phpstan-type MeaningType = array<string,list<string>>
 * @phpstan-type InflectionsType array{
 *     affirmative?: string,
 *     negative?: string,
 * }
 * @phpstan-type InflectionsExpectedType array{
 *     affirmative: string,
 *     negative: string,
 * }
 * @phpstan-type AdjectiveInflectionsType array{
 *     non-past: InflectionsExpectedType,
 *     past: InflectionsExpectedType,
 * }
 * @phpstan-type VerbInflectionsType array{
 *     non-past?: array{
 *         informal?: InflectionsType,
 *         polite?: InflectionsType,
 *     },
 *     past?: array{
 *         informal?: InflectionsType,
 *         polite?: InflectionsType,
 *     },
 *     te?: InflectionsType,
 *     potential?: InflectionsType,
 *     passive?: InflectionsType,
 *     causative?: array{
 *         affirmative?: string,
 *         negative?: string,
 *         passive?: InflectionsType,
 *     },
 *     imperative?: InflectionsType,
 * }
 * @phpstan-type VerbExpectedInflectionsType array{
 *     non-past: array{
 *         informal: InflectionsExpectedType,
 *         polite: InflectionsExpectedType,
 *     },
 *     past: array{
 *         informal: InflectionsExpectedType,
 *         polite: InflectionsExpectedType,
 *     },
 *     te: InflectionsExpectedType,
 *     potential: InflectionsExpectedType,
 *     passive: InflectionsExpectedType,
 *     causative: array{
 *         affirmative: string,
 *         negative: string,
 *         passive: InflectionsExpectedType,
 *     },
 *     imperative: InflectionsExpectedType,
 * }
 * @phpstan-type CardExpectedType = AdjectiveExpectedType|KanaExpectedType|KanjiExpectedType|NounExpectedType|VerbExpectedType
 * @phpstan-type CardInsideDeckType = AdjectiveInsideDeckType|KanaInsideDeckType|KanjiInsideDeckType|NounInsideDeckType|VerbInsideDeckType
 */
class Types {}
