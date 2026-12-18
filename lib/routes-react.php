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

/**
 * Routes for the React/JSON frontend only.
 * Loaded by web/json/index.php — NOT exposed via the API entrypoint.
 */

global $app;

use Slim\Routing\RouteCollectorProxy;
use CUBU\Middleware\FeatureAuth;
use CUBU\Middleware\SuperAdminAuth;

//
// Schedule
//
$app->get('/schedule/criteria', ['\CUBU\Controller\Schedule','getCriteria'])->setName('schedule.criteria');

//
// Applications
//
$app->get('/application/authorize', ['\CUBU\Controller\Applications','authorizeRequest'])
    ->setName('application.authorize.request');
$app->post('/application/authorize', ['\CUBU\Controller\Applications','authorize'])
    ->setName('application.authorize');

$app->group('', function (RouteCollectorProxy $group) {
    $group->get('/application', ['\CUBU\Controller\Applications', 'grid'])
        ->setName('application.search');
    $group->get('/application/scope', ['\CUBU\Controller\Applications', 'scopeSearch'])
        ->setName('application.scope.search');
    $group->get('/application/{id}', ['\CUBU\Controller\Applications', 'getById'])
        ->setName('application.search.id');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['application.view']));

$app->group('', function (RouteCollectorProxy $group) {
    $group->post('/application', ['\CUBU\Controller\Applications','add'])->setName('application.add');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['application.add']));

$app->group('', function (RouteCollectorProxy $group) {
    $group->put('/application/{id}', ['\CUBU\Controller\Applications','edit'])->setName('application.edit');
    $group->delete('/application/{id}', ['\CUBU\Controller\Applications','delete'])->setName('application.delete');
})->addMiddleware(new SuperAdminAuth($app->getContainer()));

//
// Connectors
//
$app->group('', function (\Slim\Routing\RouteCollectorProxy $group) {
    // We can only view/edit these through the web app
    $group->get('/connectors', ['\CUBU\Controller\Connector','grid'])->setName('connector.search');
    $group->get('/connectors/{id}/fields', ['\CUBU\Controller\Connector','editFormFields'])
        ->setName('connector.edit.form.fields');
    $group->get('/connectors/{id}', ['\CUBU\Controller\Connector','searchById'])
        ->setName('connector.search.id');
    $group->map(
        ['GET', 'POST'],
        '/connectors/form/{id}/proxy/{method}',
        ['\CUBU\Controller\Connector', 'editFormProxy']
    )->setName('connector.edit.form.proxy');
    $group->put('/connectors/{id}', ['\CUBU\Controller\Connector','edit'])->setName('connector.edit');
})->addMiddleware(new SuperAdminAuth($app->getContainer()));

//
// Settings
//
$app->get('/admin', ['\CUBU\Controller\Settings', 'get'])
    ->addMiddleware(new SuperAdminAuth($app->getContainer()))
    ->setName('settings.get');

$app->put('/admin', ['\CUBU\Controller\Settings', 'update'])
    ->addMiddleware(new SuperAdminAuth($app->getContainer()))
    ->setName('settings.update');

//
// Dashboards
//
$app->get('/statusdashboard', ['\CUBU\Controller\StatusDashboard', 'displayPage'])
    ->addMiddleware(new \CUBU\Middleware\FeatureAuth($app->getContainer(), ['dashboard.status']))
    ->setName('statusdashboard.view');

$app->get('/mediamanager', ['\CUBU\Controller\MediaManager', 'getLibraryUsage'])
    ->addMiddleware(new \CUBU\Middleware\FeatureAuth($app->getContainer(), ['dashboard.media.manager']))
    ->setName('mediamanager.view');

$app->get('/playlistdashboard', ['\CUBU\Controller\PlaylistDashboard', 'displayPage'])
    ->addMiddleware(new \CUBU\Middleware\FeatureAuth($app->getContainer(), ['dashboard.playlist']))
    ->setName('playlistdashboard.view');

