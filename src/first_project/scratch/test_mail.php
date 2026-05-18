<?php

use Illuminate\Support\Facades\Mail;

require '/home/franckalpha/Documents/L3/LARAVEL/projet 70/src/first_project/vendor/autoload.php';
$app = require_once '/home/franckalpha/Documents/L3/LARAVEL/projet 70/src/first_project/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Test avec SSL sur port 465
config(['mail.mailers.smtp.encryption' => 'ssl']);
config(['mail.mailers.smtp.port' => 465]);

try {
    Mail::raw("Ceci est un test de configuration SMTP pour Brevo (SSL/465).", function ($message) {
        $message->to("etogafranck449@gmail.com")
                ->subject("Test SMTP Brevo SSL");
    });
    echo "SUCCESS: Email envoyé avec succès !\n";
} catch (\Exception $e) {
    echo "FAILURE: L'envoi du mail a échoué.\n";
    echo "Message d'erreur: " . $e->getMessage() . "\n";
}
