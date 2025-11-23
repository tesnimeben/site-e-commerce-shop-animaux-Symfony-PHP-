<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin/dashboard' => [[['_route' => 'app_admin_dashboard', '_controller' => 'App\\Controller\\AdminController::dashboard'], null, null, null, false, false, null]],
        '/admin/animaux' => [[['_route' => 'app_admin_animaux', '_controller' => 'App\\Controller\\AdminController::animaux'], null, null, null, false, false, null]],
        '/admin/nourriture' => [[['_route' => 'app_admin_nourriture', '_controller' => 'App\\Controller\\AdminController::nourriture'], null, null, null, false, false, null]],
        '/admin/accessoires' => [[['_route' => 'app_admin_accessoires', '_controller' => 'App\\Controller\\AdminController::accessoires'], null, null, null, false, false, null]],
        '/admin/users' => [[['_route' => 'app_admin_users', '_controller' => 'App\\Controller\\AdminController::users'], null, null, null, false, false, null]],
        '/admin/annonces' => [[['_route' => 'app_admin_annonces', '_controller' => 'App\\Controller\\AdminController::annonces'], null, null, null, false, false, null]],
        '/admin/profile' => [[['_route' => 'app_admin_profile', '_controller' => 'App\\Controller\\AdminController::profile'], null, null, null, false, false, null]],
        '/annonce/mes-annonces' => [[['_route' => 'app_mes_annonces', '_controller' => 'App\\Controller\\AnnonceController::mesAnnonces'], null, null, null, false, false, null]],
        '/annonce/ajouter' => [[['_route' => 'app_annonce_ajouter', '_controller' => 'App\\Controller\\AnnonceController::ajouter'], null, null, null, false, false, null]],
        '/annonce/creer' => [[['_route' => 'app_annonce_creer', '_controller' => 'App\\Controller\\AnnonceController::creer'], null, ['POST' => 0], null, false, false, null]],
        '/inscription' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\SecurityController::register'], null, null, null, false, false, null]],
        '/connexion' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/deconnexion' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/animaux' => [[['_route' => 'app_animals', '_controller' => 'App\\Controller\\AnimalController::index'], null, null, null, false, false, null]],
        '/nourriture' => [[['_route' => 'app_food', '_controller' => 'App\\Controller\\NourritureController::index'], null, null, null, false, false, null]],
        '/accessoires' => [[['_route' => 'app_accessories', '_controller' => 'App\\Controller\\AccessoireController::index'], null, null, null, false, false, null]],
        '/veterinaires' => [[['_route' => 'app_vets', '_controller' => 'App\\Controller\\CategoryController::vets'], null, null, null, false, false, null]],
        '/panier' => [[['_route' => 'app_cart', '_controller' => 'App\\Controller\\CartController::index'], null, null, null, false, false, null]],
        '/recherche' => [[['_route' => 'app_search', '_controller' => 'App\\Controller\\HomeController::search'], null, null, null, false, false, null]],
        '/profil' => [[['_route' => 'app_profile', '_controller' => 'App\\Controller\\UserController::profile'], null, null, null, false, false, null]],
        '/favoris' => [[['_route' => 'app_favorites', '_controller' => 'App\\Controller\\UserController::favorites'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/a(?'
                    .'|dmin/(?'
                        .'|user/([^/]++)/(?'
                            .'|toggle\\-role(*:84)'
                            .'|delete(*:97)'
                        .')'
                        .'|a(?'
                            .'|n(?'
                                .'|imal/([^/]++)/delete(*:133)'
                                .'|nonce/(?'
                                    .'|accepter/([^/]++)(*:167)'
                                    .'|refuser/([^/]++)(*:191)'
                                .')'
                            .')'
                            .'|ccessoire/([^/]++)/delete(*:226)'
                        .')'
                        .'|nourriture/([^/]++)/delete(*:261)'
                    .')'
                    .'|n(?'
                        .'|nonce/supprimer/([^/]++)(*:298)'
                        .'|imal/([^/]++)(*:319)'
                    .')'
                .')'
                .'|/panier/(?'
                    .'|ajouter/([^/]++)(*:356)'
                    .'|retirer/([^/]++)(*:380)'
                .')'
            .')/?$}sD',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        84 => [[['_route' => 'app_admin_user_toggle_role', '_controller' => 'App\\Controller\\AdminController::toggleUserRole'], ['id'], null, null, false, false, null]],
        97 => [[['_route' => 'app_admin_user_delete', '_controller' => 'App\\Controller\\AdminController::deleteUser'], ['id'], null, null, false, false, null]],
        133 => [[['_route' => 'app_admin_animal_delete', '_controller' => 'App\\Controller\\AdminController::deleteAnimal'], ['id'], null, null, false, false, null]],
        167 => [[['_route' => 'app_admin_annonce_accepter', '_controller' => 'App\\Controller\\AdminController::accepterAnnonce'], ['id'], null, null, false, true, null]],
        191 => [[['_route' => 'app_admin_annonce_refuser', '_controller' => 'App\\Controller\\AdminController::refuserAnnonce'], ['id'], null, null, false, true, null]],
        226 => [[['_route' => 'app_admin_accessoire_delete', '_controller' => 'App\\Controller\\AdminController::deleteAccessoire'], ['id'], null, null, false, false, null]],
        261 => [[['_route' => 'app_admin_nourriture_delete', '_controller' => 'App\\Controller\\AdminController::deleteNourriture'], ['id'], null, null, false, false, null]],
        298 => [[['_route' => 'app_annonce_supprimer', '_controller' => 'App\\Controller\\AnnonceController::supprimer'], ['id'], null, null, false, true, null]],
        319 => [[['_route' => 'app_animal_detail', '_controller' => 'App\\Controller\\AnimalController::show'], ['id'], null, null, false, true, null]],
        356 => [[['_route' => 'app_cart_add', '_controller' => 'App\\Controller\\CartController::add'], ['id'], ['POST' => 0], null, false, true, null]],
        380 => [
            [['_route' => 'app_cart_remove', '_controller' => 'App\\Controller\\CartController::remove'], ['id'], ['POST' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
