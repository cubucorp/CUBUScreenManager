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
namespace CUBU\Event;

use CUBU\Entity\Widget;
use CUBU\Widget\SubPlaylistItem;

/**
 * Widget Edit Event
 */
class SubPlaylistItemsEvent extends Event
{
    public static $NAME = 'widget.sub-playlist.items';

    /** @var \CUBU\Entity\Widget */
    protected $widget;

    /** @var SubPlaylistItem[] */
    private $items = [];

    /**
     * constructor.
     * @param \CUBU\Entity\Widget $widget
     */
    public function __construct(\CUBU\Entity\Widget $widget)
    {
        $this->widget = $widget;
    }

    /**
     * @return Widget
     */
    public function getWidget(): Widget
    {
        return $this->widget;
    }

    /**
     * @return SubPlaylistItem[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @param array $items
     * @return $this
     */
    public function setItems(array $items): SubPlaylistItemsEvent
    {
        $this->items += $items;
        return $this;
    }
}
