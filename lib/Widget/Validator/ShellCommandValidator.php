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

use CUBU\Entity\Module;
use CUBU\Entity\Widget;
use CUBU\Support\Exception\InvalidArgumentException;
use CUBU\Widget\Provider\WidgetValidatorInterface;
use CUBU\Widget\Provider\WidgetValidatorTrait;

/**
 * Ensure a command has been entered somewhere in the widget
 */
class ShellCommandValidator implements WidgetValidatorInterface
{
    use WidgetValidatorTrait;

    /** @inheritDoc */
    public function validate(Module $module, Widget $widget, string $stage): void
    {
        if ($widget->getOptionValue('globalCommand', '') == ''
            && $widget->getOptionValue('androidCommand', '') == ''
            && $widget->getOptionValue('windowsCommand', '') == ''
            && $widget->getOptionValue('linuxCommand', '') == ''
            && $widget->getOptionValue('commandCode', '') == ''
            && $widget->getOptionValue('webosCommand', '') == ''
            && $widget->getOptionValue('tizenCommand', '') == ''
            && $widget->getOptionValue('chromeosCommand', '') == ''
        ) {
            throw new InvalidArgumentException(__('You must enter a command'), 'command');
        }
    }
}
