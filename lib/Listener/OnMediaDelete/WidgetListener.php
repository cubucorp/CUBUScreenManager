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

namespace CUBU\Listener\OnMediaDelete;

use CUBU\Event\MediaDeleteEvent;
use CUBU\Factory\ModuleFactory;
use CUBU\Factory\WidgetFactory;
use CUBU\Listener\ListenerLoggerTrait;
use CUBU\Storage\StorageServiceInterface;

class WidgetListener
{
    use ListenerLoggerTrait;

    /** @var WidgetFactory */
    private $widgetFactory;

    /** @var \CUBU\Factory\ModuleFactory */
    private $moduleFactory;

    /** @var StorageServiceInterface */
    private $storageService;

    public function __construct(
        StorageServiceInterface $storageService,
        WidgetFactory $widgetFactory,
        ModuleFactory $moduleFactory
    ) {
        $this->storageService = $storageService;
        $this->widgetFactory = $widgetFactory;
        $this->moduleFactory = $moduleFactory;
    }

    /**
     * @param MediaDeleteEvent $event
     * @throws \CUBU\Support\Exception\GeneralException
     */
    public function __invoke(MediaDeleteEvent $event)
    {
        $media = $event->getMedia();
        $parentMedia = $event->getParentMedia();

        foreach ($this->widgetFactory->getByMediaId($media->mediaId) as $widget) {
            $widget->unassignMedia($media->mediaId);

            if ($parentMedia != null) {
                // Assign the parent media to the widget instead
                $widget->assignMedia($parentMedia->mediaId);

                // Swap any audio nodes over to this new widget media assignment.
                $this->storageService->update('
                  UPDATE `lkwidgetaudio` SET mediaId = :mediaId WHERE widgetId = :widgetId AND mediaId = :oldMediaId
                ', [
                    'mediaId' => $parentMedia->mediaId,
                    'widgetId' => $widget->widgetId,
                    'oldMediaId' => $media->mediaId
                ]);
            } else {
                // Also delete the `lkwidgetaudio`
                foreach ($widget->audio as $audio) {
                    $widget->unassignAudioById($audio->mediaId);
                    $audio->delete();
                }
            }

            // This action might result in us deleting a widget (unless we are a temporary file with an expiry date)
            if ($media->mediaType != 'module'
                && $this->moduleFactory->getByType($widget->type)->regionSpecific === 0
                && count($widget->mediaIds) <= 0
            ) {
                $widget->delete();
            } else {
                $widget->save(['saveWidgetOptions' => false]);
            }
        }
    }
}
