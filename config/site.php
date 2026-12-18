<?php

/*
 * Registre des éléments de la plateforme modifiables depuis l'administration (Admin > Paramètres du site).
 * type : text | textarea | email | url | media | range
 * translatable : une valeur par langue active
 * default : valeur utilisée tant que rien n'est saisi (les textes passent par les fichiers lang/*.json)
 * media : image | any (image, vidéo ou lien YouTube/Vimeo) ; default_path : visuel d'origine du projet
 */
return [
    'groups' => [
        'identity' => [
            'label' => 'Identité',
            'icon' => 'badge',
            'description' => 'Nom, slogan, logo et textes qui identifient la plateforme.',
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Nom du site', 'default' => env('APP_NAME', 'Chauffage Berger'), 'max' => 80],
                'tagline' => ['type' => 'text', 'translatable' => true, 'label' => 'Slogan', 'default' => 'Votre bois de chauffage, livré chez vous', 'max' => 160],
                'logo' => ['type' => 'media', 'media' => 'image', 'label' => 'Logo (en-tête et pied de page)', 'help' => "Sans logo, l'icône flamme est utilisée."],
                'favicon' => ['type' => 'media', 'media' => 'image', 'label' => "Favicon (icône de l'onglet)"],
                'footer_about' => ['type' => 'textarea', 'translatable' => true, 'label' => 'Texte de présentation du pied de page', 'default' => 'Bois de chauffage, granulés, briquettes et accessoires : tout pour un hiver au chaud.', 'max' => 400],
            ],
        ],
        'contact' => [
            'label' => 'Contact',
            'icon' => 'call',
            'description' => 'Coordonnées affichées dans le pied de page et sur la plateforme.',
            'fields' => [
                'phone' => ['type' => 'text', 'label' => 'Téléphone', 'default' => '+33 7 56 98 71 39', 'max' => 40],
                'email' => ['type' => 'email', 'label' => 'E-mail de contact et support clients', 'default' => 'support@chauffages-berger.shop', 'max' => 120],
                'order_email' => ['type' => 'email', 'label' => 'E-mail de réception des commandes', 'default' => 'support@chauffages-berger.shop', 'max' => 120, 'help' => "Chaque nouvelle commande est envoyée à cette adresse (en plus du tableau de bord). Vide = e-mail de contact."],
                'address' => ['type' => 'text', 'translatable' => true, 'label' => 'Adresse ou zone', 'default' => '15 rue de Gunsbach, 68200 Mulhouse, France', 'max' => 200],
                'hours' => ['type' => 'text', 'translatable' => true, 'label' => "Horaires d'ouverture", 'default' => '', 'max' => 200],
                'whatsapp' => ['type' => 'text', 'label' => 'WhatsApp (numéro international)', 'default' => '', 'max' => 40],
                'facebook' => ['type' => 'url', 'label' => 'Facebook', 'default' => '', 'max' => 255],
                'instagram' => ['type' => 'url', 'label' => 'Instagram', 'default' => '', 'max' => 255],
                'tiktok' => ['type' => 'url', 'label' => 'TikTok', 'default' => '', 'max' => 255],
                'youtube' => ['type' => 'url', 'label' => 'YouTube', 'default' => '', 'max' => 255],
            ],
        ],
        'legal' => [
            'label' => 'Légal',
            'icon' => 'gavel',
            'description' => "Informations de l'entreprise : une fois modifiées, elles permettent de dupliquer la plateforme pour une autre société.",
            'fields' => [
                'company_name' => ['type' => 'text', 'label' => 'Raison sociale', 'default' => 'Chauffage Berger', 'max' => 160],
                'legal_form' => ['type' => 'text', 'label' => 'Forme juridique', 'default' => '', 'max' => 80],
                'siret' => ['type' => 'text', 'label' => 'SIRET', 'default' => '', 'max' => 40],
                'vat_number' => ['type' => 'text', 'label' => 'N° de TVA', 'default' => '', 'max' => 40],
                'company_address' => ['type' => 'text', 'label' => 'Adresse du siège', 'default' => '15 rue de Gunsbach, 68200 Mulhouse, France', 'max' => 255],
                'copyright' => ['type' => 'text', 'translatable' => true, 'label' => "Mention de droits d'auteur", 'default' => 'Tous droits réservés.', 'max' => 160],
                'hosting' => ['type' => 'text', 'label' => "Hébergeur du site", 'default' => 'Hostinger International Ltd., 61 Lordou Vironos Street, 6023 Larnaca, Chypre', 'max' => 255],
                'delivery_delay' => ['type' => 'text', 'translatable' => true, 'label' => 'Délai de livraison annoncé', 'default' => '3 à 10 jours ouvrés', 'max' => 120, 'help' => 'Repris dans les conditions générales.'],
                'withdrawal_days' => ['type' => 'text', 'label' => 'Délai de rétractation (jours)', 'default' => '14', 'max' => 3, 'help' => 'Repris dans les conditions générales.'],
                'mediator' => ['type' => 'textarea', 'translatable' => true, 'label' => 'Médiateur de la consommation (nom et coordonnées)', 'default' => '', 'max' => 500, 'help' => "Obligatoire pour vendre à des particuliers en France. À renseigner dès l'adhésion à un médiateur."],
                'legal_notice' => ['type' => 'textarea', 'translatable' => true, 'label' => 'Mentions légales (texte complet, remplace le texte par défaut)', 'default' => '', 'max' => 8000, 'help' => 'Laisser vide pour utiliser le texte généré automatiquement à partir des champs ci-dessus.'],
                'terms_text' => ['type' => 'textarea', 'translatable' => true, 'label' => 'Conditions générales (texte complet, remplace le texte par défaut)', 'default' => '', 'max' => 20000, 'help' => 'Laisser vide pour utiliser le texte par défaut (livraison, remboursement, rétractation…).'],
            ],
        ],
        'display' => [
            'label' => 'Affichage',
            'icon' => 'visibility',
            'description' => "Options d'affichage de la plateforme. Utile pour une démonstration à un acheteur potentiel.",
            'fields' => [
                'show_prototype' => ['type' => 'toggle', 'label' => 'Afficher les mentions « Prototype / MVP »', 'default' => '0', 'help' => "Activé : bandeau, filigrane et mentions « prototype de démonstration » sur la boutique, le tunnel de commande et les e-mails, et le site est masqué des moteurs de recherche. Désactivé : le site apparaît comme une boutique en production."],
                'prototype_label' => ['type' => 'text', 'translatable' => true, 'label' => 'Terme affiché (Prototype, MVP…)', 'default' => 'Prototype', 'max' => 40],
            ],
        ],
        'sections' => [
            'label' => 'Accueil et médias',
            'icon' => 'image',
            'description' => "Image, vidéo et textes du grand bandeau de l'accueil, et images des sections. Les fichiers viennent de la médiathèque.",
            'fields' => [
                'home_hero_media' => ['type' => 'media', 'media' => 'any', 'label' => "Bandeau d'accueil : image ou vidéo de fond", 'default_path' => 'products/poele-fonte-tradition.png'],
                'home_hero_overlay' => ['type' => 'range', 'label' => 'Voile sombre du bandeau (%)', 'default' => 45, 'min' => 0, 'max' => 90],
                'home_hero_badge' => ['type' => 'text', 'translatable' => true, 'label' => "Bandeau d'accueil : pastille", 'default' => 'Bois et granulés de chauffage', 'max' => 80],
                'home_hero_title' => ['type' => 'text', 'translatable' => true, 'label' => "Bandeau d'accueil : titre", 'default' => 'Votre chaleur naturelle, livrée chez vous', 'max' => 160],
                'home_hero_subtitle' => ['type' => 'textarea', 'translatable' => true, 'label' => "Bandeau d'accueil : sous-titre", 'default' => 'Découvrez notre sélection de bois de chauffage et pellets de qualité supérieure pour un hiver serein et chaleureux.', 'max' => 300],
                'home_hero_cta' => ['type' => 'text', 'translatable' => true, 'label' => "Bandeau d'accueil : texte du bouton", 'default' => 'Découvrir nos bois', 'max' => 60],
                'home_tip_1_image' => ['type' => 'media', 'media' => 'image', 'label' => "Conseils : image de l'article 1", 'default_path' => 'products/buches-chene.jpg'],
                'home_tip_2_image' => ['type' => 'media', 'media' => 'image', 'label' => "Conseils : image de l'article 2", 'default_path' => 'products/poele-granules.png'],
                'home_tip_3_image' => ['type' => 'media', 'media' => 'image', 'label' => "Conseils : image de l'article 3", 'default_path' => 'products/buches-mixte.jpg'],
                'landing_hero_media' => ['type' => 'media', 'media' => 'any', 'label' => 'Landing /offres : image ou vidéo de fond du bandeau', 'help' => 'Sans média, le dégradé de la marque est utilisé.'],
            ],
        ],
    ],
];
