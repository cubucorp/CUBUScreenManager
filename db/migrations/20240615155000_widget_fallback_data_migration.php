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

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

/**
 * Migration to add a new table for modelling widget fallback data
 * @phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */
class WidgetFallbackDataMigration extends AbstractMigration
{
    public function change(): void
    {
        $this->table('widgetdata')
            ->addColumn('widgetId', 'integer', ['null' => false])
            ->addColumn('data', 'text', [
                'limit' => MysqlAdapter::TEXT_MEDIUM,
                'null' => true,
                'default' => null,
            ])
            ->addColumn('displayOrder', 'integer', [
                'limit' => MysqlAdapter::INT_MEDIUM,
            ])
            ->addColumn('createdDt', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('modifiedDt', 'datetime', ['null' => true, 'default' => null])
            ->addForeignKey('widgetId', 'widget', 'widgetId')
            ->create();
    }
}
