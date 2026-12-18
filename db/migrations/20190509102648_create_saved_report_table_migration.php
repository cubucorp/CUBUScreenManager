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
 * Class CreateSavedReportTableMigration
 */
class CreateSavedReportTableMigration extends AbstractMigration
{
    /** @inheritdoc */
    public function change()
    {
        $table = $this->table('saved_report', ['id' => 'savedReportId']);
        $table->addColumn('saveAs', 'string')
            ->addColumn('reportName', 'string')
            ->addColumn('mediaId', 'integer')
            ->addColumn('reportScheduleId', 'integer')
            ->addColumn('generatedOn', 'integer')
            ->addColumn('userId', 'integer')
            ->addForeignKey('userId', 'user', 'userId')
            ->addForeignKey('mediaId', 'media', 'mediaId')
            ->addForeignKey('reportScheduleId', 'reportschedule', 'reportScheduleId')
            ->save();
    }
}
