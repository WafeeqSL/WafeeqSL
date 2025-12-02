<?php
class Log {
    private string $file;

    public function __construct() {
        $this->file = DIR_PATH . 'error.log';
        
        // Ensure the directory exists
        $directory = dirname($this->file);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true); // true = recursive creation
        }
    }

    public function write(string|array $message): void {
        // Add error suppression to avoid cascading errors
        @file_put_contents(
            $this->file, 
            date('Y-m-d H:i:s') . ' - ' . print_r($message, true) . "\n", 
            FILE_APPEND
        );
    }
}
