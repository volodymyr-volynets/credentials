<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Generate;

use Object\Table;

class PreviousValues extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Generate Previous Values';
    public $name = 'c0_generate_previous_values';
    public $pk = ['c0_genpreval_tenant_id', 'c0_genpreval_id'];
    public $tenant = true;
    public $orderby = [
        'c0_genpreval_inserted_timestamp' => SORT_DESC,
    ];
    public $limit;
    public $column_prefix = 'c0_genpreval_';
    public $columns = [
        'c0_genpreval_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_genpreval_id' => ['name' => 'Secure Note #', 'domain' => 'secure_note_id_sequence'],
        'c0_genpreval_c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id'],
        'c0_genpreval_um_user_id' => ['name' => 'U/M User #', 'domain' => 'user_id'],
        'c0_genpreval_c0_generatetype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'c0_genpreval_value' => ['name' => 'Secure Note', 'domain' => 'encrypted_with_key'],
        'c0_genpreval_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_generate_previous_values_pk' => ['type' => 'pk', 'columns' => ['c0_genpreval_tenant_id', 'c0_genpreval_id']],
        'c0_genpreval_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_genpreval_tenant_id', 'c0_genpreval_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
        'c0_genpreval_um_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_genpreval_tenant_id', 'c0_genpreval_um_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ]
    ];
    public $indexes = [];
    public $encryption_details = [
        'profile_id' => 'c0_genpreval_c0_key_id',
        'model' => '\Numbers\Credentials\Credentials\Helper\CryptHelper',
    ];

    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
