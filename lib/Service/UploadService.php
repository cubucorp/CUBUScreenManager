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

namespace CUBU\Service;

use CUBU\Helper\ApplicationState;
use CUBU\Helper\UploadHandler;

/**
 * Upload Service to scaffold an upload handler
 */
class UploadService
{
    /**
     * UploadService constructor.
     * @param string $uploadDir
     * @param array $settings
     * @param LogServiceInterface $logger
     * @param ApplicationState $state
     */
    public function __construct(
        private readonly string $uploadDir,
        private readonly array $settings,
        private readonly LogServiceInterface $logger,
        private readonly ApplicationState $state
    ) {
    }

    /**
     * Create a new upload handler
     * @return UploadHandler
     */
    public function createUploadHandler(): UploadHandler
    {
        // Blue imp requires an extra /
        $handler = new UploadHandler($this->uploadDir, $this->logger->getLoggerInterface(), $this->settings, false);

        return $handler->setState($this->state);
    }
}
