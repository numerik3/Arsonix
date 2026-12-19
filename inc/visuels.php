<?php
/*
 * Visuels du site.
 * Pour remplacer une illustration par une vraie photo, déposer dans assets/img/ :
 *   hero.jpg, audiovisuel.jpg, interpretation.jpg, logistique.jpg, communication.jpg
 * (ou .webp). La photo est prise en compte automatiquement.
 */
function photo(string $nom): string
{
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
        if (is_file(__DIR__ . "/../assets/img/$nom.$ext")) {
            return "assets/img/$nom.$ext";
        }
    }
    return '';
}

function visuel(string $nom, string $alt): string
{
    if ($photo = photo($nom)) {
        $attente = $nom === 'hero' ? 'fetchpriority="high"' : 'loading="lazy"';
        return "<img class=\"photo\" src=\"$photo\" alt=\"" . e($alt) . "\" $attente>";
    }
    $dessin = 'dessin_' . $nom;
    return $dessin(e($alt));
}

/* Pupitre de conférence (300 x 210) avec micro col de cygne, repris du logo. */
function pupitre(string $transform): string
{
    $grille = '';
    for ($l = 0; $l < 5; $l++) {
        for ($c = 0; $c < 9; $c++) {
            $grille .= '<circle cx="' . (46 + $c * 10 - $l * 5) . '" cy="' . (133 + $l * 9) . '" r="2.600"/>';
        }
    }
    return "<g transform=\"$transform\">
      <path d=\"M-6 204h312l26 14H20z\" fill=\"#000a3a\" opacity=\".35\"/>
      <path d=\"M44 118h214q8 0 12 7l30 54q4 9-6 9H6q-10 0-6-9l32-54q4-7 12-7z\" fill=\"#fff\"/>
      <path d=\"M0 184q2 4 8 4h284q6 0 8-4v14q0 8-8 8H8q-8 0-8-8z\" fill=\"#b9c4ea\"/>
      <g fill=\"#001a80\">$grille</g>
      <ellipse cx=\"224\" cy=\"152\" rx=\"25\" ry=\"14\" fill=\"#001a80\"/><ellipse cx=\"224\" cy=\"150\" rx=\"18\" ry=\"9.500\" fill=\"#ffd000\"/>
      <ellipse cx=\"162\" cy=\"142\" rx=\"21\" ry=\"9\" fill=\"#001050\"/>
      <path d=\"M162 140C158 84 176 52 222 26\" fill=\"none\" stroke=\"#001050\" stroke-width=\"11\" stroke-linecap=\"round\"/>
      <path d=\"M160 138C156 84 174 51 220 25\" fill=\"none\" stroke=\"#8fa3ec\" stroke-width=\"3\" stroke-linecap=\"round\"/>
      <g transform=\"translate(220 26) rotate(-29)\"><rect x=\"-4\" y=\"-13\" width=\"60\" height=\"26\" rx=\"13\" fill=\"#7a0020\"/><path d=\"M6-13h-1a13 13 0 0 0 0 26h1z\" fill=\"#ffd000\"/><path d=\"M14-7h30\" stroke=\"#c2355a\" stroke-width=\"4\" stroke-linecap=\"round\"/></g>
    </g>";
}

/* Interprète au casque, vu de face (100 x 130). */
function interprete(string $transform, string $peau, string $veste): string
{
    return "<g transform=\"$transform\">
      <path d=\"M4 130q0-44 34-50h24q34 6 34 50z\" fill=\"$veste\"/><path d=\"M38 80l12 20 12-20z\" fill=\"#fff\"/>
      <path d=\"M41 62h18v20q-9 9-18 0z\" fill=\"$peau\"/><ellipse cx=\"50\" cy=\"44\" rx=\"21\" ry=\"27\" fill=\"$peau\"/>
      <path d=\"M28 42q-2-32 22-32t22 32q-6-16-22-16T28 42z\" fill=\"#1a0d0a\"/>
      <path d=\"M26 44C22 2 78 2 74 44\" fill=\"none\" stroke=\"#fff\" stroke-width=\"5\"/>
      <rect x=\"20\" y=\"36\" width=\"11\" height=\"23\" rx=\"5\" fill=\"#fff\"/><rect x=\"69\" y=\"36\" width=\"11\" height=\"23\" rx=\"5\" fill=\"#fff\"/>
      <path d=\"M26 58q4 14 18 10\" fill=\"none\" stroke=\"#fff\" stroke-width=\"3\"/><circle cx=\"45\" cy=\"67\" r=\"4\" fill=\"#ffd000\"/>
    </g>";
}

