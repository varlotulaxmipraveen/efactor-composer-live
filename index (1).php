<?php
require __DIR__ . '/vendor/autoload.php';
$logger = new \Monolog\Logger('efactor-test');
$logger->pushHandler(new \Monolog\Handler\NullHandler());
$logger->info('Composer deployment successful');
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>EFACTOR Composer Test</title></head>
<body><h1>EFACTOR Composer Deployment</h1>
<h2 style="color:green">SUCCESS - Composer dependencies loaded</h2>
<p>PHP Version: <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></p>
<p>Monolog Version: <?= htmlspecialchars(\Composer\InstalledVersions::getPrettyVersion('monolog/monolog') ?? 'unknown', ENT_QUOTES, 'UTF-8') ?></p>
<p>Composer Autoload: Working</p><p>Monolog Logger: Working</p></body></html>
