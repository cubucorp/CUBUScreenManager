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

use CUBU\Service\ImageProcessingServiceInterface;
use Intervention\Image\Exceptions\DecoderException;
use Intervention\Image\ImageManager;

/**
 * Class ImageProcessingService
 * @package CUBU\Service
 */
class ImageProcessingService implements ImageProcessingServiceInterface
{

    /** @var LogServiceInterface */
    private $log;

    /**
     * @inheritdoc
     */
    public function __construct()
    {

    }

    /**
     * @inheritdoc
     */
    public function setDependencies($log)
    {
        $this->log = $log;
        return $this;
    }

    /** @inheritdoc */
    public function resizeImage($filePath, $width, $height)
    {
        try {
            $img = ImageManager::gd()->read($filePath);
            // No upsize() constraint originally, so upsizing is allowed - scale() matches.
            $img->scale($width, $height);

            // Get the updated height and width
            $updatedHeight = $img->height();
            $updatedWidth = $img->width();

            $img->save($filePath);
        } catch (DecoderException $notReadableException) {
            $this->log->error('Image not readable: ' . $notReadableException->getMessage());
        }

        return [
            'filePath' => $filePath,
            'height' => $updatedHeight ?? $height,
            'width' => $updatedWidth ?? $width
        ];
    }
}
