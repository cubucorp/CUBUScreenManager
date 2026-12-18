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
 * Represents a condition for a test
 */
#[OA\Schema(schema: 'Condition')]
class Condition implements \JsonSerializable
{
    public $field;
    public $type;
    public $value;

    /** @inheritDoc */
    public function jsonSerialize(): array
    {
        return [
            'field' => $this->field,
            'type' => $this->type,
            'value' => $this->value
        ];
    }
}
