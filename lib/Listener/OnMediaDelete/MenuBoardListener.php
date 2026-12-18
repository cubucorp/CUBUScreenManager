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

namespace CUBU\Listener\OnMediaDelete;

use CUBU\Event\MediaDeleteEvent;
use CUBU\Factory\MenuBoardCategoryFactory;
use CUBU\Factory\MenuBoardFactory;
use CUBU\Listener\ListenerLoggerTrait;
use CUBU\Support\Exception\InvalidArgumentException;
use CUBU\Support\Exception\NotFoundException;

class MenuBoardListener
{
    use ListenerLoggerTrait;

    /** @var MenuBoardCategoryFactory */
    private $menuBoardCategoryFactory;

    /** @var MenuBoardFactory */
    private $menuBoardFactory;

    public function __construct($menuBoardCategoryFactory, $menuBoardFactory)
    {
        $this->menuBoardCategoryFactory = $menuBoardCategoryFactory;
        $this->menuBoardFactory = $menuBoardFactory;
    }

    /**
     * @param MediaDeleteEvent $event
     * @throws InvalidArgumentException
     */
    public function __invoke(MediaDeleteEvent $event)
    {
        $media = $event->getMedia();
        $affectedMenuIds = [];

        foreach ($this->menuBoardCategoryFactory->query(null, ['mediaId' => $media->mediaId]) as $category) {
            $category->mediaId = null;
            $category->save();
            $affectedMenuIds[$category->menuId] = true;
        }

        foreach ($this->menuBoardCategoryFactory->getProductData(null, ['mediaId' => $media->mediaId]) as $product) {
            $product->mediaId = null;
            $product->save();
            $affectedMenuIds[$product->menuId] = true;
        }

        foreach (array_keys($affectedMenuIds) as $menuId) {
            try {
                $this->menuBoardFactory->getById($menuId)->touch();
            } catch (NotFoundException) {
                $this->getLogger()->error('MenuBoardListener: menu board ' . $menuId . ' not found while touching');
            }
        }
    }
}
