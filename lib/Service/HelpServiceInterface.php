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

namespace CUBU\Service;

use CUBU\Entity\HelpLink;

/**
 * Return help links for a page.
 * @package CUBU\Service
 */
interface HelpServiceInterface
{
    /**
     * Get the landing page
     * @return string
     */
    public function getLandingPage(): string;

    /**
     * Get links for page
     * @param string $pageName The page name to return links for
     * @return HelpLink[]
     */
    public function getLinksForPage(string $pageName): array;
}
