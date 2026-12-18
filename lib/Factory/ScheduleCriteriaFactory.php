<?php
/*
 * Copyright (C) 2023 CUBU Signage Ltd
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

namespace CUBU\Factory;

use CUBU\Entity\ScheduleCriteria;

/**
 * Factory to return schedule criteria entities
 */
class ScheduleCriteriaFactory extends BaseFactory
{
    public function createEmpty(): ScheduleCriteria
    {
        return new ScheduleCriteria($this->getStore(), $this->getLog(), $this->getDispatcher());
    }

    /**
     * Get all criteria for an event
     * @param int $eventId
     * @return ScheduleCriteria[]
     */
    public function getByEventId(int $eventId): array
    {
        $entries = [];

        foreach ($this->getStore()->select('SELECT * FROM `schedule_criteria` WHERE `eventId` = :eventId', [
            'eventId' => $eventId,
        ]) as $row) {
            // Create and hydrate
            $entries[] = $this->createEmpty()->hydrate($row);
        }
        return $entries;
    }
}
