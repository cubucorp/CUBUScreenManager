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

namespace CUBU\Listener\OnDisplayGroupLoad;

use CUBU\Event\DisplayGroupLoadEvent;
use CUBU\Factory\DisplayFactory;

class DisplayGroupDisplayListener
{
    /**
     * @var DisplayFactory
     */
    private $displayFactory;

    public function __construct(DisplayFactory $displayFactory)
    {
        $this->displayFactory = $displayFactory;
    }

    public function __invoke(DisplayGroupLoadEvent $event)
    {
        $displayGroup = $event->getDisplayGroup();
        $displayGroup->setDisplayFactory($this->displayFactory);

        $displayGroup->displays = $this->displayFactory->getByDisplayGroupId($displayGroup->displayGroupId);
    }
}
