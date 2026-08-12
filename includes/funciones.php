<?php

function debug($variable): string
{
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}
function s($html): string
{
    $s = htmlspecialchars($html);
    return $s;
}
function pagina_actual($path): bool
{
    $uri = $_SERVER['PATH_INFO'] ?? ($_SERVER['REQUEST_URI'] ?? '/');
    $uri = parse_url($uri, PHP_URL_PATH) ?: $uri;

    return str_contains($uri, $path) ? true : false;
}
function is_auth(): bool
{
    if (!isset($_SESSION)) {
        session_start();
    }
    return isset($_SESSION['nombre']) && !empty($_SESSION);
}
function is_admin(): bool
{
    if (!isset($_SESSION)) {
        session_start();
    }
    return isset($_SESSION['admin']) && !empty($_SESSION['admin']);
}

function aos_animacion(): void
{
    $efectos = ["fade-up", "fade-down", "fade-right", "fade-left", "fade-up-right", "fade-up-left"];
    $efecto = array_rand($efectos, 1);
    echo $efectos[$efecto];
}
