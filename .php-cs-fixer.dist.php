<?php

declare(strict_types=1);

// KaririCode Specification 4.6 §29.1: PER Coding Style 3.0, with the rules this
// package already followed on top. kcode runs this config from the root.

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__ . '/src')
    ->in(__DIR__ . '/tests')
    ->name('*.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRules([
  '@PER-CS3x0' => true,
  '@PSR12' => true,
  '@PHP84Migration' => true,
  'array_syntax' => 
  [
    'syntax' => 'short',
  ],
  'ordered_imports' => 
  [
    'sort_algorithm' => 'alpha',
  ],
  'no_unused_imports' => true,
  'trailing_comma_in_multiline' => 
  [
    'elements' => 
    [
      0 => 'arrays',
      1 => 'arguments',
      2 => 'parameters',
    ],
  ],
  'phpdoc_scalar' => true,
  'unary_operator_spaces' => true,
  'binary_operator_spaces' => true,
  'blank_line_before_statement' => 
  [
    'statements' => 
    [
      0 => 'break',
      1 => 'continue',
      2 => 'declare',
      3 => 'return',
      4 => 'throw',
      5 => 'try',
    ],
  ],
  'class_attributes_separation' => 
  [
    'elements' => 
    [
      'method' => 'one',
      'property' => 'none',
    ],
  ],
  'method_argument_space' => 
  [
    'on_multiline' => 'ensure_fully_multiline',
    'keep_multiple_spaces_after_comma' => true,
  ],
  'single_trait_insert_per_statement' => true,
  'declare_strict_types' => true,
  'native_function_invocation' => 
  [
    'include' => 
    [
      0 => '@compiler_optimized',
    ],
    'scope' => 'namespaced',
  ],
  'not_operator_with_successor_space' => true,
])
    ->setFinder($finder)
    ->setRiskyAllowed(true)
    ->setUsingCache(true);
