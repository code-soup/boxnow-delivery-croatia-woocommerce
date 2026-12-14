<?php

declare(strict_types=1);

$finder = PhpCsFixer\Finder::create()
    ->in( __DIR__ . '/includes' )
    ->in( __DIR__ . '/tests' )
    ->name( '*.php' )
    ->notName( 'index.php' )
    ->ignoreDotFiles( true )
    ->ignoreVCS( true );

return ( new PhpCsFixer\Config() )
    ->setRiskyAllowed( true )
    ->setRules(
        array(
            '@PSR12'                        => true,
            'array_syntax'                  => array( 'syntax' => 'short' ),
            'binary_operator_spaces'        => array( 'default' => 'single_space' ),
            'blank_line_after_opening_tag'  => true,
            'concat_space'                  => array( 'spacing' => 'one' ),
            'fully_qualified_strict_types'  => true,
            'global_namespace_import'       => array(
                'import_classes'   => true,
                'import_constants' => false,
                'import_functions' => false,
            ),
            'no_unused_imports'             => true,
            'ordered_imports'               => array( 'sort_algorithm' => 'alpha' ),
            'single_quote'                  => true,
            'trailing_comma_in_multiline'   => array( 'elements' => array( 'arrays', 'arguments', 'parameters' ) ),
            'whitespace_after_comma_in_array' => true,
        )
    )
    ->setFinder( $finder );