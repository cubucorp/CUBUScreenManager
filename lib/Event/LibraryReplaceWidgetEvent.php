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

use CUBU\Entity\Media;
use CUBU\Widget\ModuleWidget;

class LibraryReplaceWidgetEvent extends Event
{
    public static $NAME = 'library.replace.widget.event';

    /** @var ModuleWidget */
    protected $module;

    /** @var \CUBU\Entity\Widget */
    protected $widget;

    /** @var Media */
    protected $newMedia;

    /** @var Media */
    protected $oldMedia;

    /**
     * WidgetEditEvent constructor.
     * @param ModuleWidget $module The Module for the item being uploaded (the replacement)
     * @param \CUBU\Entity\Widget $widget The Widget - it will already have the new media assigned.
     * @param Media $newMedia The replacement Media record
     * @param Media $oldMedia The old Media record
     */
    public function __construct($module, $widget, $newMedia, $oldMedia)
    {
        $this->module = $module;
        $this->widget = $widget;
        $this->newMedia = $newMedia;
        $this->oldMedia = $oldMedia;
    }

    /**
     * @return ModuleWidget
     */
    public function getModule()
    {
        return $this->module;
    }

    /**
     * @return Media
     */
    public function getOldMedia()
    {
        return $this->oldMedia;
    }

    /**
     * @return Media
     */
    public function getNewMedia()
    {
        return $this->newMedia;
    }

    /**
     * @return \CUBU\Entity\Widget
     */
    public function getWidget()
    {
        return $this->widget;
    }
}
