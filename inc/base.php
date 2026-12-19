<?php
/* Fonctions communes, en-tête et pied de page. */
date_default_timezone_set('Africa/Libreville');
$config = require __DIR__ . '/config.php';
$prestations = require __DIR__ . '/donnees.php';

// Version GitHub Pages (sans PHP), générée par outils/exporter.php : le devis part par WhatsApp.
define('STATIQUE', getenv('ARSONIX_STATIQUE') === '1');
if (STATIQUE) {
    $config['url'] = 'https://numerik3.github.io/Arsonix';
    $config['hebergeur'] = 'GitHub, Inc., 88 Colin P. Kelly Jr. Street, San Francisco, CA 94107, États-Unis';
}
require __DIR__ . '/visuels.php';

function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function est_local(): bool
{
    $hote = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
        && preg_match('/^(localhost|127\.0\.0\.1|\[::1\]|.+\.(test|localhost))$/', $hote) === 1;
}

/* Repère visible uniquement sur l'ordinateur de développement. */
function a_completer(string $quoi): string
{
    return est_local() ? '<span class="manque">' . e($quoi) . ' : à compléter dans inc/config.php</span>' : '';
}

function lien_whatsapp(): string
{
    global $config;
    $numero = preg_replace('/\D/', '', $config['telephone']);
    return $numero === '' ? '' : 'https://wa.me/' . $numero . '?text=' . rawurlencode('Bonjour ARSONIX, je souhaite obtenir un devis pour un événement.');
}

function icone(string $nom): string
{
    static $traces = [
        'micro'      => '<rect x="14" y="4" width="12" height="20" rx="6"/><path d="M8 19a12 12 0 0 0 24 0M20 31v5M13 36h14"/>',
        'langues'    => '<path d="M4 6h19v14H12l-5 5v-5H4z"/><path d="M27 14h9v15h-3v5l-5-5H16v-5"/><path d="M10 16l3.500-7 3.500 7M11 14h5"/>',
        'projecteur' => '<rect x="3" y="12" width="34" height="17" rx="3"/><circle cx="26" cy="20.500" r="5"/><path d="M9 18h6M9 23h6M9 29v4M31 29v4"/>',
        'calendrier' => '<rect x="5" y="7" width="30" height="28" rx="3"/><path d="M5 15h30M13 3v8M27 3v8M14 25l4 4 8-8"/>',
        'outils'     => '<path d="M25 5a9 9 0 0 0-8 12L5 29l6 6 12-12a9 9 0 0 0 12-10l-6 5-6-6z"/>',
        'qualite'    => '<circle cx="20" cy="15" r="11"/><path d="M13 24l-3 13 10-5 10 5-3-13M15 15l4 4 7-8"/>',
        'fiabilite'  => '<path d="M20 3l14 5v10c0 9-6 15-14 19C12 33 6 27 6 18V8z"/><path d="M13 19l5 5 9-10"/>',
        'pro'        => '<rect x="4" y="12" width="32" height="22" rx="3"/><path d="M14 12V7h12v5M4 21h32M20 18v6"/>',
        'email'      => '<rect x="4" y="8" width="32" height="24" rx="3"/><path d="M5 10l15 12 15-12"/>',
        'telephone'  => '<path d="M12 4l5 9-4 4a24 24 0 0 0 10 10l4-4 9 5c0 5-3 8-7 8C16 36 4 24 4 11c0-4 3-7 8-7z"/>',
        'adresse'    => '<path d="M20 37S7 25 7 16a13 13 0 0 1 26 0c0 9-13 21-13 21z"/><circle cx="20" cy="16" r="5"/>',
    ];
    if ($nom === 'whatsapp') {
        return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.600 15.100L2 22l5-1.300A10 10 0 1 0 12 2zm0 18.200a8.200 8.200 0 0 1-4.200-1.200l-.3-.2-3 .8.800-2.900-.2-.3A8.200 8.200 0 1 1 12 20.200zm4.500-6.100c-.2-.1-1.500-.7-1.700-.8-.2-.1-.4-.1-.6.100l-.8 1c-.1.200-.3.200-.5.100a6.700 6.700 0 0 1-3.300-2.900c-.3-.4.200-.4.700-1.300.1-.2 0-.3 0-.4l-.8-1.800c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.100-.7.300-.8.900-1.200 2 .1 4 1.500 2.300 3.200 3.600 5.900 4.500 1 .3 1.700.3 2.300.2.700-.1 1.500-.6 1.700-1.200.2-.6.200-1.100.2-1.200-.1-.1-.2-.2-.4-.2z"/></svg>';
    }
    return '<svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="2.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $traces[$nom] . '</svg>';
}

