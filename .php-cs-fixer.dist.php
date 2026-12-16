<?php

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__ . '/app')
    ->exclude('Views');

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12'            => true,
        'no_unused_imports' => true,
    ])
    ->setFinder($finder);