function bulles(string $transform): string
{
    return "<g transform=\"$transform\">
      <path d=\"M8 0h74q8 0 8 8v56q0 8-8 8H38L16 92V72H8q-8 0-8-8V8q0-8 8-8z\" fill=\"#001a80\"/>
      <path d=\"M26 56L45 14l19 42M33 43h24\" fill=\"none\" stroke=\"#fff\" stroke-width=\"8\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/>
      <path d=\"M86 30h74q8 0 8 8v56q0 8-8 8h-8v20l-22-20H86q-8 0-8-8V38q0-8 8-8z\" fill=\"#7a0020\" stroke=\"#ffd000\" stroke-width=\"5\"/>
      <path d=\"M123 41v9M100 52h46M108 54q8 24 34 34M138 54q-8 24-34 34\" fill=\"none\" stroke=\"#fff\" stroke-width=\"6\" stroke-linecap=\"round\"/>
    </g>";
}

function dessin_hero(string $alt): string
{
    $lames = $delegues = '';
    for ($i = 0; $i < 12; $i++) {
        $x = 60 + $i * 128;
        $lames .= '<path d="M' . $x . ' 0h46l' . round((720 - $x) * .12) . ' 62h-34z" fill="#fff" opacity="' . ($i % 3 ? '.07' : '.3') . '"/>';
    }
    foreach ([[612, 436, .8], [742, 422, .84], [876, 412, .88], [1012, 408, .9], [1150, 412, .92], [1290, 424, .96]] as $i => [$x, $y, $s]) {
        $fauteuil = $i % 2 ? '#a3123a' : '#8c0a2e';
        $delegues .= "<g transform=\"translate($x $y) scale($s)\"><path d=\"M4 110V26Q4 0 30 0h60q26 0 26 26v84z\" fill=\"$fauteuil\"/><path d=\"M4 110V26Q4 0 30 0h10Q18 4 18 30v80z\" fill=\"#d04a70\"/>
          <path d=\"M44 106q0-7 8-7h34q8 0 8 7v6H44z\" fill=\"#fff\"/><path d=\"M68 100c-3-30 4-44 24-56\" fill=\"none\" stroke=\"#fff\" stroke-width=\"5\" stroke-linecap=\"round\"/><path d=\"M88 48l13-9\" stroke=\"#ffd000\" stroke-width=\"12\" stroke-linecap=\"round\"/></g>";
    }
    return '<svg class="scene" viewBox="0 0 1440 720" preserveAspectRatio="xMaxYMax slice" role="img" aria-label="' . $alt . '">
      <defs><linearGradient id="h-mur" x2="0" y2="1"><stop stop-color="#001463"/><stop offset="1" stop-color="#0d35b5"/></linearGradient>
      <linearGradient id="h-sol" x2="0" y2="1"><stop stop-color="#8a0a2c"/><stop offset="1" stop-color="#4c0015"/></linearGradient>
      <linearGradient id="h-vitre" x2="1" y2="1"><stop stop-color="#fff0a8"/><stop offset="1" stop-color="#ffc21a"/></linearGradient>
      <linearGradient id="h-ecran" x2="1" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#dbe4ff"/></linearGradient>
      <linearGradient id="h-table" x2="0" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#c3cdf2"/></linearGradient></defs>
      <path fill="url(#h-mur)" d="M0 0h1440v520H0z"/>' . $lames . '
      <path d="M0 500h1440v220H0z" fill="url(#h-sol)"/>
      <g fill="#001050" opacity=".4"><path d="M0 120h6v380H0zM190 120h5v380h-5zM380 120h5v380h-5zM570 120h5v380h-5z"/></g>
      <path d="M640 96h392v250H640z" fill="#000d45"/><path d="M652 106h368v228H652z" fill="url(#h-ecran)"/><path d="M652 292h368v42H652z" fill="#ffd000"/>' . bulles('translate(738 130) scale(1.180)') . '
      <path d="M1086 150h330v350h-330z" fill="#000d45"/><path d="M1086 150h330v16h-330z" fill="#3f63e0"/>
      <g><path d="M1100 186h144v168h-144z" fill="url(#h-vitre)"/><path d="M1258 186h144v168h-144z" fill="url(#h-vitre)"/></g>'
      . interprete('translate(1120 222)', '#7b4526', '#001a80') . interprete('translate(1280 222)', '#5a2f1a', '#7a0020') . '
      <path d="M1100 186h52l-52 100zM1258 186h52l-52 100z" fill="#fff" opacity=".35"/>
      <path d="M1094 350h314v10h-314z" fill="#8fa3ec"/><path d="M1100 366h144v134h-144zM1258 366h144v134h-144z" fill="#1c45c9"/>
      <path d="M1100 366h144v26h-144zM1258 366h144v26h-144z" fill="#0d2f9f"/>
      ' . $delegues . '
      <path d="M560 560Q1010 452 1440 540v36Q1010 490 560 600z" fill="url(#h-table)"/><path d="M560 600Q1010 490 1440 576v74Q1010 560 596 690z" fill="#001a80"/><path d="M566 612Q1010 503 1440 589" fill="none" stroke="#ffd000" stroke-width="6"/>
      ' . pupitre('translate(1010 430) scale(1.420)') . '</svg>';
}

