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

use CUBU\Event\XmdsDependencyRequestEvent;
use CUBU\Factory\ModuleFactory;
use CUBU\Factory\ModuleTemplateFactory;
use CUBU\Listener\ListenerConfigTrait;
use CUBU\Listener\ListenerLoggerTrait;
use CUBU\Support\Exception\NotFoundException;

/**
 * Listener which handles requests for assets.
 */
class XmdsAssetsListener
{
    use ListenerLoggerTrait;
    use ListenerConfigTrait;

    /** @var \CUBU\Factory\ModuleFactory */
    private $moduleFactory;

    /** @var \CUBU\Factory\ModuleTemplateFactory */
    private $moduleTemplateFactory;

    /**
     * @param \CUBU\Factory\ModuleFactory $moduleFactory
     * @param \CUBU\Factory\ModuleTemplateFactory $moduleTemplateFactory
     */
    public function __construct(ModuleFactory $moduleFactory, ModuleTemplateFactory $moduleTemplateFactory)
    {
        $this->moduleFactory = $moduleFactory;
        $this->moduleTemplateFactory = $moduleTemplateFactory;
    }

    public function onDependencyRequest(XmdsDependencyRequestEvent $event): void
    {
        $this->getLogger()->debug('onDependencyRequest: XmdsAssetsListener');

        if ($event->getFileType() === 'asset') {
            // Get the asset using only the assetId.
            try {
                $asset = $this->moduleFactory
                    ->getAssetsFromAnywhereById($event->getRealId(), $this->moduleTemplateFactory);

                if ($asset->isSendToPlayer()) {
                    // Make sure the asset cache is there
                    $asset->updateAssetCache($this->getConfig()->getSetting('LIBRARY_LOCATION'));

                    // Return the full path to this asset
                    $event->setRelativePathToLibrary('assets/' . $asset->getFilename());
                    $event->stopPropagation();
                } else {
                    $this->getLogger()->debug('onDependencyRequest: asset found but is cms only');
                }
            } catch (NotFoundException $notFoundException) {
                $this->getLogger()->info('onDependencyRequest: No asset found for assetId: '
                    . $event->getRealId());
            }
        }
    }
}
