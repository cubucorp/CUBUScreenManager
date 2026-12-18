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

namespace CUBU\Controller;

use Psr\Http\Message\ResponseInterface;
use Slim\Http\Response as Response;
use Slim\Http\ServerRequest as Request;
use CUBU\Factory\MediaFactory;
use CUBU\Factory\ModuleFactory;
use CUBU\Helper\ByteFormatter;
use CUBU\Storage\StorageServiceInterface;
use CUBU\Support\Exception\NotFoundException;

/**
 * Class MediaManager
 * @package CUBU\Controller
 */
class MediaManager extends Base
{
    public function __construct(
        private readonly StorageServiceInterface $store,
        private readonly ModuleFactory           $moduleFactory,
        private readonly MediaFactory            $mediaFactory,
    ) {
    }

    /**
     * Get the library usage
     * @throws \CUBU\Support\Exception\NotFoundException
     */
    public function getLibraryUsage(Request $request, Response $response): Response|ResponseInterface
    {
        // Set up some suffixes
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $params = [];

        // Library Size in Bytes
        $sql = '
            SELECT COUNT(`mediaId`) AS countOf,
                IFNULL(SUM(`FileSize`), 0) AS SumSize,
                `type`
              FROM `media`
             WHERE 1 = 1 ';

        $this->mediaFactory->viewPermissionSql(
            'CUBU\Entity\Media',
            $sql,
            $params,
            '`media`.mediaId',
            '`media`.userId',
            [],
            'media.permissionsFolderId'
        );
        $sql .= ' GROUP BY type ';
        $sql .= ' ORDER BY 2 ';

        $results = $this->store->select($sql, $params);

        $libraryUsage = [];
        $totalCount = 0;
        $totalSize = 0;
        foreach ($results as $library) {
            $bytes = doubleval($library['SumSize']);
            $totalSize += $bytes;
            $totalCount += $library['countOf'];

            try {
                $title = $this->moduleFactory->getByType($library['type'])->name;
            } catch (NotFoundException) {
                $title = $library['type'] === 'module' ? __('Widget cache') : ucfirst($library['type']);
            }
            $libraryUsage[] = [
                'title' => $title,
                'count' => $library['countOf'],
                'size' => $bytes,
            ];
        }

        // Decide what our units are going to be, based on the size
        $base = ($totalSize === 0) ? 0 : floor(log($totalSize) / log(1024));

        return $response
            ->withStatus(200)
            ->withJson([
                'library' => [
                    'countOf' => $totalCount,
                    'size' => ByteFormatter::format($totalSize, 1, true),
                    'types' => $libraryUsage,
                    'typesSuffix' => $suffixes[$base],
                    'typesBase' => $base,
                ]
            ]);
    }
}
