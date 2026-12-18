<?php
/*
 * Copyright (C) 2023 CUBU Signage Ltd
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

use Phinx\Migration\AbstractMigration;

/**
 * Update column type in display and campaign
 * @phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */
class UpdateCampaignDisplayColumnDataTypeMigration extends AbstractMigration
{
    /** @inheritDoc */
    public function change()
    {
        $display = $this->table('display');
        $display
            ->changeColumn('impressionsPerPlay', 'decimal', ['precision' => 10, 'scale' => 4, 'default' => null, 'null' => true])
            ->changeColumn('costPerPlay', 'decimal', ['precision' => 10, 'scale' => 4, 'default' => null, 'null' => true])
            ->save();

        $campaign = $this->table('campaign');
        $campaign
            ->changeColumn('spend', 'decimal', [
                'precision' => 30,
                'scale' => 4,
                'default' => 0,
            ])
            ->changeColumn('impressions', 'decimal', [
                'precision' => 30,
                'scale' => 4,
                'default' => 0,
            ])
            ->save();
    }
}
