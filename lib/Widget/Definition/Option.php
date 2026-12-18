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
 * Option: typically used when paired with a dropdown
 */
#[OA\Schema(schema: 'Option')]
class Option implements \JsonSerializable
{
    #[OA\Property(description: 'Name')]
    /**
     * @var string
     */
    public $name;

    #[OA\Property(description: 'Image: optional image asset')]
    /**
     * @var string
     */
    public $image;

    #[OA\Property(description: 'Set', type: 'array', items: new OA\Items(type: 'string'))]
    /**
     * @var string[]
     */
    public $set = [];

    #[OA\Property(description: 'Title: shown in the dropdown/select')]
    /**
     * @var string
     */
    public $title;

    /**
     * @inheritDoc
     */
    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'image' => $this->image,
            'set' => $this->set,
            'title' => $this->title
        ];
    }
}
