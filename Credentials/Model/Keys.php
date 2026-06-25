<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model;

use Object\Table;

class Keys extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Keys';
    public $name = 'c0_keys';
    public $pk = ['c0_key_tenant_id', 'c0_key_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_key_';
    public $columns = [
        'c0_key_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id_sequence'],
        'c0_key_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        'c0_key_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_key_encryption_key' => ['name' => 'Encryption Key', 'domain' => 'encrypted_password', 'null' => true],
        'c0_key_encryption_salt' => ['name' => 'Encryption Salt', 'domain' => 'encrypted_password', 'null' => true],
        'c0_key_master_password' => ['name' => 'Master Password', 'domain' => 'password', 'null' => true],
        'c0_key_hint_master_password' => ['name' => 'Master Password Hint', 'domain' => 'encrypted_password', 'null' => true],
        'c0_key_c0_keytype_code' => ['name' => 'Type', 'domain' => 'group_code', 'null' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Key\KeyTypes'],
        'c0_key_um_user_id' => ['name' => 'U/M User #', 'domain' => 'user_id', 'null' => true],
        'c0_key_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_keys_pk' => ['type' => 'pk', 'columns' => ['c0_key_tenant_id', 'c0_key_id']],
        'c0_key_code_un' => ['type' => 'unique', 'columns' => ['c0_key_tenant_id', 'c0_key_code']],
        'c0_key_um_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_key_tenant_id', 'c0_key_um_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ]
    ];
    public $indexes = [
        'c0_keys_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_key_name', 'c0_key_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_key_name' => 'name',
        'c0_key_code' => 'name',
        'c0_key_name*' => 'avatar_circle_small',
        'c0_key_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_key_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
