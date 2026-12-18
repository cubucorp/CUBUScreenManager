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

namespace CUBU\XMR;

class CommandAction extends PlayerAction
{
    protected $commandCode;

    public function __construct()
    {
        $this->setQos(8);
    }

    /**
     * Set the command code
     * @param string $code
     * @return $this
     */
    public function setCommandCode($code)
    {
        $this->commandCode = $code;
        return $this;
    }

    public function getMessage(): string
    {
        $this->action = 'commandAction';

        if ($this->commandCode == '') {
            throw new PlayerActionException('Missing Command Code');
        }

        return $this->serializeToJson(['commandCode']);
    }
}
