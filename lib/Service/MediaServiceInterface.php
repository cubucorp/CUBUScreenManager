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

namespace CUBU\Service;

use Slim\Routing\RouteParser;
use Stash\Interfaces\PoolInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use CUBU\Entity\User;
use CUBU\Factory\FontFactory;
use CUBU\Factory\MediaFactory;
use CUBU\Helper\SanitizerService;
use CUBU\Storage\StorageServiceInterface;
use CUBU\Support\Exception\ConfigurationException;
use CUBU\Support\Exception\GeneralException;
use CUBU\Support\Exception\NotFoundException;

/**
 * MediaServiceInterface
 * Provides common functionality for library media
 */
interface MediaServiceInterface
{
    /**
     * MediaService constructor.
     * @param ConfigServiceInterface $configService
     * @param LogServiceInterface $logService
     * @param StorageServiceInterface $store
     * @param SanitizerService $sanitizerService
     * @param PoolInterface $pool
     * @param MediaFactory $mediaFactory
     * @param FontFactory $fontFactory
     */
    public function __construct(
        ConfigServiceInterface $configService,
        LogServiceInterface $logService,
        StorageServiceInterface $store,
        SanitizerService $sanitizerService,
        PoolInterface $pool,
        MediaFactory $mediaFactory,
        FontFactory $fontFactory
    );

    /**
     * @param User $user
     */
    public function setUser(User $user): MediaServiceInterface;

    /**
     * @return User
     */
    public function getUser(): User;

    /**
     * @return PoolInterface
     */
    public function getPool() : PoolInterface;

    /**
     * @param \Symfony\Component\EventDispatcher\EventDispatcherInterface $dispatcher
     * @return MediaServiceInterface
     */
    public function setDispatcher(EventDispatcherInterface $dispatcher): MediaServiceInterface;

    /**
     * Library Usage
     * @return int
     */
    public function libraryUsage(): int;

    /**
     * @return $this
     * @throws \CUBU\Support\Exception\ConfigurationException
     */
    public function initLibrary(): MediaServiceInterface;

    /**
     * @return $this
     * @throws \CUBU\Support\Exception\LibraryFullException
     */
    public function checkLibraryOrQuotaFull($isCheckUser = false): MediaServiceInterface;

    /**
     * @param $size
     * @return \CUBU\Service\MediaService
     * @throws \CUBU\Support\Exception\InvalidArgumentException
     */
    public function checkMaxUploadSize($size): MediaServiceInterface;

    /**
     * Get download info for a URL
     *  we're looking for the file size and the extension
     * @param $url
     * @return array
     */
    public function getDownloadInfo($url): array;

    /**
     * @return array|mixed
     * @throws ConfigurationException
     * @throws \CUBU\Support\Exception\DuplicateEntityException
     * @throws \CUBU\Support\Exception\GeneralException
     * @throws \CUBU\Support\Exception\InvalidArgumentException
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function updateFontsCss();

    /**
     * @param $libraryFolder
     * @throws ConfigurationException
     */
    public static function ensureLibraryExists($libraryFolder);

    /**
     * Remove temporary files
     */
    public function removeTempFiles();

    /**
     * Removes all expired media files
     * @throws NotFoundException
     * @throws GeneralException
     */
    public function removeExpiredFiles();
}
