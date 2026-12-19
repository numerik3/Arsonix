<?php
/*
 * Génère dans docs/ la version affichée par GitHub Pages.
 * À relancer après chaque modification du site : php outils/exporter.php
 */
if (PHP_SAPI !== 'cli') {
    exit;
}
$racine = dirname(__DIR__);
$pages = ['index', 'prestations', 'contact', 'mentions-legales', 'confidentialite'];
putenv('ARSONIX_STATIQUE=1');
chdir($racine);

foreach (['css', 'js', 'img'] as $dossier) {
    @mkdir("docs/assets/$dossier", 0777, true);
    foreach (glob("assets/$dossier/*") as $fichier) {
        copy($fichier, "docs/$fichier");
    }
}
foreach ($pages as $page) {
    exec(escapeshellarg(PHP_BINARY) . ' -d display_errors=stderr ' . escapeshellarg("$page.php"), $lignes, $code);
    if ($code !== 0 || !$lignes) {
        fwrite(STDERR, "Échec : $page.php\n");
        exit(1);
    }
    $html = preg_replace('/\b(' . implode('|', $pages) . ')\.php\b/', '$1.html', implode("\n", $lignes) . "\n");
    file_put_contents("docs/$page.html", $html);
    $lignes = [];
}
file_put_contents('docs/.nojekyll', '');
echo "Version GitHub générée dans docs/\n";
