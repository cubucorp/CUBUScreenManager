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
use Slim\Views\TwigMiddleware;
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
    $logger = new Logger('PREVIEW');

    $logger->pushProcessor(new UidProcessor());
    $logger->pushHandler(new \CUBU\Helper\DatabaseLogHandler());

    return $logger;
});

// Create a Slim application
$app = \DI\Bridge\Slim\Bridge::create($container);
$app->setBasePath($container->get('basePath'));

// Config
$container->get('configService');
$container->set('name', 'preview');

// Middleware
$app->add(new \CUBU\Middleware\Theme($app));
$app->add(new \CUBU\Middleware\ConnectorMiddleware($app));
$app->add(new \CUBU\Middleware\ListenersMiddleware($app));
$app->add(new \CUBU\Middleware\Log($app));
$app->add(new \CUBU\Middleware\State($app));
$app->add(new \CUBU\Middleware\Storage($app));
$app->add(new \CUBU\Middleware\Xmr($app));
$app->add(new \CUBU\Middleware\Csp($app->getContainer(), false));
$app->add(TwigMiddleware::createFromContainer($app));
$app->addRoutingMiddleware();
$app->add(new \CUBU\Middleware\TrailingSlashMiddleware($app));

// Add Error Middleware
$errorMiddleware = $app->addErrorMiddleware(
    \CUBU\Helper\Environment::isDevMode() || \CUBU\Helper\Environment::isForceDebugging(),
    true,
    true
);
$errorMiddleware->setDefaultErrorHandler(\CUBU\Middleware\Handlers::webErrorHandler($container, true));

// CORS must be outermost so it wraps the error handler — error responses also need CORS headers
$app->add(new \CUBU\Middleware\CorsPreviewMiddleware());

// Application routes
// ------------------
// CORS
$app->options('/{routes:.+}', function ($request, $response) {
    return $response;
});

// Private ones
$app->group('/', function () use ($app) {
    $app->get('/layout/preview/{id}', ['\CUBU\Controller\Preview', 'show'])
        ->setName('layout.preview');
    $app->get('/layout/xlf/{id}', ['\CUBU\Controller\Preview', 'getXlf'])
        ->setName('layout.getXlf');
    $app->get('/playlist/widget/resource/{regionId}[/{id}]', ['\CUBU\Controller\Widget', 'getResource'])
        ->setName('module.getResource');
    $app->get('/playlist/widget/data/{regionId}/{id}', ['\CUBU\Controller\Widget', 'getData'])
        ->setName('module.getData');
    $app->get('/fonts/fontcss', ['\CUBU\Controller\Font','fontCss'])
        ->setName('library.font.css');
    $app->get('/fonts/download/{id}', ['\CUBU\Controller\Font', 'download'])
        ->setName('font.download');
    $app->get('/layout/background/{id}', ['\CUBU\Controller\Layout', 'downloadBackground'])
        ->setName('layout.download.background');
    $app->get('/library/download/{id}', ['\CUBU\Controller\Library', 'download'])
        ->setName('library.download');
    $app->get('/library/thumbnail/{id}', ['\CUBU\Controller\Library', 'thumbnail'])
        ->setName('library.public.thumbnail');
})->addMiddleware(new \CUBU\Middleware\TokenAuthMiddleware($app->getContainer()));

// Public ones
$app->group('/', function () use ($app) {
    $app->get('/layout/playerBundle', ['\CUBU\Controller\Preview', 'playerBundle'])
        ->setName('layout.preview.bundle');
    $app->get('/module/asset/{assetId}', ['\CUBU\Controller\Module', 'assetDownload'])
        ->setName('module.asset.download');
    $app->get('/connector/widget/preview', ['\CUBU\Controller\Connector', 'connectorPreview'])
        ->setName('layout.preview.connector');
});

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
