<?php

class Setup {

    private $required_env_keys;
    public function __construct($path)
    {
        $this->required_env_keys = [
            'GAME_DIR',
            'CONTENT_URL',
            'ALLOWED_EXTENSIONS',
            'ENABLE_NET_INSTALL',
            'ENABLE_RENAME',
            'CONSOLE_IP_ADDRESS',
            'NET_INSTALL_SRC',
            'KEY_FILE_PATH',
            'MAX_APP_MEMORY',
            'REGEX_TITLEID',
            'REGEX_TITLEID_BASE',
            'REGEX_TITLEID_UPDATE',
            'CACHE_DIR',
        ];

        if (file_exists($path)) {
            $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $l){
                if (strpos(trim($l), '#') === 0) continue;
                list($name, $value) = explode('=', $l, 2);
                if (!in_array(trim($name), $this->required_env_keys, true)) {
                    echo "Required environment variable key not found: {$name}";
                }
                $value = trim($value, "\"'");

                putenv(sprintf('%s=%s', trim($name), trim($value)));
            }
        }
        else
        {
            exit("Unable to locate the env file or the file is not readable by the server.\n");
        }
    }

    public function get_env_key($k, $default = null) {
        $val = getenv($k);
        if ($val === false) {
            return $default;
        }
        return $val;
    }
}
