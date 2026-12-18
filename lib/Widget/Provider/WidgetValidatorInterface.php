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

namespace CUBU\Widget\Provider;

use Psr\Log\LoggerInterface;
use CUBU\Entity\Module;
use CUBU\Entity\Widget;

/**
 * Widget Validator Interface
 * --------------------------
 * Used to validate the properties of a module after it all of its individual properties and those of its
 * template have been validated via their property rules.
 */
interface WidgetValidatorInterface
{
    public function getLog(): LoggerInterface;

    public function setLog(LoggerInterface $logger): WidgetValidatorInterface;

    /**
     * Validate the widget provided
     * @param Module $module The Module
     * @param Widget $widget The Widget - this is read only
     * @param string $stage Which stage are we validating, either `save` or `status`
     */
    public function validate(Module $module, Widget $widget, string $stage): void;
}
