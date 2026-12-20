<?php
require __DIR__ . '/inc/base.php';
entete('index', 'ARSONIX – Location équipements de conférence et interprétation', 'ARSONIX, spécialiste de la location d’équipements de conférence BOSCH et de l’interprétation simultanée à Libreville, en provinces et à l’international.');
$expertise = [
    ['micro', 'Équipements BOSCH et systèmes de conférence filaires et sans fil.'],
    ['langues', 'Interprètes professionnels à Libreville, en provinces et à l’international.'],
    ['projecteur', 'Sonorisation, vidéoprojection et enregistrement audiovisuel.'],
    ['calendrier', 'Organisation et logistique événementielles.'],
    ['outils', 'Installation et assistance technique.'],
];
?>
<section class="hero<?= photo('hero') ? ' avec-photo' : '' ?>">
  <?= visuel('hero', 'Salle de conférence équipée : pupitres à micro, écran et cabines d’interprétation') ?>
  <div class="hero-texte">
    <h1>ARSONIX – Solutions professionnelles pour vos événements de haut niveau</h1>
    <p>Spécialiste de la location d’équipements professionnels de conférence et d’interprétation simultanée.</p>
    <div class="actions">
      <a class="bouton" href="contact.php#devis">Demander un devis</a>
      <a class="bouton contour" href="prestations.php">Découvrir nos prestations</a>
    </div>
  </div>
</section>

<section class="bande jaune">
  <h2>Notre expertise</h2>
  <ul class="cartes">
    <?php foreach ($expertise as [$icone, $texte]): ?>
    <li><?= icone($icone) ?><p><?= e($texte) ?></p></li>
    <?php endforeach ?>
  </ul>
</section>

<section class="bande bordeaux engagement">
  <h2>Notre engagement</h2>
  <ul>
    <li><?= icone('qualite') ?>Qualité</li>
    <li><?= icone('fiabilite') ?>Fiabilité</li>
    <li><?= icone('pro') ?>Professionnalisme</li>
  </ul>
</section>

<section class="bande signature">
  <img src="assets/img/logo.png" width="300" height="300" alt="Logo ARSONIX, location d'équipements de conférence" loading="lazy">
  <div>
    <p>ARSONIX — Votre partenaire événementiel de A à Z.</p>
    <a class="bouton" href="contact.php#devis">Demander un devis</a>
  </div>
</section>
<?php pied();