$app->group('', function (RouteCollectorProxy $group) {
    $group->get('/playlistdashboard/data', ['\CUBU\Controller\PlaylistDashboard', 'grid'])
        ->setName('playlistdashboard.search');
    $group->get('/playlistdashboard/{id}', ['\CUBU\Controller\PlaylistDashboard', 'show'])
        ->setName('playlistdashboard.show');
})->add(new \CUBU\Middleware\FeatureAuth($app->getContainer(), ['dashboard.playlist']));

//
// Display Manage
//
$app->group('', function (RouteCollectorProxy $group) {
    $group->get('/display/manage/{id}', ['\CUBU\Controller\Display', 'displayManage'])
        ->setName('display.manage.json');
    $group->get('/stats/data/bandwidth', ['\CUBU\Controller\Stats', 'bandwidthData'])
        ->setName('stats.bandwidth.data.json');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['displays.view']));

//
// notification
//
$app->get('/notification/mynotifications', ['\CUBU\Controller\Notification', 'myNotifications'])
    ->setName('notification.mynotifications');
$app->get('/notification/interrupt', ['\CUBU\Controller\Notification', 'getInterrupt'])
    ->setName('notification.interrupt.list');
$app->put('/notification/markAsRead', ['\CUBU\Controller\Notification', 'markAsRead'])
    ->setName('notification.markAsRead');
$app->get('/notification/export/{id}', ['\CUBU\Controller\Notification', 'exportAttachment'])
    ->setName('notification.exportattachment');

//
// Reports
//
$app->get('/report/available', ['\CUBU\Controller\Stats', 'availableReports'])
    ->addMiddleware(new \CUBU\Middleware\FeatureAuth($app->getContainer(), ['report.view']))
    ->setName('report.available');

//
// Saved reports
//
$app->group('', function (\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/report/savedreport/{id}/report/{name}/open', ['\CUBU\Controller\SavedReport', 'savedReportOpen'])
        ->setName('savedreport.open');
    $group->get('/report/savedreport/{id}/report/{name}/export', ['\CUBU\Controller\SavedReport', 'savedReportExport'])
        ->setName('savedreport.export');
    $group->get(
        '/report/savedreport/{id}/report/{name}/convert',
        ['\CUBU\Controller\SavedReport', 'savedReportConvert']
    )->setName('savedreport.convert');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['report.saving']));

$app->get('/stats/export/count', ['\CUBU\Controller\Stats', 'exportStatsCount'])
    ->addMiddleware(new \CUBU\Middleware\FeatureAuth($app->getContainer(), ['proof-of-play']))
    ->setName('stats.export.count');

//
// Developer
//
$app->delete('/developer/template/{id}', ['\CUBU\Controller\Developer', 'templateDelete'])
    ->setName('developer.templates.delete')
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['developer.delete']));

$app->group('', function (\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/developer/template/datatypes', ['\CUBU\Controller\Developer', 'getAvailableDataTypes'])
        ->setName('developer.templates.datatypes.search');
    $group->get('/developer/template', ['\CUBU\Controller\Developer', 'templateGrid'])
        ->setName('developer.templates.search');
    $group->get('/developer/template/{id}', ['\CUBU\Controller\Developer', 'searchById'])
        ->setName('developer.templates.search.id');
    $group->post('/developer/template', ['\CUBU\Controller\Developer', 'templateAdd'])
        ->setName('developer.templates.add');
    $group->put('/developer/template/{id}', ['\CUBU\Controller\Developer', 'templateEdit'])
        ->setName('developer.templates.edit');
    $group->get('/developer/template/{id}/export', ['\CUBU\Controller\Developer', 'templateExport'])
        ->setName('developer.templates.export');
    $group->post('/developer/template/import', ['\CUBU\Controller\Developer', 'templateImport'])
        ->setName('developer.templates.import');
    $group->post('/developer/template/{id}/copy', ['\CUBU\Controller\Developer', 'templateCopy'])
        ->setName('developer.templates.copy');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['developer.edit']));
