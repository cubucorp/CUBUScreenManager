<?php
/*
 * Copyright (C) 2024 CUBU Signage Ltd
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

use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use CUBU\Entity\Layout;
use CUBU\Entity\Region;
use CUBU\Event\DisplayGroupLoadEvent;
use CUBU\Event\LayoutOwnerChangeEvent;
use CUBU\Event\LayoutSharingChangeEvent;
use CUBU\Event\MediaDeleteEvent;
use CUBU\Event\MediaFullLoadEvent;
use CUBU\Event\PlaylistDeleteEvent;
use CUBU\Event\RegionAddedEvent;
use CUBU\Event\TagDeleteEvent;
use CUBU\Event\UserDeleteEvent;
use CUBU\Factory\LayoutFactory;
use CUBU\Factory\PermissionFactory;
use CUBU\Storage\StorageServiceInterface;

/**
 * Layout events
 */
class LayoutListener
{
    use ListenerLoggerTrait;

    /**
     * @param LayoutFactory $layoutFactory
     * @param StorageServiceInterface $storageService
     * @param \CUBU\Factory\PermissionFactory $permissionFactory
     */
    public function __construct(
        private readonly LayoutFactory $layoutFactory,
        private readonly StorageServiceInterface $storageService,
        private readonly PermissionFactory $permissionFactory
    ) {
    }

    /**
     * @param EventDispatcherInterface $dispatcher
     * @return $this
     */
    public function registerWithDispatcher(EventDispatcherInterface $dispatcher) : LayoutListener
    {
        $dispatcher->addListener(MediaDeleteEvent::$NAME, [$this, 'onMediaDelete']);
        $dispatcher->addListener(UserDeleteEvent::$NAME, [$this, 'onUserDelete']);
        $dispatcher->addListener(DisplayGroupLoadEvent::$NAME, [$this, 'onDisplayGroupLoad']);
        $dispatcher->addListener(MediaFullLoadEvent::$NAME, [$this, 'onMediaLoad']);
        $dispatcher->addListener(LayoutOwnerChangeEvent::$NAME, [$this, 'onOwnerChange']);
        $dispatcher->addListener(TagDeleteEvent::$NAME, [$this, 'onTagDelete']);
        $dispatcher->addListener(PlaylistDeleteEvent::$NAME, [$this, 'onPlaylistDelete']);
        $dispatcher->addListener(LayoutSharingChangeEvent::$NAME, [$this, 'onLayoutSharingChange']);
        $dispatcher->addListener(RegionAddedEvent::$NAME, [$this, 'onRegionAdded']);

        return $this;
    }

