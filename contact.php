<?php
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/devis.php';

$resultat = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $resultat = traiter_demande();
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resultat, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
$envoye = $resultat['ok'] ?? false;
$erreurs = $resultat['erreurs'] ?? [];
$categorie = is_string($_GET['categorie'] ?? null) && isset($prestations[$_GET['categorie']]) ? $_GET['categorie'] : '';
$coches = $resultat ? array_filter((array) ($_POST['prestations'] ?? []), 'is_string') : array_filter([$categorie]);
$coche = fn(string $v) => in_array($v, $coches, true) ? ' checked' : '';

function saisie(string $nom, string $label, string $type = 'text', bool $requis = false, string $plus = ''): void
{
    global $erreurs;
    $max = $nom === 'message' ? 5000 : 254;
    $attr = "id=\"$nom\" name=\"$nom\" aria-describedby=\"$nom-erreur\" $plus" . ($requis ? ' required' : '') . (isset($erreurs[$nom]) ? ' aria-invalid="true"' : '');
    echo "<div class=\"champ champ-$nom\"><label for=\"$nom\">" . e($label) . ($requis ? ' <span class="requis">(obligatoire)</span>' : '') . '</label>';
    echo $type === 'textarea' ? "<textarea rows=\"5\" $attr>" . e(champ($nom, $max)) . '</textarea>' : "<input type=\"$type\" $attr" . ($type === 'file' ? '' : ' value="' . e(champ($nom, $max)) . '"') . '>';
    echo "<p class=\"erreur\" id=\"$nom-erreur\">" . e($erreurs[$nom] ?? '') . '</p></div>';
}

entete('contact', 'Contact et demande de devis | ARSONIX', 'Demandez un devis à ARSONIX : location d’équipements de conférence BOSCH, interprétation simultanée, sonorisation et logistique. Réponse sous 24 heures.');
$wa = lien_whatsapp();
$auj = date('Y-m-d');
?>
<section class="bande titre-page contact">
  <h1>Contact &amp; Demande de devis</h1>
  <ul class="coordonnees">
    <li><?= icone('email') ?><span>E-mail<br><a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></span></li>
    <?php if ($config['telephone']): ?>
    <li><?= icone('telephone') ?><span>Téléphone / WhatsApp<br><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $config['telephone'])) ?>"><?= e($config['telephone']) ?></a></span></li>
    <?php elseif (est_local()): ?><li><?= icone('telephone') ?><?= a_completer('Téléphone / WhatsApp') ?></li><?php endif ?>
    <?php if ($config['adresse']): ?>
    <li><?= icone('adresse') ?><span>Adresse<br><strong><?= e($config['adresse']) ?></strong></span></li>
    <?php elseif (est_local()): ?><li><?= icone('adresse') ?><?= a_completer('Adresse') ?></li><?php endif ?>
  </ul>
  <?php if ($wa): ?><a class="bouton whatsapp" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icone('whatsapp') ?>Écrire sur WhatsApp</a><?php endif ?>
</section>

