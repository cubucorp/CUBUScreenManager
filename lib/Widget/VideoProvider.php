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

namespace CUBU\Widget;

use Carbon\Carbon;
use CUBU\Support\Exception\NotFoundException;
use CUBU\Widget\Provider\DataProviderInterface;
use CUBU\Widget\Provider\DurationProviderInterface;
use CUBU\Widget\Provider\WidgetProviderInterface;
use CUBU\Widget\Provider\WidgetProviderTrait;

/**
 * Handles setting the correct video duration.
 */
class VideoProvider implements WidgetProviderInterface
{
    use WidgetProviderTrait;

    public function fetchData(DataProviderInterface $dataProvider): WidgetProviderInterface
    {
        return $this;
    }

    public function fetchDuration(DurationProviderInterface $durationProvider): WidgetProviderInterface
    {
        // If we have not been provided a specific duration, we should use the duration stored in the library
        try {
            if ($durationProvider->getWidget()->useDuration === 0) {
                $durationProvider->setDuration($durationProvider->getWidget()->getDurationForMedia());
            }
        } catch (NotFoundException) {
            $this->getLog()->error('fetchDuration: video/audio without primaryMediaId. widgetId: '
                . $durationProvider->getWidget()->getId());
        }
        return $this;
    }

    public function getDataCacheKey(DataProviderInterface $dataProvider): ?string
    {
        // No special cache key requirements.
        return null;
    }

    public function getDataModifiedDt(DataProviderInterface $dataProvider): ?Carbon
    {
        return null;
    }
}
