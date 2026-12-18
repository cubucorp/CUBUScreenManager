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

use CUBU\Entity\Widget;

/**
 * Widget Edit Event
 */
class SubPlaylistDurationEvent extends Event
{
    public static $NAME = 'widget.sub-playlist.duration';

    /** @var \CUBU\Entity\Widget */
    protected $widget;

    /** @var int */
    private $duration;

    /**
     * constructor.
     * @param \CUBU\Entity\Widget $widget
     */
    public function __construct(\CUBU\Entity\Widget $widget)
    {
        $this->widget = $widget;
        $this->duration = 0;
    }

    /**
     * @return \CUBU\Entity\Widget
     */
    public function getWidget(): Widget
    {
        return $this->widget;
    }

    /**
     * Get the duration
     * @return int
     */
    public function getDuration(): int
    {
        return $this->duration;
    }

    /**
     * @param int $duration
     * @return $this
     */
    public function appendDuration(int $duration): SubPlaylistDurationEvent
    {
        $this->duration += $duration;
        return $this;
    }
}
