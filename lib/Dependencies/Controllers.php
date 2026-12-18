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

namespace CUBU\Dependencies;

use Psr\Container\ContainerInterface;

/**
 * Helper class to add controllers to DI
 */
class Controllers
{
    /**
     * Register controllers with DI
     */
    public static function registerControllersWithDi()
    {
        return [
            '\CUBU\Controller\Action' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Action(
                    $c->get('actionFactory'),
                    $c->get('layoutFactory'),
                    $c->get('regionFactory'),
                    $c->get('widgetFactory'),
                    $c->get('moduleFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Applications' => function (ContainerInterface $c) {
                $controller =  new \CUBU\Controller\Applications(
                    $c->get('session'),
                    $c->get('applicationFactory'),
                    $c->get('applicationRedirectUriFactory'),
                    $c->get('applicationScopeFactory'),
                    $c->get('userFactory'),
                    $c->get('pool'),
                );

                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\AuditLog' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\AuditLog(
                    $c->get('auditLogFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Campaign' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Campaign(
                    $c->get('campaignFactory'),
                    $c->get('layoutFactory'),
                    $c->get('tagFactory'),
                    $c->get('folderFactory'),
                    $c->get('displayGroupFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Connector' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Connector(
                    $c->get('connectorFactory'),
                    $c->get('widgetFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Clock' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Clock(
                    $c->get('session')
                );

                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Command' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Command(
                    $c->get('commandFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DataSet' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\DataSet(
                    $c->get('dataSetFactory'),
                    $c->get('dataSetColumnFactory'),
                    $c->get('userFactory'),
                    $c->get('folderFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DataSetColumn' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\DataSetColumn(
                    $c->get('dataSetFactory'),
                    $c->get('dataSetColumnFactory'),
                    $c->get('dataSetColumnTypeFactory'),
                    $c->get('dataTypeFactory'),
                    $c->get('pool')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DataSetData' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\DataSetData(
                    $c->get('dataSetFactory'),
                    $c->get('mediaFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DataSetRss' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\DataSetRss(
                    $c->get('dataSetRssFactory'),
                    $c->get('dataSetFactory'),
                    $c->get('dataSetColumnFactory'),
                    $c->get('pool'),
                    $c->get('store')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DayPart' => function (ContainerInterface $c) {
                $controller =  new \CUBU\Controller\DayPart(
                    $c->get('dayPartFactory'),
                    $c->get('scheduleFactory'),
                    $c->get('displayNotifyService')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Developer' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Developer(
                    $c->get('moduleFactory'),
                    $c->get('moduleTemplateFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Display' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Display(
                    $c->get('store'),
                    $c->get('pool'),
                    $c->get('playerActionService'),
                    $c->get('displayFactory'),
                    $c->get('displayGroupFactory'),
                    $c->get('displayTypeFactory'),
                    $c->get('layoutFactory'),
                    $c->get('displayProfileFactory'),
                    $c->get('displayEventFactory'),
                    $c->get('requiredFileFactory'),
                    $c->get('tagFactory'),
                    $c->get('notificationFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('playerVersionFactory'),
                    $c->get('dayPartFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DisplayGroup' => function (ContainerInterface $c) {
                $controller =  new \CUBU\Controller\DisplayGroup(
                    $c->get('playerActionService'),
                    $c->get('displayFactory'),
                    $c->get('displayGroupFactory'),
                    $c->get('layoutFactory'),
                    $c->get('moduleFactory'),
                    $c->get('mediaFactory'),
                    $c->get('commandFactory'),
                    $c->get('tagFactory'),
                    $c->get('campaignFactory'),
                    $c->get('folderFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\DisplayProfile' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\DisplayProfile(
                    $c->get('pool'),
                    $c->get('displayProfileFactory'),
                    $c->get('commandFactory'),
                    $c->get('playerVersionFactory'),
                    $c->get('dayPartFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Folder' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Folder(
                    $c->get('folderFactory'),
                    $c->get('permissionFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Font' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Font(
                    $c->get('fontFactory')
                );
                $controller->useMediaService($c->get('mediaService'));
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Help' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Help(
                    $c->get('helpService')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Layout' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Layout(
                    $c->get('session'),
                    $c->get('userFactory'),
                    $c->get('resolutionFactory'),
                    $c->get('layoutFactory'),
                    $c->get('moduleFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('tagFactory'),
                    $c->get('mediaFactory'),
                    $c->get('dataSetFactory'),
                    $c->get('campaignFactory'),
                    $c->get('displayGroupFactory'),
                    $c->get('pool'),
                    $c->get('mediaService'),
                    $c->get('widgetFactory'),
                    $c->get('widgetDataFactory'),
                    $c->get('playlistFactory'),
                    $c->get('jwtService'),
                    $c->get('taskFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Library' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Library(
                    $c->get('userFactory'),
                    $c->get('moduleFactory'),
                    $c->get('tagFactory'),
                    $c->get('mediaFactory'),
                    $c->get('widgetFactory'),
                    $c->get('permissionFactory'),
                    $c->get('layoutFactory'),
                    $c->get('playlistFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('displayFactory'),
                    $c->get('scheduleFactory'),
                    $c->get('folderFactory'),
                    $c->get('jwtService'),
                );
                $controller->useMediaService($c->get('mediaService'));
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Logging' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Logging(
                    $c->get('store'),
                    $c->get('logFactory'),
                    $c->get('userFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Login' => function (ContainerInterface $c) {
                $controller =  new \CUBU\Controller\Login(
                    $c->get('session'),
                    $c->get('userFactory'),
                    $c->get('pool')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Maintenance' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Maintenance(
                    $c->get('store'),
                    $c->get('mediaFactory'),
                    $c->get('mediaService')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\MediaManager' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\MediaManager(
                    $c->get('store'),
                    $c->get('moduleFactory'),
                    $c->get('mediaFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\MenuBoard' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\MenuBoard(
                    $c->get('menuBoardFactory'),
                    $c->get('folderFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\MenuBoardCategory' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\MenuBoardCategory(
                    $c->get('menuBoardFactory'),
                    $c->get('menuBoardCategoryFactory'),
                    $c->get('mediaFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\MenuBoardProduct' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\MenuBoardProduct(
                    $c->get('menuBoardFactory'),
                    $c->get('menuBoardCategoryFactory'),
                    $c->get('menuBoardProductOptionFactory'),
                    $c->get('mediaFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\PlaylistDashboard' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\PlaylistDashboard(
                    $c->get('playlistFactory'),
                    $c->get('moduleFactory'),
                    $c->get('mediaFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Module' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Module(
                    $c->get('moduleFactory'),
                    $c->get('moduleTemplateFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Notification' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Notification(
                    $c->get('notificationFactory'),
                    $c->get('userNotificationFactory'),
                    $c->get('displayGroupFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('displayNotifyService'),
                    $c->get('session')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\PlayerFault' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\PlayerFault(
                    $c->get('playerFaultFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\PlayerSoftware' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\PlayerSoftware(
                    $c->get('pool'),
                    $c->get('playerVersionFactory'),
                    $c->get('displayProfileFactory'),
                    $c->get('displayFactory'),
                    $c->get('mediaService')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Playlist' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Playlist(
                    $c->get('playlistFactory'),
                    $c->get('mediaFactory'),
                    $c->get('widgetFactory'),
                    $c->get('moduleFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('userFactory'),
                    $c->get('tagFactory'),
                    $c->get('layoutFactory'),
                    $c->get('displayFactory'),
                    $c->get('scheduleFactory'),
                    $c->get('folderFactory'),
                    $c->get('regionFactory'),
                    $c->get('jwtService'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Preview' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Preview(
                    $c->get('layoutFactory'),
                    $c->get('jwtService'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Pwa' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Pwa(
                    $c->get('displayFactory'),
                    $c,
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Region' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Region(
                    $c->get('regionFactory'),
                    $c->get('widgetFactory'),
                    $c->get('transitionFactory'),
                    $c->get('moduleFactory'),
                    $c->get('layoutFactory'),
                    $c->get('jwtService'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Report' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Report(
                    $c->get('reportService')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\SavedReport' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\SavedReport(
                    $c->get('reportService'),
                    $c->get('reportScheduleFactory'),
                    $c->get('savedReportFactory'),
                    $c->get('mediaFactory'),
                    $c->get('userFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\ScheduleReport' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\ScheduleReport(
                    $c->get('reportService'),
                    $c->get('reportScheduleFactory'),
                    $c->get('savedReportFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\SyncGroup' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\SyncGroup(
                    $c->get('syncGroupFactory'),
                    $c->get('folderFactory')
                );

                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Resolution' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Resolution(
                    $c->get('resolutionFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Schedule' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Schedule(
                    $c->get('scheduleFactory'),
                    $c->get('displayGroupFactory'),
                    $c->get('campaignFactory'),
                    $c->get('displayFactory'),
                    $c->get('layoutFactory'),
                    $c->get('dayPartFactory'),
                    $c->get('scheduleReminderFactory'),
                    $c->get('scheduleExclusionFactory'),
                    $c->get('syncGroupFactory'),
                    $c->get('scheduleCriteriaFactory'),
                    $c->get('jwtService'),
                    $c->get('taskFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Sessions' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Sessions(
                    $c->get('store'),
                    $c->get('sessionFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Spa' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Spa();
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Settings' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Settings(
                    $c->get('layoutFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('transitionFactory'),
                    $c->get('userFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Stats' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Stats(
                    $c->get('store'),
                    $c->get('timeSeriesStore'),
                    $c->get('reportService'),
                    $c->get('displayFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\StatusDashboard' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\StatusDashboard(
                    $c->get('store'),
                    $c->get('pool'),
                    $c->get('userFactory'),
                    $c->get('displayFactory'),
                    $c->get('mediaFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Task' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Task(
                    $c->get('store'),
                    $c->get('timeSeriesStore'),
                    $c->get('pool'),
                    $c->get('taskFactory'),
                    $c
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Tag' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Tag(
                    $c->get('displayGroupFactory'),
                    $c->get('layoutFactory'),
                    $c->get('tagFactory'),
                    $c->get('mediaFactory'),
                    $c->get('campaignFactory'),
                    $c->get('playlistFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Template' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Template(
                    $c->get('layoutFactory'),
                    $c->get('tagFactory'),
                    $c->get('resolutionFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Transition' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Transition(
                    $c->get('transitionFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\User' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\User(
                    $c->get('userFactory'),
                    $c->get('userTypeFactory'),
                    $c->get('userGroupFactory'),
                    $c->get('permissionFactory'),
                    $c->get('applicationFactory'),
                    $c->get('sessionFactory'),
                    $c->get('mediaService')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\UserGroup' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\UserGroup(
                    $c->get('userGroupFactory'),
                    $c->get('permissionFactory'),
                    $c->get('userFactory')
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\Widget' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\Widget(
                    $c->get('moduleFactory'),
                    $c->get('moduleTemplateFactory'),
                    $c->get('playlistFactory'),
                    $c->get('mediaFactory'),
                    $c->get('permissionFactory'),
                    $c->get('widgetFactory'),
                    $c->get('transitionFactory'),
                    $c->get('regionFactory'),
                    $c->get('widgetAudioFactory'),
                    $c->get('widgetDataFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
            '\CUBU\Controller\WidgetData' => function (ContainerInterface $c) {
                $controller = new \CUBU\Controller\WidgetData(
                    $c->get('widgetDataFactory'),
                    $c->get('widgetFactory'),
                    $c->get('moduleFactory'),
                );
                $controller->useBaseDependenciesService($c->get('ControllerBaseDependenciesService'));
                return $controller;
            },
        ];
    }
}
