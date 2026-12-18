<?php
/*
 * Copyright (C) 2026 CUBU Signage Ltd
 *
 * CUBU - Digital Signage - https://CUBUsignage.com
 *
 * This file is part of CUBU.
 *
 * CUBU is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * CUBU is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with CUBU.  If not, see <http://www.gnu.org/licenses/>.
 */

use Monolog\Logger;
use Monolog\Processor\UidProcessor;
use Psr\Container\ContainerInterface;
use CUBU\Factory\ContainerFactory;

define('CUBU', true);
define('PROJECT_ROOT', realpath(__DIR__ . '/../..'));

require PROJECT_ROOT . '/vendor/autoload.php';

// Enable/Disable logging
if (\CUBU\Helper\Environment::isDevMode() || \CUBU\Helper\Environment::isForceDebugging()) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Should we show the installer?
if (!file_exists(PROJECT_ROOT . '/web/settings.php')) {
    die('Not configured');
}

// Check that the cache folder if writeable - if it isn't we're in big trouble
if (!is_writable(PROJECT_ROOT . '/cache')) {
    die('Installation Error: Cannot write files into the Cache Folder');
}

// Create the container for dependency injection.
try {
    $container = ContainerFactory::create();
} catch (Exception $e) {
    die($e->getMessage());
}

// Configure Monolog
$container->set('logger', function (ContainerInterface $container) {
    $logger = new Logger('PWA');

    $logger->pushProcessor(new UidProcessor());
    $logger->pushHandler(new \CUBU\Helper\DatabaseLogHandler());

    return $logger;
});

// Create a Slim application
$app = \DI\Bridge\Slim\Bridge::create($container);
$app->setBasePath($container->get('basePath'));

// Config
$container->get('configService');
$container->set('name', 'pwa');

// Middleware
$app->add(new \CUBU\Middleware\ConnectorMiddleware($app));
$app->add(new \CUBU\Middleware\ListenersMiddleware($app));
$app->add(new \CUBU\Middleware\Log($app));
$app->add(new \CUBU\Middleware\State($app));
$app->add(new \CUBU\Middleware\Storage($app));
$app->add(new \CUBU\Middleware\Xmr($app));
$app->addRoutingMiddleware();
$app->add(new \CUBU\Middleware\TrailingSlashMiddleware($app));
//
// End Middleware
//

// Add Error Middleware
$errorMiddleware = $app->addErrorMiddleware(
    \CUBU\Helper\Environment::isDevMode() || \CUBU\Helper\Environment::isForceDebugging(),
    true,
    true
);
$errorMiddleware->setDefaultErrorHandler(\CUBU\Middleware\Handlers::jsonErrorHandler($container));

// All application routes
$app->get('/getResource', ['\CUBU\Controller\Pwa', 'getResource'])->setName('pwa.getResource');
$app->get('/getData', ['\CUBU\Controller\Pwa', 'getData'])->setName('pwa.getData');

// Run App
try {
    $app->run();
} catch (Exception $e) {
    echo 'Fatal Error - sorry this shouldn\'t happen. ';
    echo '<br>' . $e->getMessage();

    // Only output debug trace if we're configured to display errors
    if (ini_get('display_errors') == 1) {
        echo '<br><br><code>' . nl2br($e->getTraceAsString()) . '</code>';
    }
}
