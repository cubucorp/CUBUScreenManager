<?php
/*
 * Copyright (C) 2020 CUBU Signage Ltd
 *
 * CUBU - Digital Signage - http://www.CUBU.org.uk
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
namespace CUBU\Twig;

use Twig\Extension\AbstractExtension;
use CUBU\Helper\ByteFormatter;

/**
 * Class ByteFormatterTwigExtension
 * @package CUBU\Twig
 */
class ByteFormatterTwigExtension extends AbstractExtension
{
    public function getName()
    {
        return 'byteFormatter';
    }

    public function getFilters()
    {
        return array(
            new \Twig\TwigFilter('byteFormat', array($this, 'byteFormat'))
        );
    }

    public function byteFormat($bytes)
    {
        return ByteFormatter::format($bytes);
    }
}
