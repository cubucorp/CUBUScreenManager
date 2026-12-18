<?php
/**
 * Copyright (C) 2021 CUBU Signage Ltd
 *
 * CUBU - Digital Signage - http://www.CUBU.org.uk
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

namespace CUBU\Listener\OnUserDelete;

use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use CUBU\Entity\Schedule;
use CUBU\Entity\User;
use CUBU\Event\UserDeleteEvent;
use CUBU\Factory\ScheduleFactory;
use CUBU\Listener\ListenerLoggerTrait;
use CUBU\Storage\StorageServiceInterface;

class ScheduleListener implements OnUserDeleteInterface
{
    use ListenerLoggerTrait;

    /** @var StorageServiceInterface */
    private $storageService;

    /** @var ScheduleFactory */
    private $scheduleFactory;

    public function __construct(StorageServiceInterface $storageService, ScheduleFactory $scheduleFactory)
    {
        $this->storageService = $storageService;
        $this->scheduleFactory = $scheduleFactory;
    }

    /**
     * @inheritDoc
     */
    public function __invoke(UserDeleteEvent $event, $eventName, EventDispatcherInterface $dispatcher)
    {
        $user = $event->getUser();
        $function = $event->getFunction();
        $newUser = $event->getNewUser();
        $systemUser = $event->getSystemUser();

        if ($function === 'delete') {
            $this->deleteChildren($user, $dispatcher, $systemUser);
        } elseif ($function === 'reassignAll') {
            $this->reassignAllTo($user, $newUser, $systemUser);
        } elseif ($function === 'countChildren') {
            $event->setReturnValue($event->getReturnValue() + $this->countChildren($user));
        }
    }
    /**
     * @inheritDoc
     */
    public function deleteChildren($user, EventDispatcherInterface $dispatcher, User $systemUser)
    {
        // Delete any scheduled events
        foreach ($this->scheduleFactory->getByOwnerId($user->userId) as $event) {
            /* @var Schedule $event */
            $event->delete();
        }
    }

    /**
     * @inheritDoc
     */
    public function reassignAllTo(User $user, User $newUser, User $systemUser)
    {
        // Reassign events
        $this->storageService->update('UPDATE `schedule` SET userId = :userId WHERE userId = :oldUserId', [
            'userId' => $newUser->userId,
            'oldUserId' => $user->userId
        ]);
    }

    /**
     * @inheritDoc
     */
    public function countChildren(User $user)
    {
        $events = $this->scheduleFactory->getByOwnerId($user->userId);
        $count = count($events);
        $this->getLogger()->debug(sprintf('Counted Children Event on User ID %d, there are %d', $user->userId, $count));

        return $count;
    }
}
