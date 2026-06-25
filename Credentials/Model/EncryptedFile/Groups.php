<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\EncryptedFile;

use Object\Table;

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Encrypted File Groups';
    public $name = 'c0_encrypted_file_groups';
    public $pk = ['c0_encfilgrp_tenant_id', 'c0_encfilgrp_c0_encfile_id', 'c0_encfilgrp_c0_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_encfilgrp_';
    public $columns = [
        'c0_encfilgrp_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_encfilgrp_c0_encfile_id' => ['name' => 'File #', 'domain' => 'file_id'],
        'c0_encfilgrp_c0_group_id' => ['name' => 'Group #', 'domain' => 'group_id'],
        'c0_encfilgrp_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'c0_encrypted_file_groups_pk' => ['type' => 'pk', 'columns' => ['c0_encfilgrp_tenant_id', 'c0_encfilgrp_c0_encfile_id', 'c0_encfilgrp_c0_group_id']],
        'c0_encfilgrp_c0_encfile_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_encfilgrp_tenant_id', 'c0_encfilgrp_c0_encfile_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\EncryptedFiles',
            'foreign_columns' => ['c0_encfile_tenant_id', 'c0_encfile_id']
        ],
        'c0_encfilgrp_c0_group_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_encfilgrp_tenant_id', 'c0_encfilgrp_c0_group_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Groups',
            'foreign_columns' => ['c0_group_tenant_id', 'c0_group_id']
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
