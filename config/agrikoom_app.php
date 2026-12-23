<?php

return [
    /* Noms des paquets Android autorisés à recevoir la connexion Google. */
    'android' => ['sn.agrikoom.app', 'sn.agrikoom.test'],

    /* Affiché dans les pages légales. À compléter dans le .env. */
    'editeur' => env('AGRIKOOM_EDITEUR', 'Agrikoom, édité par Alioune Fall'),
    'adresse' => env('AGRIKOOM_ADRESSE', 'Dakar 17000, Sénégal'),
    'email' => env('AGRIKOOM_EMAIL', 'agrikoomsn@gmail.com'),
    'whatsapp_aide' => '221774882987',

    'whatsapp' => [
        'token' => env('WHATSAPP_TOKEN'),
        'phone_id' => env('WHATSAPP_PHONE_ID'),
        'version' => env('WHATSAPP_VERSION', 'v25.0'),
        'modele' => env('WHATSAPP_MODELE', 'code_agrikoom'),
        'langue' => env('WHATSAPP_LANGUE', 'fr'),
        /* Plafond de messages par jour, pour limiter la facture en cas d'abus. */
        'max_par_jour' => env('WHATSAPP_MAX_PAR_JOUR', 300),
        /* Mobiles sénégalais uniquement. */
        'numeros' => '/^\+2217\d{8}$/',
    ],
];
