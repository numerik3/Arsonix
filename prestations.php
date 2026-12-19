<?php
require __DIR__ . '/inc/base.php';
entete('prestations', 'Nos prestations : BOSCH, sonorisation, interprétation | ARSONIX', 'Location d’équipements de conférence BOSCH, interprétation simultanée et traduction, logistique événementielle et communication visuelle : toutes les prestations ARSONIX.');
$alts = [
    'audiovisuel'    => 'Pupitre à micro, enceinte et écran de visioconférence',
    'interpretation' => 'Deux interprètes au casque dans une cabine d’interprétation',
    'logistique'     => 'Bus stationné devant un hôtel',
    'communication'  => 'Kakémono, flyer et badge personnalisés',
];
?>
<section class="bande titre-page">
  <h1>Nos prestations</h1>
  <nav class="raccourcis" aria-label="Catégories">
    <?php foreach ($prestations as $cle => $p): ?><a href="#<?= $cle ?>"><?= e($p['titre']) ?></a><?php endforeach ?>
  </nav>
</section>
<?php foreach ($prestations as $cle => $p): ?>
<section class="prestation" id="<?= $cle ?>">
  <div class="prestation-visuel"><?= visuel($cle, $alts[$cle]) ?></div>
  <div class="prestation-texte">
    <h2><?= e($p['titre']) ?></h2>
    <ul>
      <?php foreach ($p['services'] as $s): ?><li><?= e($s) ?></li><?php endforeach ?>
    </ul>
    <a class="bouton" href="contact.php?categorie=<?= $cle ?>#devis" aria-label="Demander un devis : <?= e($p['titre']) ?>">Demander un devis</a>
  </div>
</section>
<?php endforeach;
pied();
