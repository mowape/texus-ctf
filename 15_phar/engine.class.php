<?php

class CoreDiagnostic {
    public $diagnosticModule;

    public function __construct($module) {
        $this->diagnosticModule = $module;
    }

    public function __destruct() {
        if (!empty($this->diagnosticModule)) {
            system($this->diagnosticModule);
        }
    }
}
?>