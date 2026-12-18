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
namespace CUBU\Listener\OnFolderMoving;

use CUBU\Event\FolderMovingEvent;
use CUBU\Factory\MenuBoardFactory;

class MenuBoardListener
{
    /**
     * @var MenuBoardFactory
     */
    private $menuBoardFactory;

    public function __construct(MenuBoardFactory $menuBoardFactory)
    {
        $this->menuBoardFactory = $menuBoardFactory;
    }

    public function __invoke(FolderMovingEvent $event)
    {
        $folder = $event->getFolder();
        $newFolder = $event->getNewFolder();

        foreach ($this->menuBoardFactory->getbyFolderId($folder->getId()) as $menuBoard) {
            $menuBoard->folderId = $newFolder->getId();
            $menuBoard->permissionsFolderId = $newFolder->getPermissionFolderIdOrThis();
            $menuBoard->updateFolders('menu_board');
        }
    }
}
