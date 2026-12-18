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

namespace CUBU\Widget\Validator;

use Illuminate\Support\Str;
use CUBU\Entity\Module;
use CUBU\Entity\Widget;
use CUBU\Support\Exception\InvalidArgumentException;
use CUBU\Widget\Provider\WidgetValidatorInterface;
use CUBU\Widget\Provider\WidgetValidatorTrait;

/**
 * Validate that we have a duration greater than 0
 */
class RemoteUrlsZeroDurationValidator implements WidgetValidatorInterface
{
    use WidgetValidatorTrait;

    /**
     * @inheritDoc
     * @throws \CUBU\Support\Exception\InvalidArgumentException
     */
    public function validate(Module $module, Widget $widget, string $stage): void
    {
        $url = urldecode($widget->getOptionValue('uri', ''));
        if ($widget->useDuration === 1
            && $widget->duration <= 0
            && !Str::startsWith($url, 'file://')
            && Str::contains($url, '://')
        ) {
            // This is not a locally stored file, and so we should have a duration
            throw new InvalidArgumentException(
                __('The duration needs to be greater than 0 for remote URLs'),
                'duration'
            );
        } else if ($widget->useDuration === 1 && $widget->duration <= 0) {
            // Locally stored file, still needs a positive duration.
            throw new InvalidArgumentException(
                __('The duration needs to be above 0 for a locally stored file '),
                'duration'
            );
        }
    }
}
