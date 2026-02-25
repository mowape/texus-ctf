<?php
$flag = "TEXUS{p0lygl0t_m4st3r_p13c3_8b9c0d}";
@file_put_contents(__DIR__ . '/flag.txt', $flag); 

$target_dir = __DIR__ . "/uploads/";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['artwork'])) {
    $file = $_FILES['artwork'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        header("Location: index.php?msg=" . urlencode("Upload failed. File might be empty or too large."));
        exit;
    }

    $filename = basename($file["name"]);
    $target_file = $target_dir . $filename;
    
    if (strpos($filename, "\0") !== false || strpos($filename, "%00") !== false) {
        header("Location: index.php?msg=" . urlencode("Mowape: 'A Null Byte injection? What year is it, 2014? PHP patched that a decade ago. Fake Flag: TEXUS{f4k3_n11l_byt3_8a9b0c}'"));
        exit;
    }

    $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if ($ext === "php" && $file['type'] === "image/jpeg") {
        header("Location: index.php?msg=" . urlencode("Mowape: 'Changing the Content-Type header in Burp Suite doesn\'t change reality. I check the actual file bytes. Fake Flag: TEXUS{f4k3_c0nt3nt_typ3_1x2y3z}'"));
        exit;
    }

    if (preg_match('/[;<>\$\|]|\<\?php/i', $filename)) {
        header("Location: index.php?msg=" . urlencode("Mowape: 'Putting bash pipes in the filename? Are you hacking or just mashing the keyboard? Fake Flag: TEXUS{f4k3_f1l3n4m3_1nj3ct10n_9p8o}'"));
        exit;
    }

    //if ($ext === "php" || $ext === "php3" || $ext === "php4") {
    //    header("Location: index.php?msg=" . urlencode("Mowape: 'A basic .php script? How insultingly basic. Incinerated.'"));
    //    exit;
    //}

    $handle = @fopen($file["tmp_name"], "rb");
    if ($handle) {
        $magic_bytes = fread($handle, 6); 
        fclose($handle);
    } else {
        $magic_bytes = "";
    }

    $is_image = false;
    if (strpos($magic_bytes, "GIF87a") === 0 || strpos($magic_bytes, "GIF89a") === 0) {
        $is_image = true;
    }
    elseif (strpos($magic_bytes, "\x89PNG") === 0) {
        $is_image = true;
    }
    elseif (strpos($magic_bytes, "\xFF\xD8\xFF") === 0) {
        $is_image = true;
    }

    if (!$is_image) {
        header("Location: index.php?msg=" . urlencode("Mowape: 'The AI Curator rejected this. The Magic Bytes do not match a valid image. Try harder.'"));
        exit;
    }

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        header("Location: index.php?file=" . urlencode($filename));
        exit;
    } else {
        header("Location: index.php?msg=" . urlencode("Server Error. Could not save masterpiece. Check uploads/ folder permissions."));
        exit;
    }
}
?>