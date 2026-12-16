<?php

// Signale les vues et les ressources de public/assets qu'aucun fichier ne référence.

$root = dirname(__DIR__);

function files(string $dir): array
{
    if (! is_dir($dir)) {
        return [];
    }

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));

    return array_keys(iterator_to_array($iterator));
}

$sources = '';

foreach ([...files("$root/app"), ...files("$root/public/assets")] as $file) {
    if (preg_match('/\.(php|css|js)$/', $file)) {
        $sources .= file_get_contents($file);
    }
}

$orphans = [];

foreach (files("$root/app/Views") as $file) {
    $name = substr($file, strlen("$root/app/Views/"), -strlen('.php'));

    // Les vues d'erreur sont chargées par le framework
    if (str_ends_with($file, '.php') && ! str_starts_with($name, 'errors/')
        && ! preg_match('#[\'"]' . preg_quote($name, '#') . '(\.php)?[\'"]#', $sources)) {
        $orphans[] = "app/Views/$name.php";
    }
}

foreach (files("$root/public/assets") as $file) {
    if (! str_contains($sources, basename($file))) {
        $orphans[] = substr($file, strlen("$root/"));
    }
}

if ($orphans !== []) {
    echo "Fichiers jamais référencés :\n- " . implode("\n- ", $orphans) . "\n";

    exit(1);
}

echo "Aucune vue ni ressource orpheline.\n";
