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

namespace CUBU\Widget;

use Carbon\Carbon;
use Mpdf\Mpdf;
use CUBU\Widget\Provider\DataProviderInterface;
use CUBU\Widget\Provider\DurationProviderInterface;
use CUBU\Widget\Provider\WidgetProviderInterface;
use CUBU\Widget\Provider\WidgetProviderTrait;

/**
 * PDF provider to calculate the duration if durationIsPerItem is selected.
 */
class PdfProvider implements WidgetProviderInterface
{
    use WidgetProviderTrait;

    public function fetchData(DataProviderInterface $dataProvider): WidgetProviderInterface
    {
        return $this;
    }

    public function fetchDuration(DurationProviderInterface $durationProvider): WidgetProviderInterface
    {
        $widget = $durationProvider->getWidget();
        if ($widget->getOptionValue('durationIsPerItem', 0) == 1) {
            // Do we already have an option stored for the number of pages?
            $pageCount = 1;
            $cachedPageCount = $widget->getOptionValue('pageCount', null);
            if ($cachedPageCount === null) {
                try {
                    $sourceFile = $widget->getPrimaryMediaPath();

                    $this->getLog()->debug('fetchDuration: loading PDF file to get the number of pages, file: '
                        . $sourceFile);

                    $mPdf = new Mpdf([
                        'tempDir' => $widget->getLibraryTempPath(),
                    ]);
                    $pageCount = $mPdf->setSourceFile($sourceFile);

                    $widget->setOptionValue('pageCount', 'attrib', $pageCount);
                } catch (\Exception $e) {
                    $this->getLog()->error('fetchDuration: unable to get PDF page count, e: ' . $e->getMessage());
                }
            } else {
                $pageCount = $cachedPageCount;
            }

            $durationProvider->setDuration($durationProvider->getWidget()->calculatedDuration * $pageCount);
        }
        return $this;
    }

    public function getDataCacheKey(DataProviderInterface $dataProvider): ?string
    {
        return null;
    }

    public function getDataModifiedDt(DataProviderInterface $dataProvider): ?Carbon
    {
        return null;
    }
}
