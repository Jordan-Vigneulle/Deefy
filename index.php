<?php

require_once 'vendor/autoload.php';

use iutnc\deefy\dispatch\Dispatcher;

iutnc\deefy\repository\DeefyRepository::setConfig( 'db.config.ini' );
// DANGER IL FAUDRA CACHER LE .ini




$action = $_GET['action'] ?? '';
$app = new Dispatcher($action);
$app->run();