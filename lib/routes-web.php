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

use Slim\Routing\RouteCollectorProxy;
use CUBU\Middleware\FeatureAuth;
use CUBU\Middleware\SuperAdminAuth;

// Special "root" route
// Note: '/welcome' has no PHP route — it's the React welcome page, served via the
// SPA-shell NotFound fallback. Marking the wizard seen is handled client-side
// (see Welcome.tsx -> markWelcomeSeen() -> PUT /user/welcome).
$app->get('/', ['\CUBU\Controller\User', 'home'])->setName('home');

// Login Form
$app->get('/login', ['\CUBU\Controller\Login', 'loginForm'])->setName('login');

// Login Requests
$app->post('/login', ['\CUBU\Controller\Login','login']);
$app->post('/login/forgotten', ['\CUBU\Controller\Login','forgottenPassword'])->setName('login.forgotten');

// Logout Request
$app->get('/logout', ['\CUBU\Controller\Login','logout'])->setName('logout');

// Ping pong route
$app->get('/login/ping', ['\CUBU\Controller\Login','pingPong'])->setName('ping');

//
// notification
//
$app->get('/drawer/notification/show/{id}', ['\CUBU\Controller\Notification','show'])->setName('notification.show');
$app->get('/drawer/notification/interrupt/{id}', ['\CUBU\Controller\Notification','interrupt'])->setName('notification.interrupt');

//
// layouts
//
$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/layout/xlf/{id}', ['\CUBU\Controller\Preview', 'getXlf'])->setName('layout.getXlf');
    $group->get('/layout/background/{id}', ['\CUBU\Controller\Layout', 'downloadBackground'])->setName('layout.download.background');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['layout.view', 'template.view']));

// forms
$app->get('/layout/form/add', ['\CUBU\Controller\Layout','addForm'])
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['layout.add']))
    ->setName('layout.add.form');

$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/layout/designer[/{id}]', ['\CUBU\Controller\Layout','displayDesigner'])->setName('layout.designer');
    $group->get('/layout/form/edit/{id}', ['\CUBU\Controller\Layout', 'editForm'])->setName('layout.edit.form');
    $group->get('/layout/form/background/{id}', ['\CUBU\Controller\Layout', 'editBackgroundForm'])->setName('layout.background.form');
    $group->get('/layout/form/delete/{id}', ['\CUBU\Controller\Layout', 'deleteForm'])->setName('layout.delete.form');
    $group->get('/layout/form/clear/{id}', ['\CUBU\Controller\Layout', 'clearForm'])->setName('layout.clear.form');
    $group->get('/layout/form/checkout/{id}', ['\CUBU\Controller\Layout', 'checkoutForm'])->setName('layout.checkout.form');
    $group->get('/layout/form/publish/{id}', ['\CUBU\Controller\Layout', 'publishForm'])->setName('layout.publish.form');
    $group->get('/layout/form/discard/{id}', ['\CUBU\Controller\Layout', 'discardForm'])->setName('layout.discard.form');
    $group->get('/layout/form/retire/{id}', ['\CUBU\Controller\Layout', 'retireForm'])->setName('layout.retire.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['layout.modify', 'template.modify']));

//
// regions
//
$app->get('/region/preview/{id}', ['\CUBU\Controller\Region','preview'])
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['layout.view']))
    ->setName('region.preview');

