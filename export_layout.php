<?php
// ================= BACKEND =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['html'])) {

    $htmlInput = $_POST['html'];

    $baseUrl = 'https://create.epaperdesigner.in/themes3/';
    $saveDir = __DIR__ . '/export_layout/';

    if (!is_dir($saveDir)) {
        mkdir($saveDir, 0777, true);
    }

    // 🔹 Extract PHP filenames from HTML
    preg_match_all('/([a-zA-Z0-9_]+\.php)/', $htmlInput, $matches);
    $files = array_unique($matches[1]);

    if (empty($files)) {
        $msg = 'No PHP layout files found in HTML';
    } else {

        foreach ($files as $file) {

            $safeFile = basename($file);
            $url = $baseUrl . $safeFile;

            // Fetch remote output
            $content = @file_get_contents($url);

            if ($content !== false) {
                // Save as .html instead of .php
                $htmlName = pathinfo($safeFile, PATHINFO_FILENAME) . '.html';
                file_put_contents($saveDir . $htmlName, $content);
            }
        }

        $msg = 'Layout files saved successfully in export_layout folder.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Epaper Layout Export</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; padding:20px; }
        textarea { width:100%; height:320px; font-family: monospace; }
        button { padding:12px 25px; font-size:16px; cursor:pointer; }
        .box { background:#fff; padding:20px; border-radius:6px; }
        .msg { margin-top:15px; color:green; font-weight:bold; }
    </style>
</head>
<body>

<div class="box">
    <h2>Export Epaper Layout (Save as HTML)</h2>
    <p>Paste your current editor HTML below 👇</p>

    <form method="post">
        <textarea name="html" placeholder="Paste FULL HTML here..."></textarea>
        <br><br>
        <button type="submit">Save Layout Files</button>
    </form>

    <?php if (!empty($msg)) : ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
</div>

</body>
</html>
