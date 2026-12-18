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

namespace CUBU\Entity;

/**
 * Campaign Progress
 */
class CampaignProgress implements \JsonSerializable
{
    /** @var int */
    public $daysIn = 0;

    /** @var int */
    public $daysTotal = 0;

    /** @var float */
    public $targetPerDay = 0.0;

    /** @var float */
    public $progressTime = 0.0;

    /** @var float */
    public $progressTarget = 0.0;

    /** @inheritDoc */
    public function jsonSerialize(): array
    {
        return [
            'daysIn' => $this->daysIn,
            'daysTotal' => $this->daysTotal,
            'targetPerDay' => $this->targetPerDay,
            'progressTime' => $this->progressTime,
            'progressTarget' => $this->progressTarget,
        ];
    }
}
