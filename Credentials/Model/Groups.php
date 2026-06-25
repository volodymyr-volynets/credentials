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

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Groups';
    public $name = 'c0_groups';
    public $pk = ['c0_group_tenant_id', 'c0_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_group_';
    public $columns = [
        'c0_group_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_group_id' => ['name' => 'Group #', 'domain' => 'group_id_sequence'],
        'c0_group_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        'c0_group_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_group_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_groups_pk' => ['type' => 'pk', 'columns' => ['c0_group_tenant_id', 'c0_group_id']],
        'c0_group_code_un' => ['type' => 'unique', 'columns' => ['c0_group_tenant_id', 'c0_group_code']],
    ];
    public $indexes = [
        'c0_groups_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_group_name', 'c0_group_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_group_name' => 'name',
        'c0_group_name*' => 'avatar_circle_small',
        'c0_group_code' => 'name',
        'c0_group_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_group_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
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
