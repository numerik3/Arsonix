<?php
/* Traitement du formulaire de devis : contrôle, anti-spam et envoi des e-mails. */

const FICHIERS_ACCEPTES = [
    'pdf'  => ['application/pdf'],
    'doc'  => ['application/msword', 'application/x-ole-storage', 'application/CDFV2', 'application/octet-stream'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'webp' => ['image/webp'],
];

/* Clé propre au serveur, créée au premier usage hors du dossier public. */
function cle_secrete(): string
{
    $fichier = sys_get_temp_dir() . '/arsonix-' . md5(__DIR__) . '.cle';
    $cle = @file_get_contents($fichier);
    if (!is_string($cle) || strlen($cle) !== 64) {
        $cle = bin2hex(random_bytes(32));
        file_put_contents($fichier, $cle, LOCK_EX);
        @chmod($fichier, 0600);
    }
    return $cle;
}

/* Jeton horodaté : refuse les envois instantanés (robots) et les formulaires recopiés. */
function jeton(): string
{
    $heure = (string) time();
    return $heure . '.' . hash_hmac('sha256', $heure, cle_secrete());
}

function jeton_valide(string $jeton): bool
{
    [$heure, $signature] = explode('.', $jeton, 2) + ['', ''];
    $age = time() - (int) $heure;
    return hash_equals(hash_hmac('sha256', $heure, cle_secrete()), $signature) && $age >= 3 && $age < 86400;
}

/* Au plus 5 demandes par heure et par adresse IP. */
function trop_de_demandes(): bool
{
    $fichier = sys_get_temp_dir() . '/arsonix-' . hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', cle_secrete()) . '.ip';
    $f = fopen($fichier, 'c+');
    if (!$f) {
        return false;
    }
    flock($f, LOCK_EX);
    $heures = array_filter(explode(',', stream_get_contents($f)), fn($h) => (int) $h > time() - 3600);
    $bloque = count($heures) >= 5;
    if (!$bloque) {
        $heures[] = time();
        ftruncate($f, 0);
        rewind($f);
        fwrite($f, implode(',', $heures));
    }
    fclose($f);
    return $bloque;
}

function champ(string $nom, int $max = 200): string
{
    $v = $_POST[$nom] ?? '';
    $v = is_string($v) && mb_check_encoding($v, 'UTF-8') ? $v : '';
    $v = $nom === 'message' ? str_replace("\r\n", "\n", $v) : preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $v);
    return mb_substr(trim($v), 0, $max);
}

function date_valide(string $d): bool
{
    $o = DateTime::createFromFormat('!Y-m-d', $d);
    return $o && $o->format('Y-m-d') === $d;
}

/* Renvoie [erreurs par champ, données]. */
function lire_demande(): array
{
    global $prestations, $config;
    $err = [];
    $d = [
        'nom' => champ('nom', 100), 'entreprise' => champ('entreprise'), 'telephone' => champ('telephone', 40), 'email' => champ('email', 254),
        'autres' => champ('autres', 500), 'debut' => champ('debut', 10), 'fin' => champ('fin', 10), 'lieu' => champ('lieu'),
        'participants' => champ('participants', 7), 'langues' => champ('langues'), 'message' => champ('message', 5000),
        'choix' => [], 'fichier' => null,
    ];

    // Seules les valeurs proposées par le formulaire sont retenues.
    $recus = array_filter((array) ($_POST['prestations'] ?? []), 'is_string');
    foreach ($prestations as $cle => $p) {
        if (in_array($cle, $recus, true)) {
            $d['choix'][$p['groupe']][] = 'Toute la catégorie, à préciser';
        }
        foreach ($p['cases'] as $i => $case) {
            if (in_array("$cle-$i", $recus, true)) {
                $d['choix'][$p['groupe']][] = $case;
            }
        }
    }
    if (in_array('autres', $recus, true)) {
        $d['choix']['Autres'][] = $d['autres'];
        if ($d['autres'] === '') {
            $err['autres'] = 'Précisez la prestation souhaitée.';
        }
    }

    if ($d['nom'] === '') {
        $err['nom'] = 'Indiquez votre nom et prénom.';
    } elseif (preg_match('~https?:|www\.|[<>]~i', $d['nom'])) {
        $err['nom'] = 'Le nom ne doit pas contenir de lien.';
    }
    if (strlen(preg_replace('/\D/', '', $d['telephone'])) < 6) {
        $err['telephone'] = 'Indiquez un numéro de téléphone valide.';
    }
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $err['email'] = 'Indiquez une adresse e-mail valide.';
    }
    if (!date_valide($d['debut'])) {
        $err['debut'] = 'Indiquez la date de début.';
    } elseif ($d['debut'] < date('Y-m-d')) {
        $err['debut'] = 'La date de début est déjà passée.';
    }
    if (!date_valide($d['fin'])) {
        $err['fin'] = 'Indiquez la date de fin.';
    } elseif ($d['fin'] < $d['debut']) {
        $err['fin'] = 'La date de fin doit suivre la date de début.';
    }
    if ($d['lieu'] === '') {
        $err['lieu'] = 'Indiquez le lieu de l’événement.';
    }
    if (!ctype_digit($d['participants']) || (int) $d['participants'] < 1) {
        $err['participants'] = 'Indiquez le nombre de participants.';
    }

    $f = $_FILES['fichier'] ?? null;
    if ($f && !is_array($f['error']) && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > $config['piece_jointe_mo'] * 1048576) {
            $err['fichier'] = 'Le fichier dépasse ' . $config['piece_jointe_mo'] . ' Mo.';
        } elseif ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
            $err['fichier'] = 'Le fichier n’a pas pu être reçu. Réessayez.';
        } elseif (!isset(FICHIERS_ACCEPTES[$ext]) || (class_exists('finfo') && !in_array((new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']), FICHIERS_ACCEPTES[$ext], true))) {
            $err['fichier'] = 'Formats acceptés : PDF, Word ou image (JPG, PNG, WebP).';
        } else {
            $base = trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo($f['name'], PATHINFO_FILENAME)), '-');
            $d['fichier'] = ['nom' => substr($base ?: 'piece-jointe', 0, 80) . '.' . $ext, 'chemin' => $f['tmp_name']];
        }
    }
    return [$err, $d];
}

