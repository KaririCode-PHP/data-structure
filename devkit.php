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

    // ── Toolchain extras (installed into .kcode/vendor/) ───────
    'tools' => [
        'mockery/mockery' => '^1.6',
        'infection/infection' => '0.35.5',
        'tomasvotruba/cognitive-complexity' => '1.2.0',
    ],
];
