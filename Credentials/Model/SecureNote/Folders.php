<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\SecureNote;

use Object\Table;

class Folders extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Secure Note Folders';
    public $name = 'c0_secure_note_folders';
    public $pk = ['c0_secntfldr_tenant_id', 'c0_secntfldr_c0_secnote_id', 'c0_secntfldr_c0_folder_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_secntfldr_';
    public $columns = [
        'c0_secntfldr_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_secntfldr_c0_secnote_id' => ['name' => 'Secure Note #', 'domain' => 'secure_note_id'],
        'c0_secntfldr_c0_folder_id' => ['name' => 'Folder #', 'domain' => 'folder_id'],
        'c0_secntfldr_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'c0_secure_note_folders_pk' => ['type' => 'pk', 'columns' => ['c0_secntfldr_tenant_id', 'c0_secntfldr_c0_secnote_id', 'c0_secntfldr_c0_folder_id']],
        'c0_secntfldr_c0_secnote_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_secntfldr_tenant_id', 'c0_secntfldr_c0_secnote_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\SecureNotes',
            'foreign_columns' => ['c0_secnote_tenant_id', 'c0_secnote_id']
        ],
        'c0_secntfldr_c0_folder_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_secntfldr_tenant_id', 'c0_secntfldr_c0_folder_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Folders',
            'foreign_columns' => ['c0_folder_tenant_id', 'c0_folder_id']
        ]
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
