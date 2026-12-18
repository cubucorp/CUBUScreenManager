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

namespace CUBU\Widget\DataType;

use CUBU\Widget\Definition\DataType;

/**
 * Product Category (primarily used for the Menu Board component)
 */
class ProductCategory implements \JsonSerializable, DataTypeInterface
{
    public $name;
    public $description;
    public $image;

    public function getDefinition(): DataType
    {
        $dataType = new DataType();
        $dataType->id = 'product-category';
        $dataType->name = __('Product Category');
        $dataType->addField('name', __('Name'), 'string');
        $dataType->addField('description', __('Description'), 'string');
        $dataType->addField('image', __('Image'), 'int');
        return $dataType;
    }

    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image,
        ];
    }
}
