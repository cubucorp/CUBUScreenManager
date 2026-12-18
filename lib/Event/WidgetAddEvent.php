<?php
/**
 * Copyright (C) 2022 CUBU Signage Ltd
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

use CUBU\Entity\Module;
use CUBU\Entity\Widget;

/**
 * Widget Add
 * ----------
 * Call when a new non-file based widget is added to a Layout
 */
class WidgetAddEvent extends Event
{
    public static $NAME = 'widget.add';

    /** @var \CUBU\Entity\Module */
    protected $module;

    /** @var \CUBU\Entity\Widget */
    protected $widget;

    /**
     * WidgetEditEvent constructor.
     * @param \CUBU\Entity\Module $module
     * @param \CUBU\Entity\Widget $widget
     */
    public function __construct(Module $module, Widget $widget)
    {
        $this->module = $module;
        $this->widget = $widget;
    }

    /**
     * @return \CUBU\Entity\Module
     */
    public function getModule(): Module
    {
        return $this->module;
    }

    /**
     * @return \CUBU\Entity\Widget
     */
    public function getWidget(): Widget
    {
        return $this->widget;
    }
}
