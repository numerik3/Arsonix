<?php
require __DIR__ . '/inc/base.php';
entete('confidentialite', 'Politique de confidentialité | ARSONIX', 'Comment ARSONIX utilise et protège les informations transmises dans le formulaire de demande de devis.');
$mail = '<a href="mailto:' . e($config['email']) . '">' . e($config['email']) . '</a>';
?>
<section class="bande titre-page"><h1>Politique de confidentialité</h1></section>
<section class="bande texte">
  <h2>Informations recueillies</h2>
  <p>Le formulaire de devis recueille votre nom, votre organisation, votre téléphone, votre adresse e-mail, les détails de votre événement<?= STATIQUE ? '.' : ' et, si vous en joignez un, votre fichier.' ?></p>
  <h2>Utilisation</h2>
  <p>Ces informations servent à étudier votre demande, à vous répondre et à préparer votre devis. Elles ne sont ni vendues ni utilisées à des fins publicitaires.</p>
  <h2>Transmission et conservation</h2>
  <p>Votre demande est transmise <?= STATIQUE ? 'par WhatsApp' : 'par e-mail' ?> à l’équipe ARSONIX. Le site n’en garde pas de copie dans une base de données. Les échanges sont conservés le temps nécessaire au traitement de la demande et au suivi de la prestation.</p>
  <?php if (!STATIQUE): ?>
  <h2>Protection contre les abus</h2>
  <p>Pour limiter les envois automatiques, le serveur enregistre temporairement une empreinte chiffrée de l’adresse IP des personnes qui envoient le formulaire.</p>
  <?php endif ?>
  <h2>Services tiers</h2>
  <p><?= STATIQUE ? 'Le site est hébergé par GitHub, qui peut enregistrer l’adresse IP des visiteurs pour des raisons de sécurité. ' : '' ?>Ce site ne dépose pas de cookie publicitaire ni de mesure d’audience. Les polices de caractères sont fournies par Google Fonts, qui reçoit à ce titre l’adresse IP du visiteur.<?= $config['adresse'] ? ' La carte de la page Contact est fournie par Google Maps, qui peut déposer ses propres cookies.' : '' ?> Le bouton WhatsApp ouvre un service soumis à ses propres conditions.</p>
  <h2>Vos droits</h2>
  <p>Vous pouvez demander à consulter, corriger ou supprimer vos informations en écrivant à <?= $mail ?>.</p>
</section>
<?php pied();
