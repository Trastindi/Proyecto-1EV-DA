<?php
// Configuracion comun a nodo 2 (Docker) y nodo 3 (IIS).
// En Docker llega por variables de entorno; en IIS se sobreescribe con config.local.php.
$cfg = [
    'host' => getenv('DB_HOST') ?: '10.19.8.13',
    'user' => getenv('DB_USER') ?: 'DAW26MER',
    'pass' => getenv('DB_PASS') ?: '',
    'name' => getenv('DB_NAME') ?: 'crud_daw26mer',
    'node' => getenv('NODE_NAME') ?: gethostname(),
    'lb_token' => getenv('LB_TOKEN') ?: '',
];
if (file_exists(__DIR__ . '/config.local.php')) {
    $cfg = array_merge($cfg, require __DIR__ . '/config.local.php');
}
return $cfg;
