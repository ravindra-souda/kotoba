<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Document\AbstractKotobaDocument as Doc;
use App\Repository\AbstractKotobaRepository;
use Cocur\Slugify\Slugify;
use Cocur\Slugify\SlugifyInterface;
use Doctrine\Bundle\MongoDBBundle\Attribute\AsDocumentListener;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Event\LifecycleEventArgs;
use Doctrine\ODM\MongoDB\Events;

#[AsDocumentListener(event: Events::prePersist)]
class PrePersistListener
{
    use Trait\SlugifyCodeTrait;

    public function __construct(
        SlugifyInterface $slugify,
    ) {
        /** @var Slugify $slugify */
        $this->slugify = $slugify;
    }

    public function prePersist(LifecycleEventArgs $args): void
    {
        $dm = $args->getDocumentManager();

        /** @var Doc $doc */
        $doc = $args->getDocument();

        $this
            ->setCreatedAt($doc)
            ->setIncrement($doc, $dm)
            ->slugifyCode($doc)
        ;
    }

    private function setCreatedAt(Doc $doc): static
    {
        $doc->setCreatedAt(new \DateTimeImmutable());

        return $this;
    }

    private function setIncrement(Doc $doc, DocumentManager $dm): static
    {
        $className = get_class($doc);

        /** @var AbstractKotobaRepository<object> $repo */
        $repo = $dm->getRepository($className);

        try {
            $nextIncrement = $repo->getNextIncrement($className);
            $doc->setIncrement($nextIncrement);
        } catch (\Throwable $e) {
            throw new \Exception('Error during code slugify');
        }

        return $this;
    }
}
