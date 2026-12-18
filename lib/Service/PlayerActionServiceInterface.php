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
namespace CUBU\Service;

use CUBU\Entity\XmrTargetInterface;
use CUBU\Support\Exception\GeneralException;
use CUBU\XMR\PlayerAction;

/**
 * Interface PlayerActionServiceInterface
 * @package CUBU\Service
 */
interface PlayerActionServiceInterface
{
    /**
     * PlayerActionHelper constructor.
     */
    public function __construct(ConfigServiceInterface $config, LogServiceInterface $log, bool $triggerPlayerActions);

    /**
     * @param XmrTargetInterface[]|XmrTargetInterface $displays
     * @param PlayerAction $action
     * @throws GeneralException
     */
    public function sendAction($displays, $action): void;

    /**
     * Get the queue
     */
    public function getQueue(): array;

    /**
     * Process the Queue of Actions
     * @throws GeneralException
     */
    public function processQueue(): void;
}
