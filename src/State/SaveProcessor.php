<?php

declare(strict_types=1);

namespace App\State;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Document\Adjective;
use App\Document\Deck;
use App\Document\Dto\DeckInput;
use App\Document\Kana;
use App\Document\Kanji;
use App\Document\Noun;
use App\Document\Verb;

/**
 * @implements ProcessorInterface<Adjective|Deck|DeckInput|Kana|Kanji|Noun|Verb, Adjective|Deck|Kana|Kanji|Noun|Verb>
 */
final class SaveProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Adjective|Deck|DeckInput|Kana|Kanji|Noun|Verb, Adjective|Deck|Kana|Kanji|Noun|Verb> $persistProcessor
     * @param ProcessorInterface<Adjective|Deck|DeckInput|Kana|Kanji|Noun|Verb, Adjective|Deck|Kana|Kanji|Noun|Verb> $removeProcessor
     */
    public function __construct(
        private ProcessorInterface $persistProcessor,
        private ProcessorInterface $removeProcessor,
        private DtoToDeckHelper $dtoToDeck,
    ) {}

    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = [],
    ): Adjective|Deck|Kana|Kanji|Noun|Verb|null {
        if ($operation instanceof Delete && !$data instanceof DeckInput) {
            $data->onDelete();

            return $this
                ->removeProcessor
                ->process($data, $operation, $uriVariables, $context)
            ;
        }

        if ($data instanceof DeckInput) {
            $data = $this
                ->dtoToDeck
                ->processDeckFromDto($data, $operation, $uriVariables)
            ;
        }

        $data
            ->trimFields()
            ->finalizeTasks()
        ;

        return $this
            ->persistProcessor
            ->process($data, $operation, $uriVariables, $context)
        ;
    }
}
