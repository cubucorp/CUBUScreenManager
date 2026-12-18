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
 * A class representing one template extending another
 */
#[OA\Schema(schema: 'Extend')]
class Extend implements \JsonSerializable
{
    #[OA\Property()]
    public $template;
    #[OA\Property()]
    public $override;
    #[OA\Property()]
    public $with;
    #[OA\Property()]
    public $escapeHtml;

    /** @inheritDoc */
    public function jsonSerialize(): array
    {
        return [
            'template' => $this->template,
            'override' => $this->override,
            'with' => $this->with,
            'escapeHtml' => $this->escapeHtml,
        ];
    }
}
