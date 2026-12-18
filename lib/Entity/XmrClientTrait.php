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
namespace CUBU\Entity;

/**
 * Shared XMR client-capability logic.
 * Requires the using class to expose public $clientType (string) and $clientCode (int).
 */
trait XmrClientTrait
{
    public function isWebSocketXmrSupported(): bool
    {
        return $this->clientType === 'chromeOS'
            || ($this->clientType === 'linux' && $this->clientCode >= 400)
            || ($this->clientType === 'windows' && $this->clientCode >= 407)
            || ($this->clientType === 'android' && $this->clientCode >= 408)
            || ($this->clientType === 'lg' && $this->clientCode >= 418)
            || ($this->clientType === 'sssp' && $this->clientCode >= 418);
    }
}
