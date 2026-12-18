<?php
/*
 * Copyright (C) 2025 CUBU Signage Ltd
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

use Stash\Interfaces\PoolInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use CUBU\Event\TriggerTaskEvent;
use CUBU\Factory\TaskFactory;
use CUBU\Service\ConfigServiceInterface;

/**
 * A listener for events related to tasks
 */
class TaskListener
{
    use ListenerLoggerTrait;

    public function __construct(
        private readonly TaskFactory $taskFactory,
        private readonly ConfigServiceInterface $configService,
        private readonly PoolInterface $pool
    ) {
    }

    /**
     * @param EventDispatcherInterface $dispatcher
     * @return $this
     */
    public function registerWithDispatcher(EventDispatcherInterface $dispatcher) : TaskListener
    {
        $dispatcher->addListener(TriggerTaskEvent::$NAME, [$this, 'onTriggerTask']);

        return $this;
    }

    /**
     * @param TriggerTaskEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\InvalidArgumentException
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onTriggerTask(TriggerTaskEvent $event): void
    {
        if (!empty($event->getKey())) {
            // Drop this setting from the cache
            $this->pool->deleteItem($event->getKey());
        }

        // Mark the task to run now
        $task = $this->taskFactory->getByClass($event->getClassName());
        $task->runNow = 1;
        $task->save(['validate' => false]);
    }
}
