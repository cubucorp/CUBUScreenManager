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

namespace CUBU\Helper;

class LibraryDescription
{
    /**
     * Get the media released description
     * @param $released
     * @return string
     */
    public static function getMediaReleasedDescription($released): string
    {
        return match ($released) {
            1 => '',
            2 => __('The uploaded image is too large and cannot be processed, please use another image.'),
            default => __('This image will be resized according to set thresholds and limits.'),
        };
    }

    /**
     * Get the media enable stat description
     * @param $enableStat
     * @return string
     */
    public static function getMediaEnableStatDescription($enableStat): string
    {
        return match ($enableStat) {
            'On' => __('This Media has enable stat collection set to ON'),
            'Off' => __('This Media has enable stat collection set to OFF'),
            default => __('This Media has enable stat collection set to INHERIT'),
        };
    }
}
