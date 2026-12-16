<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

return (new Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@auto' => true
    ])
    ->setCacheFile('vendor/cache/.php-cs-fixer.cache')
    ->setFinder(
        (new Finder())->in(__DIR__)
    );
