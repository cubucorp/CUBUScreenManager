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

class SubPlaylistItem implements \JsonSerializable
{
    /** @var int */
    public $rowNo;

    /** @var int */
    public $playlistId;

    /** @var string */
    public $spotFill;

    /** @var int */
    public $spotLength;

    /** @var ?int */
    public $spots;

    /** @inheritDoc */
    public function jsonSerialize(): array
    {
        return [
            'rowNo' => $this->rowNo,
            'playlistId' => $this->playlistId,
            'spotFill' => $this->spotFill,
            'spotLength' => $this->spotLength,
            'spots' => $this->spots,
        ];
    }
}
