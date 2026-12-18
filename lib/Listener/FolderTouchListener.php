<?php
/*
 * Copyright (C) 2026 CUBU Signage Ltd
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

namespace CUBU\Listener;

use CUBU\Event\FolderTouchEvent;
use CUBU\Factory\FolderFactory;

class FolderTouchListener
{
    public function __construct(private readonly FolderFactory $folderFactory)
    {
    }

    public function onFolderTouch(FolderTouchEvent $event): void
    {
        $this->folderFactory->getById($event->getNewFolderId())->touch();

        if ($event->getOldFolderId() !== null
            && $event->getOldFolderId() !== $event->getNewFolderId()
        ) {
            $this->folderFactory->getById($event->getOldFolderId())->touch();
        }
    }
}
