<?php
/*
 * Copyright (C) 2025 CUBU Signage Ltd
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

use Phinx\Migration\AbstractMigration;

/**
 * Migrations for schedule criteria
 * @phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */
class AnonymousUsageEnhancedMigration extends AbstractMigration
{
    public function change(): void
    {
        try {
            $myHour = random_int(0, 23);
        } catch (Exception) {
            $myHour = 0;
        }

        $task = $this->table('task');
        $task->insert([
            'name' => 'Anonymous Usage Reporting',
            'class' => '\CUBU\XTR\AnonymousUsageTask',
            'options' => '[]',
            'schedule' => $myHour . ' * * * *',
            'isActive' => '1',
            'configFile' => '/tasks/anonymous-usage.task'
        ])
            ->save();

        // Delete some settings we don't use anymore.
        $this->execute('DELETE FROM `setting` WHERE `setting` = \'PHONE_HOME_URL\'');
    }
}
