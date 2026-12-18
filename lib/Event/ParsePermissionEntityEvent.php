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

namespace CUBU\Event;

class ParsePermissionEntityEvent extends Event
{
    public static $NAME = 'parse.permission.entity.event.';
    /**
     * @var string
     */
    private $entity;
    /**
     * @var int
     */
    private $objectId;
    private $object;

    public function __construct(string $entity, int $objectId)
    {
        $this->entity = $entity;
        $this->objectId = $objectId;
    }

    public function getEntity()
    {
        return $this->entity;
    }

    public function getObjectId()
    {
        return $this->objectId;
    }

    public function setObject($object)
    {
        $this->object = $object;
    }

    public function getObject()
    {
        return $this->object;
    }
}
