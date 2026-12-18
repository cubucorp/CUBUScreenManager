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
 * Product DataType (primarily used for the Menu Board component)
 */
class Product implements \JsonSerializable, DataTypeInterface
{
    public $name;
    public $price;
    public $description;
    public $availability;
    public $allergyInfo;
    public $calories;
    public $image;
    public $productOptions;

    public function getDefinition(): DataType
    {
        $dataType = new DataType();
        $dataType->id = 'product';
        $dataType->name = __('Product');
        $dataType->addField('name', __('Name'), 'string');
        $dataType->addField('price', __('Price'), 'decimal');
        $dataType->addField('description', __('Description'), 'string');
        $dataType->addField('availability', __('Availability'), 'int');
        $dataType->addField('allergyInfo', __('Allergy Information'), 'string');
        $dataType->addField('calories', __('Calories'), 'string');
        $dataType->addField('image', __('Image'), 'int');
        $dataType->addField('productOptions', __('Product Options'), 'array');
        return $dataType;
    }

    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'availability' => $this->availability,
            'calories' => $this->calories,
            'allergyInfo' => $this->allergyInfo,
            'image' => $this->image,
            'productOptions' => $this->productOptions,
        ];
    }
}
