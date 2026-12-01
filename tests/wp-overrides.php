<?php

/**
 * Holds minimal WordPress class overrides so that unit tests can run on the
 * host, without WordPress being loaded.
 *
 * WordPress itself is provided by wp-env, which sets WP_TESTS_DIR inside the container.
 */

if (getenv('WP_TESTS_DIR')) {
    return;
}

if (! class_exists('WP_Http')) {
    class WP_Http
    {
        public const int FORBIDDEN = 403;

        public const int NOT_FOUND = 404;

        public const int UNPROCESSABLE_ENTITY = 422;

        public const int INTERNAL_SERVER_ERROR = 500;
    }
}

if (! class_exists('WP_Error')) {
    class WP_Error
    {
        public $errors = [];

        public $error_data = [];

        public function __construct($code = '', $message = '', $data = '')
        {
            if (empty($code)) {
                return;
            }

            $this->add($code, $message, $data);
        }

        public function add($code, $message, $data = '')
        {
            $this->errors[$code][] = $message;

            if (! empty($data)) {
                $this->error_data[$code] = $data;
            }
        }

        public function get_error_codes()
        {
            return array_keys($this->errors);
        }

        public function get_error_code()
        {
            $codes = $this->get_error_codes();

            return empty($codes) ? '' : $codes[0];
        }

        public function get_error_message($code = '')
        {
            if (empty($code)) {
                $code = $this->get_error_code();
            }

            return $this->errors[$code][0] ?? '';
        }

        public function get_error_data($code = '')
        {
            if (empty($code)) {
                $code = $this->get_error_code();
            }

            return $this->error_data[$code] ?? null;
        }
    }
}
