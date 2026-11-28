<?php

/**
 * Holds namespaced function overrides so that unit tests can run on the host,
 * without WordPress being loaded.
 *
 * Unqualified function calls inside the Attributes\Wp\Exceptions namespace
 * resolve to these overrides first, which lets tests observe them.
 */

namespace Attributes\Wp\Exceptions;

if (getenv('WP_TESTS_DIR')) {
    return;
}

if (! function_exists('Attributes\Wp\Exceptions\header')) {
    function header(string $string, bool $replace = true, int $response_code = 0): void
    {
        $GLOBALS['wp_exceptions_test_headers'][] = $string;
    }
}
