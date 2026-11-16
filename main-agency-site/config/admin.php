<?php

/*
 * Admin panel (read contact-form enquiries): https://growmiotech.com/admin
 * Create or reset the login on the server with:
 *   php artisan admin:create
 * It uses the email below by default and asks for the password (min. 8 characters).
 * The password is stored hashed in the database, never in this file.
 */
return [
    'email' => env('ADMIN_EMAIL', 'younisofficial2566@gmail.com'),
];