/* Envoi par la fonction mail() de l'hébergeur. En local, le message est écrit dans un fichier .eml. */
function envoyer(string $a, string $sujet, string $texte, string $repondre, ?array $fichier = null): bool
{
    global $config;
    $sep = 'arsonix-' . bin2hex(random_bytes(12));
    $corps64 = chunk_split(base64_encode($texte));
    $entetes = ['From' => 'ARSONIX <' . $config['email'] . '>', 'Reply-To' => $repondre, 'MIME-Version' => '1.0'];
    if ($fichier) {
        $entetes['Content-Type'] = "multipart/mixed; boundary=\"$sep\"";
        $corps = "--$sep\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n$corps64\r\n"
            . "--$sep\r\nContent-Type: application/octet-stream; name=\"{$fichier['nom']}\"\r\nContent-Transfer-Encoding: base64\r\n"
            . "Content-Disposition: attachment; filename=\"{$fichier['nom']}\"\r\n\r\n" . chunk_split(base64_encode(file_get_contents($fichier['chemin']))) . "\r\n--$sep--\r\n";
    } else {
        $entetes['Content-Type'] = 'text/plain; charset=UTF-8';
        $entetes['Content-Transfer-Encoding'] = 'base64';
        $corps = $corps64;
    }
    $sujet = mb_encode_mimeheader($sujet, 'UTF-8', 'B', "\r\n");

    if (est_local()) {
        $dossier = sys_get_temp_dir() . '/arsonix-courriels-test';
        @mkdir($dossier);
        $brut = "To: $a\r\nSubject: $sujet\r\n";
        foreach ($entetes as $n => $v) {
            $brut .= "$n: $v\r\n";
        }
        return file_put_contents($dossier . '/' . date('Ymd-His-') . bin2hex(random_bytes(3)) . '.eml', "$brut\r\n$corps") !== false;
    }
    return mail($a, $sujet, $corps, $entetes, '-f' . $config['email']);
}

function traiter_demande(): array
{
    global $config;
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        return ['ok' => false, 'erreurs' => ['fichier' => 'Le fichier dépasse ' . $config['piece_jointe_mo'] . ' Mo.']];
    }
    if (champ('site_web') !== '') {
        return ['ok' => true]; // Champ piège rempli : robot, rien n'est envoyé.
    }
    [$err, $d] = lire_demande();
    if ($err) {
        return ['ok' => false, 'erreurs' => $err];
    }
    if (!jeton_valide(champ('jeton'))) {
        return ['ok' => false, 'erreurs' => ['general' => 'Le formulaire a expiré ou a été envoyé trop vite. Patientez quelques secondes, puis renvoyez-le.'], 'jeton' => jeton()];
    }
    if (trop_de_demandes()) {
        return ['ok' => false, 'erreurs' => ['general' => 'Trop de demandes envoyées depuis votre connexion. Réessayez plus tard ou écrivez à ' . $config['email'] . '.']];
    }

    $jour = fn(string $x) => date('d/m/Y', strtotime($x));
    $vide = fn(string $x) => $x === '' ? 'Non précisé' : $x;
    $choix = '';
    foreach ($d['choix'] as $groupe => $liste) {
        $choix .= "\n$groupe\n" . implode("\n", array_map(fn($x) => "  - $x", $liste)) . "\n";
    }
    $texte = "Nouvelle demande de devis reçue depuis le site.\n\nCLIENT\nNom et prénom : {$d['nom']}\nEntreprise / Organisation : {$vide($d['entreprise'])}\n"
        . "Téléphone / WhatsApp : {$d['telephone']}\nE-mail : {$d['email']}\n\nPRESTATIONS SOUHAITÉES\n" . ($choix ?: "Non précisé\n")
        . "\nÉVÉNEMENT\nDu {$jour($d['debut'])} au {$jour($d['fin'])}\nLieu : {$d['lieu']}\nParticipants : {$d['participants']}\nLangues souhaitées : {$vide($d['langues'])}\n"
        . "\nMESSAGE\n{$vide($d['message'])}\n\nPièce jointe : " . ($d['fichier']['nom'] ?? 'aucune') . "\n";

    if (!envoyer($config['email'], "Demande de devis : {$d['nom']}, {$jour($d['debut'])}", $texte, $d['email'], $d['fichier'])) {
        error_log('ARSONIX : échec de l’envoi d’une demande de devis');
        return ['ok' => false, 'erreurs' => ['general' => 'L’envoi a échoué. Réessayez ou écrivez directement à ' . $config['email'] . '.']];
    }
    $accuse = "Bonjour {$d['nom']},\n\nMerci, votre demande a bien été reçue. Notre équipe vous répondra sous 24 heures.\n\n"
        . "Événement : du {$jour($d['debut'])} au {$jour($d['fin'])}\n\n"
        . "ARSONIX\nVotre partenaire événementiel de A à Z\n{$config['email']}\n" . $config['telephone'];
    if (!envoyer($d['email'], 'ARSONIX : votre demande de devis a bien été reçue', trim($accuse) . "\n", $config['email'])) {
        error_log('ARSONIX : échec de l’envoi d’un accusé de réception');
    }
    return ['ok' => true];
}
