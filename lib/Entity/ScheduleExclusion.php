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
namespace CUBU\Entity;
use OpenApi\Attributes as OA;
use CUBU\Service\LogServiceInterface;
use CUBU\Storage\StorageServiceInterface;


/**
 * Class ScheduleExclusion
 * @package CUBU\Entity
 */
#[OA\Schema]
class ScheduleExclusion implements \JsonSerializable
{
    use EntityTrait;

    /**
     * @var int
     */
    #[OA\Property(description: 'Excluded Schedule ID')]
    public $scheduleExclusionId;

    /**
     * @var int
     */
    #[OA\Property(description: 'The eventId that this Excluded Schedule applies to')]
    public $eventId;

    /**
     * @var int
     */
    #[OA\Property(description: 'A Unix timestamp representing the from date of an excluded recurring event in CMS time.')]
    public $fromDt;

    /**
     * @var int
     */
    #[OA\Property(description: 'A Unix timestamp representing the to date of an excluded recurring event in CMS time.')]
    public $toDt;

    /**
     * Entity constructor.
     * @param StorageServiceInterface $store
     * @param LogServiceInterface $log
     * @param \Symfony\Component\EventDispatcher\EventDispatcherInterface $dispatcher
     */
    public function __construct($store, $log, $dispatcher)
    {
        $this->setCommonDependencies($store, $log, $dispatcher);
    }

    public function save()
    {
        $this->getStore()->insert('INSERT INTO `scheduleexclusions` (`eventId`, `fromDt`, `toDt`) VALUES (:eventId, :fromDt, :toDt)', [
            'eventId' => $this->eventId,
            'fromDt' => $this->fromDt,
            'toDt' => $this->toDt,
        ]);
    }

    public function delete()
    {
        $this->getStore()->update('DELETE FROM `scheduleexclusions` WHERE `scheduleExclusionId` = :scheduleExclusionId', [
            'scheduleExclusionId' => $this->scheduleExclusionId
        ]);
    }
}
