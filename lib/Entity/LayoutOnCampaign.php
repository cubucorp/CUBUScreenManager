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

namespace CUBU\Entity;

use OpenApi\Attributes as OA;

/**
 * Layout linked to a Campaign
 */
#[OA\Schema]
class LayoutOnCampaign implements \JsonSerializable
{
    use EntityTrait;

    public $lkCampaignLayoutId;
    public $campaignId;
    public $layoutId;
    public $displayOrder;

    public $dayPartId;
    public $daysOfWeek;
    public $geoFence;

    /**
     * @var string
     */
    #[OA\Property(description: 'The Layout name (readonly)')]
    public $layout;

    /**
     * @var string
     */
    #[OA\Property(description: 'The Layout campaignId (readonly)')]
    public $layoutCampaignId;

    /**
     * @var integer
     */
    #[OA\Property(description: 'The owner id (readonly))')]
    public $ownerId;

    /**
     * @var integer
     */
    #[OA\Property(description: 'The duration (readonly))')]
    public $duration;

    /**
     * @var string
     */
    #[OA\Property(description: 'The dayPart (readonly)')]
    public $dayPart;
}