function dessin_audiovisuel(string $alt): string
{
    return '<svg viewBox="0 0 600 440" preserveAspectRatio="xMidYMid slice" role="img" aria-label="' . $alt . '">
      <defs><linearGradient id="a-f" x2="0" y2="1"><stop stop-color="#001463"/><stop offset="1" stop-color="#1740c4"/></linearGradient></defs>
      <path fill="url(#a-f)" d="M0 0h600v440H0z"/><path d="M0 350h600v90H0z" fill="#7a0020"/>
      <path d="M180 46h330v200H180z" fill="#000d45"/><path d="M190 56h310v180H190z" fill="#fff"/><path d="M190 56h155v90H190z" fill="#ffd000"/><path d="M345 56h155v90H345z" fill="#b9c8fa"/><path d="M190 146h155v90H190z" fill="#f0c2cf"/><path d="M345 146h155v90H345z" fill="#001a80"/>
      <g><circle cx="267" cy="92" r="17" fill="#5a2f1a"/><path d="M234 146q0-34 33-34t33 34z" fill="#001a80"/><circle cx="422" cy="92" r="17" fill="#8d5632"/><path d="M389 146q0-34 33-34t33 34z" fill="#7a0020"/><circle cx="267" cy="182" r="17" fill="#7b4526"/><path d="M234 236q0-34 33-34t33 34z" fill="#a3123a"/><circle cx="422" cy="182" r="17" fill="#6a3b22"/><path d="M389 236q0-34 33-34t33 34z" fill="#ffd000"/></g>
      <path d="M92 250h10v130H92zM97 372l-44 30h10l34-22 34 22h10z" fill="#000a3a"/><path d="M46 78h102v184H46z" fill="#000a3a"/><path d="M46 78h14v184H46z" fill="#3f63e0"/>
      <circle cx="103" cy="116" r="19" fill="#8fa3ec"/><circle cx="103" cy="116" r="8" fill="#000a3a"/><circle cx="103" cy="200" r="38" fill="#8fa3ec"/><circle cx="103" cy="200" r="28" fill="#1a2a6e"/><circle cx="103" cy="200" r="12" fill="#ffd000"/>
      ' . pupitre('translate(216 182) scale(1.150)') . '</svg>';
}

