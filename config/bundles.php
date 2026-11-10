<?php

declare(strict_types=1);
use ApiPlatform\Symfony\Bundle\ApiPlatformBundle;
use Cocur\Slugify\Bridge\Symfony\CocurSlugifyBundle;
use Doctrine\Bundle\MongoDBBundle\DoctrineMongoDBBundle;
use Nelmio\CorsBundle\NelmioCorsBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\SecurityBundle\SecurityBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;

return [
    FrameworkBundle::class => ['all' => true],
    TwigBundle::class => ['all' => true],
    SecurityBundle::class => ['all' => true],
    NelmioCorsBundle::class => ['all' => true],
    DoctrineMongoDBBundle::class => ['all' => true],
    CocurSlugifyBundle::class => ['all' => true],
    ApiPlatformBundle::class => ['all' => true],
];
