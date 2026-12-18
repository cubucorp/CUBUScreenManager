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
use CUBU\Factory\ContainerFactory;

DEFINE('CUBU', true);
define('PROJECT_ROOT', realpath(__DIR__ . '/../..'));

error_reporting(0);
ini_set('display_errors', 0);

require PROJECT_ROOT . '/vendor/autoload.php';

if (!file_exists(PROJECT_ROOT . '/web/settings.php'))
    die('Not configured');

// Create the container for dependency injection.
try {
    $container = ContainerFactory::create();
} catch (Exception $e) {
    die($e->getMessage());
}

$container->set('logger', function () {
    $logger = new Logger('API');

    $uidProcessor = new UidProcessor();
    // db
    $dbhandler  =  new \CUBU\Helper\DatabaseLogHandler();

    $logger->pushProcessor($uidProcessor);
    $logger->pushHandler($dbhandler);

    return $logger;
});

// Create a Slim application
$app = \DI\Bridge\Slim\Bridge::create($container);
$app->setBasePath($container->get('basePath'));

// Config
$app->config = $container->get('configService');
$routeParser = $app->getRouteCollector()->getRouteParser();
$container->set('name', 'api');

// Handle additional Middleware
\CUBU\Middleware\State::setMiddleWare($app);

$app->add(new \CUBU\Middleware\ConnectorMiddleware($app));
$app->add(new \CUBU\Middleware\ListenersMiddleware($app));
$app->add(new \CUBU\Middleware\ApiAuthorization($app));
$app->add(new \CUBU\Middleware\State($app));
$app->add(new \CUBU\Middleware\Log($app));
$app->add(new \CUBU\Middleware\Storage($app));
$app->add(new \CUBU\Middleware\Xmr($app));
$app->addRoutingMiddleware();
$app->add(new \CUBU\Middleware\TrailingSlashMiddleware($app));

// Add Error Middleware
$errorMiddleware = $app->addErrorMiddleware(
    \CUBU\Helper\Environment::isDevMode() || \CUBU\Helper\Environment::isForceDebugging(),
    true,
    true
);
$errorMiddleware->setDefaultErrorHandler(\CUBU\Middleware\Handlers::jsonErrorHandler($container));

// All routes
require PROJECT_ROOT . '/lib/routes.php';

$app->get('/', ['\CUBU\Controller\Login','About']);
$app->post('/library/mcaas/{id}', ['\CUBU\Controller\Library','mcaas']);

// Run app
$app->run();
