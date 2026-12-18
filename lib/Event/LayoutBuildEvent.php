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

use CUBU\Entity\Layout;

/**
 * Class LayoutBuildEvent
 * @package CUBU\Event
 */
class LayoutBuildEvent extends Event
{
    const NAME = 'layout.build';

    /** @var  Layout */
    protected $layout;

    /** @var  \DOMDocument */
    protected $document;

    /**
     * LayoutBuildEvent constructor.
     * @param $layout
     * @param $document
     */
    public function __construct($layout, $document)
    {
        $this->layout = $layout;
        $this->document = $document;
    }

    /**
     * @return \DOMDocument
     */
    public function getDocument()
    {
        return $this->document;
    }
}
