<?php
/*
 * Copyright (C) 2024 CUBU Signage Ltd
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

namespace CUBU\Listener;

use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use CUBU\Event\ParsePermissionEntityEvent;
use CUBU\Factory\ModuleTemplateFactory;

class ModuleTemplateListener
{
    use ListenerLoggerTrait;

    /** @var ModuleTemplateFactory  */
    private ModuleTemplateFactory $moduleTemplateFactory;

    public function __construct(ModuleTemplateFactory $moduleTemplateFactory)
    {
        $this->moduleTemplateFactory = $moduleTemplateFactory;
    }

    public function registerWithDispatcher(EventDispatcherInterface $dispatcher): ModuleTemplateListener
    {
        $dispatcher->addListener(ParsePermissionEntityEvent::$NAME . 'moduleTemplate', [$this, 'onParsePermissions']);

        return $this;
    }

    /**
     * @param ParsePermissionEntityEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onParsePermissions(ParsePermissionEntityEvent $event)
    {
        $this->getLogger()->debug('onParsePermissions');
        $event->setObject($this->moduleTemplateFactory->getUserTemplateById($event->getObjectId()));
    }
}