$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/region/{id}', ['\CUBU\Controller\Region', 'get'])->setName('region.get');

    // Designer
    $group->get('/playlist/form/library/assign/{id}', ['\CUBU\Controller\Playlist','libraryAssignForm'])->setName('playlist.library.assign.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['layout.modify']));

$app->group('', function (\Slim\Routing\RouteCollectorProxy $group) {
    // Widget functions
    $group->get('/playlist/widget/{id}', ['\CUBU\Controller\Widget','getWidget'])->setName('module.widget.get');
    $group->get('/playlist/widget/form/transition/edit/{type}/{id}', ['\CUBU\Controller\Widget','editWidgetTransitionForm'])->setName('module.widget.transition.edit.form');
    $group->get('/playlist/widget/form/audio/{id}', ['\CUBU\Controller\Widget','widgetAudioForm'])->setName('module.widget.audio.form');
    $group->get('/playlist/widget/form/expiry/{id}', ['\CUBU\Controller\Widget','widgetExpiryForm'])->setName('module.widget.expiry.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['layout.modify', 'playlist.modify']));

//
// playlists
//
$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/playlist/form/edit/{id}', ['\CUBU\Controller\Playlist', 'editForm'])
        ->setName('playlist.edit.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['playlist.modify']));

$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/playlist/form/timeline/{id}', ['\CUBU\Controller\Playlist','timelineForm'])
        ->setName('playlist.timeline.form');

    $group->get('/playlist/designer/{id}', ['\CUBU\Controller\Playlist', 'displayDesigner'])
        ->setName('playlist.designer');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['playlist.modify']));

//
// library
//
$app->get('/library/search', ['\CUBU\Controller\Library','search'])
    ->setName('library.search.all');

$app->get('/library/connector/list', ['\CUBU\Controller\Library','providersList'])
    ->setName('library.search.providers');

$app->post('/library/connector/import', ['\CUBU\Controller\Library', 'connectorImport'])
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['library.add']))
    ->setName('library.connector.import');

//
// display
//
$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/display/map', ['\CUBU\Controller\Display', 'displayMap'])->setName('display.map');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['displays.view']));

//
// user
//
$app->get('/user/apps', ['\CUBU\Controller\User','myApplications'])->setName('user.applications');

$app->get('/user/form/profile', ['\CUBU\Controller\User','editProfileForm'])->setName('user.edit.profile.form');
$app->get('/user/form/preferences', ['\CUBU\Controller\User', 'preferencesForm'])->setName('user.preferences.form');
$app->get('/user/permissions/form/{entity}/{id}', ['\CUBU\Controller\User','permissionsForm'])->setName('user.permissions.form');
$app->get('/user/permissions/multiple/form/{entity}', ['\CUBU\Controller\User','permissionsMultiForm'])->setName('user.permissions.multi.form');


$app->get('/user/form/homepages', ['\CUBU\Controller\User', 'homepages'])
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['users.add', 'users.modify']))
    ->setName('user.homepages.search');

//
// template
//
$app->get('/template/connector/list', ['\CUBU\Controller\Template','providersList'])
    ->setName('template.search.providers');
$app->get('/template/search', ['\CUBU\Controller\Template', 'search'])->setName('template.search.all');

$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/template/form/layout/{id}', ['\CUBU\Controller\Template', 'addTemplateForm'])->setName('template.from.layout.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['template.add']));

//
// dataset
//
$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->post('/dataset/cache/clear/{id}', ['\CUBU\Controller\DataSet', 'clearCache'])->setName('dataSet.clear.cache');

    // Data connector test page (embedded in an iframe by the React data connector page)
    $group->get('/dataset/dataConnector/test/{id}', ['\CUBU\Controller\DataSet', 'dataConnectorTest'])->setName('dataSet.dataConnector.test');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['dataset.modify']));

//
// maintenance
//
$app->get('/maintenance/form/tidy', ['\CUBU\Controller\Maintenance','tidyLibraryForm'])
    ->addMiddleware(new SuperAdminAuth($app->getContainer()))
    ->setName('maintenance.libraryTidy.form');

//
// Module
//
$app->get('/module/asset/{assetId}', ['\CUBU\Controller\Module', 'assetDownload'])
    ->setName('module.asset.download');

//
// transition
//
$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/transition/form/edit/{id}', ['\CUBU\Controller\Transition','editForm'])->setName('transition.edit.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['transition.view']));

//
// Reporting
//
$app->get('/report/view', ['\CUBU\Controller\Stats','displayReportPage'])
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['report.view']))
    ->setName('report.view');

$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/stats/form/export', ['\CUBU\Controller\Stats','exportForm'])->setName('stats.export.form');
    $group->get('/stats/getExportStatsCount', ['\CUBU\Controller\Stats','getExportStatsCount'])->setName('stats.getExportStatsCount');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['proof-of-play']));

// Used in Display Manage
$app->get('/stats/data/bandwidth', ['\CUBU\Controller\Stats','bandwidthData'])
    ->addMiddleware(new FeatureAuth($app->getContainer(), ['displays.reporting']))
    ->setName('stats.bandwidth.data');

//
// Ad hoc report
//
$app->group('', function(\Slim\Routing\RouteCollectorProxy $group) {
    $group->get('/report/form/{name}', ['\CUBU\Controller\Report','getReportForm'])->setName('report.form');
    $group->get('/report/data/{name}', ['\CUBU\Controller\Report','getReportData'])->setName('report.data');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['report.view']));

$app->get('/fonts/fontcss', ['\CUBU\Controller\Font','fontCss'])->setName('library.font.css');

$app->group('', function (RouteCollectorProxy $group) {
    $group->get('/schedule/form/sync', ['\CUBU\Controller\Schedule', 'syncForm'])->setName('schedule.add.sync.form');
    $group->get('/schedule/form/{id}/sync', ['\CUBU\Controller\Schedule', 'syncEditForm'])->setName('schedule.edit.sync.form');
})->addMiddleware(new FeatureAuth($app->getContainer(), ['schedule.sync']));
