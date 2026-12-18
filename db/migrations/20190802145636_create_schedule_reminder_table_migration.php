<?php
/**
 * Copyright (C) 2019 CUBU Signage Ltd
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
 * Class CreateScheduleReminderTableMigration
 */
class CreateScheduleReminderTableMigration extends AbstractMigration
{
    /** @inheritdoc */
    public function change()
    {

        // Create table
        $table = $this->table('schedulereminder', ['id' => 'scheduleReminderId']);
        $table

            ->addColumn('eventId', 'integer')
            ->addColumn('value', 'integer')
            ->addColumn('type', 'integer')
            ->addColumn('option', 'integer')
            ->addColumn('reminderDt', 'integer')
            ->addColumn('lastReminderDt', 'integer')
            ->addColumn('isEmail', 'integer', ['limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_TINY])
            ->addForeignKey('eventId', 'schedule', 'eventId')
            ->save();


    }
}
