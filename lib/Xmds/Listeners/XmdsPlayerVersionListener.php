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

namespace CUBU\Xmds\Listeners;

use CUBU\Event\XmdsDependencyListEvent;
use CUBU\Event\XmdsDependencyRequestEvent;
use CUBU\Factory\PlayerVersionFactory;
use CUBU\Listener\ListenerLoggerTrait;
use CUBU\Support\Exception\NotFoundException;
use CUBU\Xmds\Entity\Dependency;

/**
 * A listener to supply player version files to players
 */
class XmdsPlayerVersionListener
{
    use ListenerLoggerTrait;

    use XmdsListenerTrait;

    /**
     * @var PlayerVersionFactory
     */
    private $playerVersionFactory;

    public function __construct(PlayerVersionFactory $playerVersionFactory)
    {
        $this->playerVersionFactory = $playerVersionFactory;
    }

    public function onDependencyList(XmdsDependencyListEvent $event): void
    {
        $this->getLogger()->debug('onDependencyList: XmdsPlayerVersionListener');

        // We do not supply a dependency to SSSP players.
        if ($event->getDisplay()->clientType === 'sssp') {
            return;
        }

        try {
            $playerVersionMediaId = $event->getDisplay()
                ->getSetting('versionMediaId', null, ['displayOverride' => true]);

            // If it isn't set, then we have nothing to do.
            if (empty($playerVersionMediaId)) {
                return;
            }

            $version = $this->playerVersionFactory->getById($playerVersionMediaId);
            $event->addDependency(
                'playersoftware',
                $version->versionId,
                'playersoftware/' . $version->fileName,
                $version->size,
                $version->md5,
                true,
                $this->getLegacyId($playerVersionMediaId, Dependency::LEGACY_ID_OFFSET_PLAYER_SOFTWARE)
            );
        } catch (NotFoundException $notFoundException) {
            // Ignore this
            $this->getLogger()->error('onDependencyList: player version not found for displayId '
                . $event->getDisplay()->displayId);
        }
    }

    public function onDependencyRequest(XmdsDependencyRequestEvent $event)
    {
        $this->getLogger()->debug('onDependencyRequest: XmdsPlayerVersionListener');

        if ($event->getFileType() === 'playersoftware') {
            $version = $this->playerVersionFactory->getById($event->getRealId());
            $event->setRelativePathToLibrary('playersoftware/' . $version->fileName);
        }
    }
}
