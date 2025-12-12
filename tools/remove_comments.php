<?php


$root = __DIR__ . "/..";
$backupDir = $root . "/.backups_comments_" . date('Ymd_His');

echo "Creating backup at: $backupDir\n";
mkdir($backupDir, 0755, true);

$extensions = [
    'php', 'css', 'js', 'html', 'blade.php', 'md'
];


$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$files = [];
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    
    if (strpos($path, DIRECTORY_SEPARATOR . '.backups_comments_') !== false) continue;
    if (strpos($path, DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR) !== false) continue;
    if (strpos($path, DIRECTORY_SEPARATOR . 'node_modules' . DIRECTORY_SEPARATOR) !== false) continue;

    foreach ($extensions as $ext) {
        if (substr($path, -strlen($ext)) === $ext) {
            $files[] = $path;
            break;
        }
    }
}

echo "Found " . count($files) . " files to process.\n";


foreach ($files as $f) {
    $rel = substr($f, strlen($root) + 1);
    $dest = $backupDir . DIRECTORY_SEPARATOR . $rel;
    $destDir = dirname($dest);
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    copy($f, $dest);
}


function strip_php_comments($code) {
    $tokens = token_get_all($code);
    $out = '';
    foreach ($tokens as $token) {
        if (is_array($token)) {
            $id = $token[0];
            $text = $token[1];
            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                
                continue;
            }
            $out .= $text;
        } else {
            $out .= $token;
        }
    }
    return $out;
}


function strip_c_style_comments($code) {
    
    $code = preg_replace('#/\*[\s\S]*?\*/#', '', $code);
    
    $code = preg_replace('#(?<!:)//.*$#m', '', $code);
    return $code;
}

function strip_html_comments($code) {
    return preg_replace('/<!--([\s\S]*?)-->/', '', $code);
}

foreach ($files as $file) {
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $contents = file_get_contents($file);
    $new = $contents;

    if ($ext === 'php') {
        $new = strip_php_comments($contents);
    } elseif ($ext === 'css' || $ext === 'js') {
        $new = strip_c_style_comments($contents);
    } elseif ($ext === 'html' || substr($file, -10) === 'blade.php' || $ext === 'md') {
        $new = strip_html_comments($contents);
    }

    if ($new !== $contents) {
        file_put_contents($file, $new);
        echo "Stripped comments: $file\n";
    }
}

echo "Done. Backups saved in: $backupDir\n";

?>
