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
use CUBU\Factory\FolderFactory;

class FolderListener
{
    /**
     * @var FolderFactory
     */
    private $folderFactory;

    public function __construct(FolderFactory $folderFactory)
    {
        $this->folderFactory = $folderFactory;
    }

    public function __invoke(FolderMovingEvent $event)
    {
        $merge = $event->getIsMerge();

        if ($merge) {
            $folder = $event->getFolder();
            $newFolder = $event->getNewFolder();

            // on merge we delete the original Folder and move its content to the new selected folder
            // sub-folders are moved to their new parent as well
            foreach (array_filter(explode(',', $folder->children ?? '')) as $childFolderId) {
                $childFolder = $this->folderFactory->getById($childFolderId, 0);
                $childFolder->updateFoldersAfterMove($folder->getId(), $newFolder->getId());
            }
        }
    }
}
