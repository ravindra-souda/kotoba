<?php

declare(strict_types=1);
use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = (new Finder())
    ->in(__DIR__)
    ->exclude('var')
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
        'src/Kernel.php',
        'tests/bootstrap.php',
    ])
;

return (new Config())
    ->setRules([
        '@PhpCsFixer' => true,
        'declare_strict_types' => true,
        'phpdoc_to_comment' => ['ignored_tags' => ['var']],
    ])
    ->setFinder($finder)
;
