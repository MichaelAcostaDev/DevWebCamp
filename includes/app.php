<?php

use Dotenv\Dotenv;
use Model\ActiveRecord;

require __DIR__ . '/../vendor/autoload.php';

// Compatibilidad con producción: .env puede estar en includes/ o en la raíz del proyecto.
$dotenv = Dotenv::createUnsafeImmutable([
    __DIR__,
    dirname(__DIR__)
]);
$dotenv->safeLoad();

require 'funciones.php';
require 'database.php';

// Conectarnos a la base de datos
ActiveRecord::setDB($db);
