<?php

// লগইন/রেজিস্টার/পাসওয়ার্ডের লেখা — সোশ্যাল লগইনের মেসেজসহ।
// অ্যাকাউন্ট না থাকলে নতুন অ্যাকাউন্ট বানানো হয় না, এই মেসেজটাই দেখায়।

return [
    'social' => [
        'or_continue_with' => 'Ou continuer avec',
        'google' => 'Continuer avec Google',
        'facebook' => 'Continuer avec Facebook',
        'account_not_found' => 'Aucun compte n\'a été trouvé avec ce nom. Veuillez d\'abord vous inscrire ou contacter la boutique.',
        'email_not_provided' => 'Nous n\'avons pas pu obtenir d\'adresse e-mail de votre compte, la connexion n\'est donc pas possible. Veuillez vous connecter avec votre e-mail et votre mot de passe.',
        'login_failed' => 'Échec de la connexion. Veuillez réessayer.',
    ],
    'login' => [
        'title' => 'Connexion',
        'welcome' => 'Bienvenue !',
        'to_our' => 'Chez',
        'email' => 'E-mail',
        'password' => 'Mot de passe',
        'remember_me' => 'Se souvenir de moi',
        'forgot_password' => 'Mot de passe oublié ?',
        'login_button' => 'Connexion',
        'no_account' => 'Pas encore de compte ?',
        'register_here' => 'Inscrivez-vous ici !',
    ],
    'register' => [
        'title' => 'S\'inscrire',
        'join_us' => 'Rejoignez-nous !',
        'create_account' => 'Créez votre compte',
        'full_name' => 'Nom complet',
        'email' => 'E-mail',
        'password' => 'Mot de passe',
        'confirm_password' => 'Confirmer le mot de passe',
        'register_button' => 'S\'inscrire',
        'have_account' => 'Vous avez déjà un compte ?',
        'login_here' => 'Connectez-vous ici !',
        'password_rules' => 'Le mot de passe doit contenir au moins 8 caractères, dont une majuscule, un chiffre et un caractère spécial.',
        'passwords_mismatch' => 'Les mots de passe ne correspondent pas.',
    ],
    'forgot' => [
        'reset_link_info' => 'Nous vous enverrons un lien de réinitialisation par e-mail.',
        'no_worries' => 'Pas de souci !',
        'title' => 'Mot de passe oublié ?',
        'email' => 'Entrez votre e-mail',
        'send_link' => 'Envoyer le lien de réinitialisation',
        'back_login' => 'Retour à la connexion',
        'remember_password' => 'Vous vous souvenez de votre mot de passe ?',
    ],
    'reset' => [
        'create_new' => 'Veuillez créer un nouveau mot de passe pour retrouver l\'accès à votre compte.',
        'title' => 'Réinitialiser le mot de passe',
        'email' => 'Entrez votre e-mail',
        'new_password' => 'Nouveau mot de passe',
        'confirm_password' => 'Confirmer le mot de passe',
        'reset_button' => 'Réinitialiser le mot de passe',
        'back_login' => 'Retour à la connexion',
        'remember_password' => 'Vous vous souvenez de votre mot de passe ?',
    ],
];
