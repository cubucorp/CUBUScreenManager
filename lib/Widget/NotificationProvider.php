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
use CUBU\Event\NotificationDataRequestEvent;
use CUBU\Event\NotificationModifiedDtRequestEvent;
use CUBU\Widget\Provider\DataProviderInterface;
use CUBU\Widget\Provider\DurationProviderNumItemsTrait;
use CUBU\Widget\Provider\WidgetProviderInterface;
use CUBU\Widget\Provider\WidgetProviderTrait;

class NotificationProvider implements WidgetProviderInterface
{
    use WidgetProviderTrait;
    use DurationProviderNumItemsTrait;

    public function fetchData(DataProviderInterface $dataProvider): WidgetProviderInterface
    {
        $this->getLog()->debug('fetchData: NotificationProvider passing to event');
        $this->getDispatcher()->dispatch(
            new NotificationDataRequestEvent($dataProvider),
            NotificationDataRequestEvent::$NAME
        );
        return $this;
    }

    public function getDataCacheKey(DataProviderInterface $dataProvider): ?string
    {
        return null;
    }

    public function getDataModifiedDt(DataProviderInterface $dataProvider): ?Carbon
    {
        $event = new NotificationModifiedDtRequestEvent($dataProvider->getDisplayId());
        $this->getDispatcher()->dispatch($event, NotificationModifiedDtRequestEvent::$NAME);
        return $event->getModifiedDt();
    }
}
