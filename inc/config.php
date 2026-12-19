<?php
/*
 * Réglages du site ARSONIX : c'est le seul fichier à compléter.
 * Tant qu'une valeur est vide (''), l'élément correspondant reste masqué
 * sur le site en ligne et affiché « à compléter » en local.
 */
return [
    // Coordonnées
    'email'     => 'conferencepro@arsonix.com',
    'telephone' => '+241 77 78 83 84',   // Téléphone / WhatsApp, au format international (sans le 0 initial)
    'adresse'   => '',   // Adresse physique : affiche aussi la carte Google Maps

    // Adresse du site, sans barre finale : 'https://www.exemple.com' (liens de partage et référencement)
    'url'       => '',

    // Mentions légales
    'responsable' => '',   // Directeur ou directrice de la publication
    'societe'     => '',   // Forme juridique, capital, numéro RCCM, NIF
    'hebergeur'   => '',   // Nom, adresse et téléphone de l'hébergeur

    // Pièce jointe du formulaire (les limites PHP sont dans .htaccess et .user.ini)
    'piece_jointe_mo' => 10,
];
