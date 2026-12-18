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

use CUBU\Connector\ProviderDetails;

/**
 * Get a list of template providers
 */
class TemplateProviderListEvent extends Event
{
    protected static $NAME = 'connector.provider.template.list';
    /**
     * @var array
     */
    private mixed $providers;

    public function __construct($providers = [])
    {
        $this->providers = $providers;
    }

    /**
     * @param ProviderDetails $provider
     * @return TemplateProviderListEvent
     */
    public function addProvider(ProviderDetails $provider): TemplateProviderListEvent
    {
        $this->providers[] = $provider;
        return $this;
    }

    /**
     * @return ProviderDetails[]
     */
    public function getProviders(): array
    {
        return $this->providers;
    }
}
