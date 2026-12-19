<?php
require __DIR__ . '/inc/base.php';
entete('mentions-legales', 'Mentions légales | ARSONIX', 'Mentions légales du site ARSONIX : éditeur, hébergeur et propriété intellectuelle.');
?>
<section class="bande titre-page"><h1>Mentions légales</h1></section>
<section class="bande texte">
  <h2>Éditeur du site</h2>
  <p>ARSONIX<br>
  <?= $config['societe'] ? e($config['societe']) : a_completer('Forme juridique, RCCM, NIF') ?><br>
  <?= $config['adresse'] ? e($config['adresse']) : a_completer('Adresse') ?><br>
  <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></p>
  <?php if ($config['responsable'] || est_local()): ?>
  <h2>Responsable de la publication</h2>
  <p><?= $config['responsable'] ? e($config['responsable']) : a_completer('Nom du responsable') ?></p>
  <?php endif; if ($config['hebergeur'] || est_local()): ?>
  <h2>Hébergement</h2>
  <p><?= $config['hebergeur'] ? e($config['hebergeur']) : a_completer('Hébergeur') ?></p>
  <?php endif ?>
  <h2>Propriété intellectuelle</h2>
  <p>Les textes, les visuels et le logo ARSONIX présents sur ce site ne peuvent être reproduits sans autorisation écrite préalable. Les marques citées, dont BOSCH, Zoom et Teams, appartiennent à leurs propriétaires respectifs.</p>
</section>
<?php pied();