    /**
     * @param MediaDeleteEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\GeneralException
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onMediaDelete(MediaDeleteEvent $event)
    {
        $media = $event->getMedia();
        $parentMedia = $event->getParentMedia();

        foreach ($this->layoutFactory->getByBackgroundImageId($media->mediaId) as $layout) {
            if ($media->mediaType == 'image' && $parentMedia != null) {
                $this->getLogger()->debug(sprintf(
                    'Updating layouts with the old media %d as the background image.',
                    $media->mediaId
                ));
                $this->getLogger()->debug(sprintf(
                    'Found layout that needs updating. ID = %d. Setting background image id to %d',
                    $layout->layoutId,
                    $parentMedia->mediaId
                ));

                $layout->backgroundImageId = $parentMedia->mediaId;
            } else {
                $layout->backgroundImageId = null;
            }

            $layout->save(Layout::$saveOptionsMinimum);
        }

        // do we have any full screen Layout linked to this Media item?
        $linkedLayout = $this->layoutFactory->getLinkedFullScreenLayout('media', $media->mediaId);

        if (!empty($linkedLayout)) {
            $linkedLayout->delete();
        }
    }

    /**
     * @param UserDeleteEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\GeneralException
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onUserDelete(UserDeleteEvent $event)
    {
        $user = $event->getUser();
        $function = $event->getFunction();
        $newUser = $event->getNewUser();

        if ($function === 'delete') {
            // Delete any Layouts
            foreach ($this->layoutFactory->getByOwnerId($user->userId) as $layout) {
                $layout->delete();
            }
        } else if ($function === 'reassignAll') {
            // Reassign layouts, regions, region Playlists and Widgets.
            foreach ($this->layoutFactory->getByOwnerId($user->userId) as $layout) {
                $layout->setOwner($newUser->userId, true);
                $layout->save([
                    'notify' => false,
                    'saveTags' => false,
                    'setBuildRequired' => false,
                    'isLayoutReassigned' => true
                ]);
            }
        } else if ($function === 'countChildren') {
            $layouts = $this->layoutFactory->getByOwnerId($user->userId);

            $count = count($layouts);
            $this->getLogger()->debug(
                sprintf(
                    'Counted Children Layouts on User ID %d, there are %d',
                    $user->userId,
                    $count
                )
            );

            $event->setReturnValue($event->getReturnValue() + $count);
        }
    }

    /**
     * @param DisplayGroupLoadEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onDisplayGroupLoad(DisplayGroupLoadEvent $event)
    {
        $displayGroup = $event->getDisplayGroup();

        $displayGroup->layouts = ($displayGroup->displayGroupId != null)
            ? $this->layoutFactory->getByDisplayGroupId($displayGroup->displayGroupId)
            : [];
    }

    /**
     * @param MediaFullLoadEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onMediaLoad(MediaFullLoadEvent $event)
    {
        $media = $event->getMedia();

        $media->layoutBackgroundImages = $this->layoutFactory->getByBackgroundImageId($media->mediaId);
    }

    /**
     * @param LayoutOwnerChangeEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\GeneralException
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function onOwnerChange(LayoutOwnerChangeEvent $event)
    {
        $campaignId = $event->getCampaignId();
        $ownerId = $event->getOwnerId();

        foreach ($this->layoutFactory->getByCampaignId($campaignId, true, true) as $layout) {
            $layout->setOwner($ownerId, true);
            $layout->save(['notify' => false]);
        }
    }

    /**
     * @param TagDeleteEvent $event
     * @return void
     */
    public function onTagDelete(TagDeleteEvent $event)
    {
        $this->storageService->update(
            'DELETE FROM `lktaglayout` WHERE `lktaglayout`.tagId = :tagId',
            ['tagId' => $event->getTagId()]
        );
    }

    /**
     * @param PlaylistDeleteEvent $event
     * @return void
     */
    public function onPlaylistDelete(PlaylistDeleteEvent $event)
    {
        $playlist = $event->getPlaylist();

        // do we have any full screen Layout linked to this playlist?
        $layout = $this->layoutFactory->getLinkedFullScreenLayout('playlist', $playlist->playlistId);

        if (!empty($layout)) {
            $layout->delete();
        }
    }

    /**
     * @param \CUBU\Event\LayoutSharingChangeEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\GeneralException
     */
    public function onLayoutSharingChange(LayoutSharingChangeEvent $event): void
    {
        // Check to see if this Campaign has any Canvas regions
        $layouts = $this->layoutFactory->getByCampaignId($event->getCampaignId(), false, true);
        foreach ($layouts as $layout) {
            $layout->load([
                'loadPlaylists' => false,
                'loadPermissions' => false,
                'loadCampaigns' => false,
                'loadActions' => false,
            ]);

            foreach ($layout->regions as $region) {
                if ($region->type === 'canvas') {
                    $event->addCanvasRegionId($region->getId());
                }
            }
        }
    }

    /**
     * @param \CUBU\Event\RegionAddedEvent $event
     * @return void
     * @throws \CUBU\Support\Exception\InvalidArgumentException
     */
    public function onRegionAdded(RegionAddedEvent $event): void
    {
        if ($event->getRegion()->type === 'canvas') {
            // Set this layout's permissions on the canvas region
            $entityId = $this->permissionFactory->getEntityId(Region::class);
            foreach ($event->getLayout()->permissions as $permission) {
                $new = clone $permission;
                $new->entityId = $entityId;
                $new->objectId = $event->getRegion()->getId();
                $new->save();
            }
        }
    }
}
