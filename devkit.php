<?php

declare(strict_types=1);

/**
 * KaririCode Devkit — Project Overrides
 *
 * Written by `kcode migrate`. Run `kcode init --config` for a copy of
 * every supported key, or see https://github.com/KaririCode-PHP/devkit.
 */

return [
    // kcode runs the configs committed at the root (Spec 4.6 §29.1).
    'quality_profile' => 'kariricode',
    'root_configs' => true,

    // ── No src/Contract here: nothing to exclude from static analysis ──
    'exclude_dirs' => [],

    // ── The toolchain, at exact versions (§32) ───────────────────────
    'tools' => [
        'phpunit' => '11.5.56',
        'phpstan' => '2.3.7',
        'psalm' => '6.19.1',
        'php-cs-fixer' => '3.95.27',
        'infection/infection' => '0.35.5',
        'tomasvotruba/cognitive-complexity' => '1.2.0',
    ],

    // Spec §13.4 (E-078): the instructions of the structures lane, in both
    // modes, within 1% of tools/quality/devkit-instructions.json (ADR-002).
    'performance' => [
        'benchmarks' => [
            'data-structure-ops' => ['script' => 'tools/quality/lane-structures.php'],
        ],
        'modes' => ['opcache', 'jit'],
        'tolerance' => 0.01,
        'instruction_baseline' => 'tools/quality/devkit-instructions.json',
    ],
];