function dessin_interpretation(string $alt): string
{
    return '<svg viewBox="0 0 600 440" preserveAspectRatio="xMidYMid slice" role="img" aria-label="' . $alt . '">
      <defs><linearGradient id="i-f" x2="0" y2="1"><stop stop-color="#5c0018"/><stop offset="1" stop-color="#a3123a"/></linearGradient><linearGradient id="i-v" x2="1" y2="1"><stop stop-color="#fff0a8"/><stop offset="1" stop-color="#ffc21a"/></linearGradient></defs>
      <path fill="url(#i-f)" d="M0 0h600v440H0z"/>
      <path d="M70 60h390v380H70z" fill="#001050"/><path d="M460 60l60 34v346h-60z" fill="#000a3a"/><path d="M70 60h390v20H70z" fill="#3f63e0"/>
      <path d="M92 104h346v206H92z" fill="url(#i-v)"/>' . interprete('translate(112 128) scale(1.450)', '#7b4526', '#001a80') . interprete('translate(278 128) scale(1.450)', '#5a2f1a', '#7a0020') . '
      <path d="M92 104h110L92 280z" fill="#fff" opacity=".3"/><path d="M80 304h370v16H80z" fill="#b9c4ea"/><path d="M92 330h346v110H92z" fill="#1c45c9"/><path d="M92 330h346v22H92z" fill="#0d2f9f"/>
      <g transform="translate(368 12) scale(1.200)"><path d="M0-4h178v136H0z" fill="none"/>' . bulles('translate(0 0)') . '</g></svg>';
}

function dessin_logistique(string $alt): string
{
    $fen = '';
    for ($l = 0; $l < 5; $l++) {
        for ($c = 0; $c < 4; $c++) {
            $fen .= '<rect x="' . (84 + $c * 42) . '" y="' . (92 + $l * 42) . '" width="26" height="26" rx="2" fill="' . (($l * 3 + $c) % 4 ? '#8fa3ec' : '#ffd000') . '"/>';
        }
    }
    $vitres = '';
    for ($c = 0; $c < 4; $c++) {
        $vitres .= '<rect x="' . (236 + $c * 64) . '" y="262" width="56" height="48" rx="5" fill="#001050"/><path d="M' . (240 + $c * 64) . ' 264h22l-20 44h-2z" fill="#8fa3ec" opacity=".7"/>';
    }
    return '<svg viewBox="0 0 600 440" preserveAspectRatio="xMidYMid slice" role="img" aria-label="' . $alt . '">
      <defs><linearGradient id="l-c" x2="0" y2="1"><stop stop-color="#ffc400"/><stop offset="1" stop-color="#ffe680"/></linearGradient></defs>
      <path fill="url(#l-c)" d="M0 0h600v440H0z"/><circle cx="452" cy="112" r="54" fill="#fff6cf"/>
      <path d="M290 370V210h64v-50h70v70h60v-34h116v174z" fill="#f2a900"/>
      <path d="M60 62h190v310H60z" fill="#001a80"/><path d="M250 62l34 22v288h-34z" fill="#000d45"/>' . $fen . '
      <path d="M96 30h118v42H96z" fill="#7a0020"/><text x="155" y="60" text-anchor="middle" font-family="Fira Sans,Arial,sans-serif" font-weight="800" font-size="27" fill="#fff">HÔTEL</text>
      <path d="M0 366h600v74H0z" fill="#000d45"/><path d="M20 406h70v7H20zM150 406h70v7h-70zM280 406h70v7h-70zM410 406h70v7h-70zM540 406h60v7h-60z" fill="#fff"/>
      <path d="M204 384h370v12H204z" fill="#00061f" opacity=".6"/>
      <path d="M226 240h312q24 0 30 26l10 60v46q0 8-8 8H222q-10 0-10-10V254q0-14 14-14z" fill="#fff"/><path d="M212 322h365l1 18H212z" fill="#7a0020"/><path d="M212 340h366v32q0 8-8 8H222q-10 0-10-10z" fill="#d7dff8"/>' . $vitres . '
      <path d="M500 262h36q12 0 15 13l8 35h-59z" fill="#001050"/><path d="M506 264h20l-18 44h-2z" fill="#8fa3ec" opacity=".7"/><rect x="560" y="346" width="18" height="13" rx="4" fill="#ffd000"/>
      <g><circle cx="286" cy="380" r="26" fill="#00061f"/><circle cx="286" cy="380" r="12" fill="#b9c4ea"/><circle cx="500" cy="380" r="26" fill="#00061f"/><circle cx="500" cy="380" r="12" fill="#b9c4ea"/></g></svg>';
}

