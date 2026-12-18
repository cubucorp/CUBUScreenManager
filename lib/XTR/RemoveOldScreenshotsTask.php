<?php
/**
 * Copyright (C) 2020 CUBU Signage Ltd
 *
 * CUBU - Digital Signage - http://www.CUBU.org.uk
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

namespace CUBU\XTR;


use Carbon\Carbon;
use CUBU\Factory\MediaFactory;
use CUBU\Helper\DateFormatHelper;

class RemoveOldScreenshotsTask implements TaskInterface
{
    use TaskTrait;

    /** @var MediaFactory */
    private $mediaFactory;

    /** @inheritdoc */
    public function setFactories($container)
    {
        $this->mediaFactory = $container->get('mediaFactory');

        return $this;
    }

    /** @inheritdoc */
    public function run()
    {
        $this->runMessage = '# ' . __('Remove Old Screenshots') . PHP_EOL . PHP_EOL;

        $screenshotLocation = $this->config->getSetting('LIBRARY_LOCATION') . 'screenshots/';
        $screenshotTTL = $this->config->getSetting('DISPLAY_SCREENSHOT_TTL');
        $count = 0;

        if ($screenshotTTL > 0) {
            foreach (array_diff(scandir($screenshotLocation), ['..', '.']) as $file) {
                $fileLocation = $screenshotLocation . $file;

                $lastModified = DateFormatHelper::createFromTimestamp(filemtime($fileLocation));
                $now = Carbon::now();
                $diff = $now->diffInDays($lastModified, true);

                if ($diff > $screenshotTTL) {
                    unlink($fileLocation);
                    $count++;

                    $this->log->debug('Removed old Display screenshot:' . $file);
                }
            }
            $this->appendRunMessage(sprintf(__('Removed %d old Display screenshots'), $count));
        } else {
            $this->appendRunMessage(__('Display Screenshot Time to keep set to 0, nothing to remove.'));
        }
    }
}
