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

namespace CUBU\Widget\Definition;

use OpenApi\Attributes as OA;

/**
 * A class representing an instance of a group property to put a property in assigned Tab
 */
#[OA\Schema(schema: 'PropertyGroup')]
class PropertyGroup implements \JsonSerializable
{
    #[OA\Property()]
    public $id;
    #[OA\Property()]
    public $expanded;
    #[OA\Property()]
    public $title;
    #[OA\Property()]
    public $helpText;

    /** @inheritDoc */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'expanded' => $this->expanded,
            'title' => $this->title,
            'helpText' => $this->helpText
        ];
    }
}
