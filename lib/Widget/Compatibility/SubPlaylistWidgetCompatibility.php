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

namespace CUBU\Widget\Compatibility;

use CUBU\Entity\Widget;
use CUBU\Widget\Provider\WidgetCompatibilityInterface;
use CUBU\Widget\Provider\WidgetCompatibilityTrait;
use CUBU\Widget\SubPlaylistItem;

/**
 * Convert widget from an old schema to a new schema
 */
class SubPlaylistWidgetCompatibility implements WidgetCompatibilityInterface
{
    use WidgetCompatibilityTrait;

    /** @inheritdoc
     */
    public function upgradeWidget(Widget $widget, int $fromSchema, int $toSchema): bool
    {
        $this->getLog()->debug('upgradeWidget: ' . $widget->getId() . ' from: ' . $fromSchema . ' to: ' . $toSchema);

        $upgraded = false;
        $playlists = [];
        $playlistIds = [];

        // subPlaylistOptions and subPlaylistIds are no longer in use from 2.3
        // we need to capture these options to support Layout with sub-playlist import from older CMS
        foreach ($widget->widgetOptions as $option) {
            if ($option->option === 'subPlaylists') {
                $playlists = json_decode($widget->getOptionValue('subPlaylists', '[]'), true);
            }

            if ($option->option === 'subPlaylistIds') {
                $playlistIds = json_decode($widget->getOptionValue('subPlaylistIds', '[]'), true);
            }

            if ($option->option === 'subPlaylistOptions') {
                $subPlaylistOptions = json_decode($widget->getOptionValue('subPlaylistOptions', '[]'), true);
            }
        }

        if (count($playlists) <= 0) {
            $i = 0;
            foreach ($playlistIds as $playlistId) {
                $i++;
                $playlists[] = [
                    'rowNo' => $i,
                    'playlistId' => $playlistId,
                    'spotFill' => $subPlaylistOptions[$playlistId]['subPlaylistIdSpotFill'] ?? null,
                    'spotLength' => $subPlaylistOptions[$playlistId]['subPlaylistIdSpotLength'] ?? null,
                    'spots' => $subPlaylistOptions[$playlistId]['subPlaylistIdSpots'] ?? null,
                ];
            }

            $playlistItems = [];
            foreach ($playlists as $playlist) {
                $item = new SubPlaylistItem();
                $item->rowNo = intval($playlist['rowNo']);
                $item->playlistId = $playlist['playlistId'];
                $item->spotFill = $playlist['spotFill'] ?? '';
                $item->spotLength =  $playlist['spotLength'] !== '' ? intval($playlist['spotLength']) : '';
                $item->spots = $playlist['spots'] !== '' ? intval($playlist['spots']) : '';

                $playlistItems[] = $item;
            }

            if (count($playlistItems) > 0) {
                $widget->setOptionValue('subPlaylists', 'attrib', json_encode($playlistItems));
                $widget->removeOption('subPlaylistIds');
                $widget->removeOption('subPlaylistOptions');
                $upgraded = true;
            }
        } else {
            $this->getLog()->debug(
                'upgradeWidget : subplaylist ' . $widget->widgetId .
                ' with already updated widget options, save to update schema version'
            );
            $upgraded = true;
        }

        return $upgraded;
    }

    public function saveTemplate(string $template, string $fileName): bool
    {
        return false;
    }
}
