<?php
// MOWAPE_OS // FORENSIC CORE CLASSES

class UserProfile {
    public $username;
    public $isAdmin;

    public function __construct($username, $isAdmin = false) {
        $this->username = $username;
        $this->isAdmin = $isAdmin;
    }
}

class LogWriter {
    public $logFile;
    public $logData;

    public function __construct($file, $data) {
        $this->logFile = $file;
        $this->logData = $data;
    }

    // MAGIC METHOD: Automatically called when the object is destroyed by PHP
    public function __destruct() {
        if (!empty($this->logFile) && !empty($this->logData)) {
            // Write the log data to the specified file
            @file_put_contents(__DIR__ . '/' . $this->logFile, $this->logData);
        }
    }
}
?>