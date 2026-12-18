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

use Phinx\Migration\AbstractMigration;

/**
 * Add meta data fields to schedule table
 * @phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */
class ScheduleMetaDataMigration extends AbstractMigration
{
    public function change(): void
    {
        $this->table('schedule')
            ->addColumn('modifiedBy', 'integer', [
                'limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_REGULAR,
                'null' => true,
                'default' => null
            ])
            ->addColumn('createdOn', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('updatedOn', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('name', 'string', ['limit' => 50, 'null' => true])
            ->save();
    }
}
