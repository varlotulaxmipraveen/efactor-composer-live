<?php

require __DIR__ . '/vendor/autoload.php';

$logger = new \Monolog\Logger('efactor-test');
$logger->pushHandler(new \Monolog\Handler\NullHandler());
$logger->info('Composer deployment successful');

echo '<h1>EFACTOR Composer Deployment</h1>';
echo '<h2 style="color:green">SUCCESS - Composer dependencies loaded</h2>';
echo '<p>PHP Version: ' . PHP_VERSION . '</p>';
echo '<p>Monolog Version: ' .
    \Composer\InstalledVersions::getPrettyVersion('monolog/monolog') . '</p>';
echo '<p>Composer Autoload: Working</p>';
echo '<p>Monolog Logger: Working</p>';
