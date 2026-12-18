<?php
/*
 * Copyright (C) 2024 CUBU Signage Ltd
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


namespace CUBU\Helper;

use Monolog\LogRecord;

/**
 * Class RouteLogProcessor
 *  a process to add route/method information to the log record
 * @package CUBU\Helper
 */
class RouteLogProcessor
{
    /**
     * Log Processor
     * @param string $route
     * @param string $method
     */
    public function __construct(
        private readonly string $route,
        private readonly string $method
    ) {
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        $record['extra']['method'] = $this->method;
        $record['extra']['route'] = $this->route;
        return $record;
    }
}
