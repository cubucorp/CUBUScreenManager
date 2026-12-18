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

namespace CUBU\Event;

use CUBU\Connector\DataConnectorScriptProviderInterface;
use CUBU\Entity\DataSet;

/**
 * Event triggered to retrieve the Data Connector JavaScript from a connector.
 */
class DataConnectorScriptRequestEvent extends Event implements DataConnectorScriptProviderInterface
{
    public static $NAME = 'data.connector.script.request';

    /**
     * @var DataSet
     */
    private $dataSet;

    /**
     * @param DataSet $dataSet
     */
    public function __construct(DataSet $dataSet)
    {
        $this->dataSet = $dataSet;
    }

    /**
     * @inheritDoc
     */
    public function getConnectorId(): string
    {
        return $this->dataSet->dataConnectorSource;
    }

    /**
     * @inheritDoc
     */
    public function setScript(string $script): void
    {
        if ($this->dataSet->isRealTime == 0) {
            return;
        }

        // Save the script.
        $this->dataSet->saveScript($script);
    }
}