<section class="bande formulaire" id="devis">
  <?php if (STATIQUE): ?>
  <p class="merci" id="merci" role="status" tabindex="-1" hidden>Votre demande est prête dans WhatsApp : appuyez sur « Envoyer » pour nous la transmettre. Notre équipe vous répondra sous 24 heures. <a id="lien-demande" target="_blank" rel="noopener">Ouvrir WhatsApp</a></p>
  <noscript><p class="merci">Pour demander un devis, écrivez-nous à <?= e($config['email']) ?> ou sur WhatsApp.</p></noscript>
  <?php else: ?>
  <p class="merci" id="merci" role="status" tabindex="-1"<?= $envoye ? '' : ' hidden' ?>>Merci, votre demande a bien été reçue. Notre équipe vous répondra sous 24 heures.</p>
  <?php endif ?>
  <?php if (!$envoye): ?>
  <form id="formulaire" method="post" action="contact.php#devis" enctype="multipart/form-data" data-max="<?= (int) $config['piece_jointe_mo'] ?>"<?= STATIQUE ? ' data-whatsapp="' . e(preg_replace('/\D/', '', $config['telephone'])) . '"' : '' ?>>
    <p class="erreur generale" id="general-erreur" role="alert"><?= e($erreurs['general'] ?? ($erreurs ? 'Vérifiez les champs signalés ci-dessous.' : '')) ?></p>
    <?php if (!STATIQUE): ?>
    <input type="hidden" name="jeton" value="<?= e(jeton()) ?>">
    <div class="piege" aria-hidden="true"><label for="site_web">Ne pas remplir</label><input id="site_web" name="site_web" tabindex="-1" autocomplete="off"></div>
    <?php endif ?>

    <fieldset>
      <legend>Informations du client</legend>
      <div class="grille">
        <?php
        saisie('nom', 'Nom et prénom', 'text', true, 'autocomplete="name" maxlength="100"');
        saisie('entreprise', 'Entreprise / Organisation', 'text', false, 'autocomplete="organization" maxlength="200"');
        saisie('telephone', 'Téléphone / WhatsApp', 'tel', true, 'autocomplete="tel" maxlength="40"');
        saisie('email', 'Adresse e-mail', 'email', true, 'autocomplete="email" maxlength="254"');
        ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>Prestations souhaitées</legend>
      <p class="aide">Plusieurs choix possibles.</p>
      <div class="groupes">
        <?php foreach ($prestations as $cle => $p): ?>
        <details open data-groupe="<?= $cle ?>"<?= $cle === $categorie ? ' data-choisi' : '' ?>>
          <summary><?= e($p['groupe']) ?><span class="compte"></span></summary>
          <label class="case toute"><input type="checkbox" name="prestations[]" value="<?= $cle ?>"<?= $coche($cle) ?>>Toute la catégorie, à préciser ensemble</label>
          <?php foreach ($p['cases'] as $i => $case): ?>
          <label class="case"><input type="checkbox" name="prestations[]" value="<?= "$cle-$i" ?>"<?= $coche("$cle-$i") ?>><?= e($case) ?></label>
          <?php endforeach ?>
        </details>
        <?php endforeach ?>
      </div>
      <div class="autres">
        <label class="case"><input type="checkbox" id="case-autres" name="prestations[]" value="autres"<?= $coche('autres') ?>>Autres prestations (préciser)</label>
        <?php saisie('autres', 'Votre besoin', 'text', false, 'maxlength="500"') ?>
      </div>
    </fieldset>

    <fieldset>
      <legend>Informations sur l’événement</legend>
      <div class="grille">
        <?php
        saisie('debut', 'Date de début', 'date', true, "min=\"$auj\"");
        saisie('fin', 'Date de fin', 'date', true, "min=\"$auj\"");
        saisie('lieu', 'Lieu de l’événement', 'text', true, 'maxlength="200"');
        saisie('participants', 'Nombre de participants', 'number', true, 'min="1" max="9999999" inputmode="numeric"');
        saisie('langues', 'Langues souhaitées', 'text', false, 'maxlength="200"');
        if (!STATIQUE) saisie('fichier', 'Joindre un fichier (PDF, Word ou image, ' . (int) $config['piece_jointe_mo'] . ' Mo max.)', 'file', false, 'accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp"');
        saisie('message', 'Message complémentaire', 'textarea', false, STATIQUE ? 'maxlength="1500"' : 'maxlength="5000"');
        ?>
      </div>
    </fieldset>

    <?php if (STATIQUE): ?><p class="aide">Votre demande s’ouvrira dans WhatsApp, prête à envoyer. Vous pourrez y joindre un fichier.</p><?php endif ?>
    <p class="aide">Vos informations servent uniquement à répondre à votre demande. <a href="confidentialite.php">Politique de confidentialité</a></p>
    <button class="bouton envoyer" type="submit">ENVOYER MA DEMANDE DE DEVIS</button>
  </form>
  <?php endif ?>
</section>
<?php if ($config['adresse']): ?>
<iframe class="carte-maps" title="Carte : <?= e($config['adresse']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= rawurlencode($config['adresse']) ?>&amp;output=embed"></iframe>
<?php endif;
pied();
