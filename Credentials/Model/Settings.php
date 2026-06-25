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

class Settings extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Settings';
    public $name = 'c0_settings';
    public $pk = ['c0_setting_tenant_id', 'c0_setting_module_id'];
    public $tenant = true;
    public $module = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_setting_';
    public $columns = [
        'c0_setting_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_setting_module_id' => ['name' => 'Module #', 'domain' => 'module_id'],
        // key
        'c0_setting_default_c0_key_id' => ['name' => 'Default C/0 Key #', 'domain' => 'key_id', 'null' => true],
        'c0_setting_default_c0_group_id' => ['name' => 'Default C/0 Group #', 'domain' => 'group_id', 'null' => true],
        'c0_setting_default_dt_catalog_code' => ['name' => 'Default D/T Catalog Code', 'domain' => 'group_code', 'null' => true],
        // other
        'c0_setting_sequence' => ['name' => 'Sequence', 'type' => 'bigserial', 'null' => true],
        'c0_setting_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_settings_pk' => ['type' => 'pk', 'columns' => ['c0_setting_tenant_id', 'c0_setting_module_id']],
        'c0_setting_module_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_setting_tenant_id', 'c0_setting_module_id'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Modules',
            'foreign_columns' => ['tm_module_tenant_id', 'tm_module_id']
        ],
        'c0_setting_default_dt_catalog_code_fk' => [
            'type' => 'fk',
            'columns' => ['c0_setting_tenant_id', 'c0_setting_default_dt_catalog_code'],
            'foreign_model' => '\Numbers\Users\Documents\Base\Model\Catalogs',
            'foreign_columns' => ['dt_catalog_tenant_id', 'dt_catalog_code']
        ],
        'c0_setting_default_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_setting_tenant_id', 'c0_setting_default_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
        'c0_setting_default_c0_group_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_setting_tenant_id', 'c0_setting_default_c0_group_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Groups',
            'foreign_columns' => ['c0_group_tenant_id', 'c0_group_id']
        ]
    ];
    public $indexes = [];
    public $optimistic_lock = true;
    public $history = false;
    public $audit = [];
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
