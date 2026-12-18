<?php
/*
 * Copyright (C) 2022 CUBU Signage Ltd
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
 * Add display venue metadata
 * @phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */

class CreateDisplayLocationTypeTableMigration extends AbstractMigration
{
    /** @inheritDoc */
    public function change()
    {
        $this->table('display')
            ->addColumn('venueId', 'integer', ['after' => 'screenSize', 'default' => null, 'null' => true])
            ->addColumn('isMobile', 'integer', ['after' => 'screenSize', 'limit' => \Phinx\Db\Adapter\MysqlAdapter::INT_TINY, 'default' => 0])
            ->addColumn('address', 'text', ['after' => 'screenSize', 'default' => null, 'null' => true])
            ->addColumn('languages', 'text', ['after' => 'screenSize', 'default' => null, 'null' => true])
            ->save();
    }
}