function dessin_communication(string $alt): string
{
    return '<svg viewBox="0 0 600 440" preserveAspectRatio="xMidYMid slice" role="img" aria-label="' . $alt . '">
      <defs><linearGradient id="c-f" x2="0" y2="1"><stop stop-color="#2450dc"/><stop offset="1" stop-color="#5c82f5"/></linearGradient></defs>
      <path fill="url(#c-f)" d="M0 0h600v440H0z"/><path d="M0 362h600v78H0z" fill="#001a80"/>
      <path d="M50 392h190l50 12H70z" fill="#000a3a" opacity=".5"/><path d="M62 34h160v348H62z" fill="#ffd000"/><path d="M62 34h160v118H62z" fill="#7a0020"/><path d="M62 290q80-60 160-20v112H62z" fill="#001a80"/><path d="M54 378h176v14H54z" fill="#d7dff8"/><path d="M58 28h168v9H58z" fill="#d7dff8"/>
      <image href="assets/img/logo-192.png" x="90" y="56" width="104" height="104"/><g fill="#001a80"><path d="M84 182h116v13H84zM84 204h82v13H84zM84 236h60v8H84z"/></g>
      <g transform="translate(262 206) rotate(-9)"><path d="M8 10h126v178H8z" fill="#000a3a" opacity=".35"/><path d="M0 0h126v178H0z" fill="#fff"/><path d="M0 0h126v76H0z" fill="#ffd000"/><path d="M0 76q60-40 126-10v10z" fill="#7a0020"/><path d="M14 92h84v10H14zM14 112h98v5H14zM14 123h98v5H14zM14 134h70v5H14z" fill="#001a80"/><rect x="14" y="150" width="52" height="15" rx="3" fill="#7a0020"/></g>
      <path d="M420 0l58 164h16L554 0h-20l-48 136L440 0z" fill="#ffd000"/><path d="M420 0l58 164h8L440 0z" fill="#f2a900"/>
      <rect x="476" y="156" width="20" height="28" rx="4" fill="#d7dff8"/><g transform="translate(400 178)"><rect x="8" y="10" width="172" height="226" rx="12" fill="#000a3a" opacity=".35"/><rect width="172" height="226" rx="12" fill="#fff"/><path d="M12 0h148q12 0 12 12v46H0V12Q0 0 12 0z" fill="#7a0020"/><rect x="66" y="10" width="40" height="8" rx="4" fill="#4c0015"/><text x="86" y="46" text-anchor="middle" font-family="Fira Sans,Arial,sans-serif" font-weight="800" font-size="21" fill="#fff">BADGE</text>
      <circle cx="86" cy="112" r="40" fill="#ffd000"/><circle cx="86" cy="102" r="15" fill="#5a2f1a"/><path d="M56 139q4-20 30-20t30 20a40 40 0 0 1-60 0z" fill="#001a80"/><path d="M30 168h112v12H30zM50 190h72v8H50z" fill="#001a80"/></g></svg>';
}
