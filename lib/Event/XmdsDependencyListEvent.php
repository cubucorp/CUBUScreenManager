<?php
/*
 * Copyright (C) 2023 CUBU Signage Ltd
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

use CUBU\Entity\Display;
use CUBU\Xmds\Entity\Dependency;

/**
 * A dependency list event
 */
class XmdsDependencyListEvent extends Event
{
    private static $NAME = 'xmds.dependency.list';

    private $dependencies = [];

    /** @var \CUBU\Entity\Display */
    private $display;

    public function __construct(Display $display)
    {
        $this->display = $display;
    }

    /**
     * @return Dependency[]
     */
    public function getDependencies(): array
    {
        return $this->dependencies;
    }

    /**
     * Add a dependency to the list.
     * @param string $fileType
     * @param int $id
     * @param string $path
     * @param int $size
     * @param string $md5
     * @param bool $isAvailableOverHttp
     * @param int $legacyId
     * @return $this
     */
    public function addDependency(
        string $fileType,
        int $id,
        string $path,
        int $size,
        string $md5,
        bool $isAvailableOverHttp,
        int $legacyId
    ): XmdsDependencyListEvent {
        $this->dependencies[] = new Dependency($fileType, $id, $legacyId, $path, $size, $md5, $isAvailableOverHttp);
        return $this;
    }

    /**
     * Get the display which raised this event
     * @return \CUBU\Entity\Display
     */
    public function getDisplay(): Display
    {
        return $this->display;
    }
}