function entete(string $page, string $titre, string $description): void
{
    global $config;
    $menu = ['index' => ['./', 'Accueil'], 'prestations' => ['prestations.php', 'Nos prestations'], 'contact' => ['contact.php', 'Contact & Devis']];
    $version = fn(string $f) => $f . '?v=' . @filemtime(__DIR__ . '/../' . $f);
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titre) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="theme-color" content="#001a80">
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_FR">
<meta property="og:title" content="<?= e($titre) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<?php if ($config['url']): $canonique = $config['url'] . '/' . ($page === 'index' ? '' : $page . '.php'); ?>
<link rel="canonical" href="<?= e($canonique) ?>">
<meta property="og:url" content="<?= e($canonique) ?>">
<meta property="og:image" content="<?= e($config['url']) ?>/assets/img/partage.png">
<?php endif ?>
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="apple-touch-icon" href="assets/img/logo-192.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;700;800&amp;display=swap">
<link rel="stylesheet" href="<?= e($version('assets/css/style.css')) ?>">
<script src="<?= e($version('assets/js/main.js')) ?>" defer></script>
</head>
<body>
<a class="evitement" href="#contenu">Aller au contenu</a>
<header class="entete">
  <a class="marque" href="./" aria-label="ARSONIX, accueil"><img src="assets/img/logo-192.png" width="84" height="84" alt=""><span>ARSONIX</span></a>
  <nav aria-label="Menu principal">
    <?php foreach ($menu as $cle => [$lien, $nom]): ?>
    <a href="<?= $lien ?>"<?= $cle === $page ? ' aria-current="page"' : '' ?>><?= e($nom) ?></a>
    <?php endforeach ?>
  </nav>
  <a class="bouton" href="contact.php#devis">Demander un devis</a>
</header>
<main id="contenu">
<?php
}

function pied(): void
{
    global $config;
    $wa = lien_whatsapp();
    ?>
</main>
<footer class="pied">
  <div class="pied-haut">
    <img src="assets/img/logo-192.png" width="96" height="96" alt="" loading="lazy">
    <p><strong>ARSONIX</strong><br>Solutions professionnelles pour vos événements</p>
    <nav aria-label="Pied de page">
      <a href="./">Accueil</a>
      <a href="prestations.php">Nos prestations</a>
      <a href="contact.php">Contact &amp; Devis</a>
    </nav>
    <p class="pied-contact">
      <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a>
      <?php if ($config['telephone']): ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $config['telephone'])) ?>"><?= e($config['telephone']) ?></a><?php endif ?>
    </p>
  </div>
  <div class="pied-bas">
    <span>© <?= date('Y') ?> ARSONIX</span>
    <a href="mentions-legales.php">Mentions légales</a>
    <a href="confidentialite.php">Politique de confidentialité</a>
  </div>
</footer>
<?php if ($wa): ?>
<a class="flottant" href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Écrire à ARSONIX sur WhatsApp"><?= icone('whatsapp') ?></a>
<?php elseif (est_local()): ?>
<span class="flottant inactif" title="Numéro WhatsApp à compléter dans inc/config.php"><?= icone('whatsapp') ?></span>
<?php endif ?>
</body>
</html>
<?php
}
