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

class EnvironmentVariables extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Environment Variables';
    public $name = 'c0_environment_variables';
    public $pk = ['c0_envvariable_tenant_id', 'c0_envvariable_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_envvariable_';
    public $columns = [
        'c0_envvariable_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_envvariable_id' => ['name' => 'Environment Variable #', 'domain' => 'environment_variable_id_sequence'],
        'c0_envvariable_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        'c0_envvariable_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_envvariable_c0_vault_id' => ['name' => 'Vault #', 'domain' => 'vault_id', 'null' => true],
        'c0_envvariable_c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id'],
        'c0_envvariable_c0_template_id' => ['name' => 'Template #', 'domain' => 'template_id'],
        'c0_envvariable_keywords' => ['name' => 'Keywords', 'domain' => 'keywords_text', 'null' => true],
        'c0_envvariable_color_code' => ['name' => 'Color Code', 'domain' => 'html_color_code', 'null' => true],
        'c0_envvariable_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_environment_variables_pk' => ['type' => 'pk', 'columns' => ['c0_envvariable_tenant_id', 'c0_envvariable_id']],
        'c0_envvariable_code_un' => ['type' => 'unique', 'columns' => ['c0_envvariable_tenant_id', 'c0_envvariable_code']],
        'c0_envvariable_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_envvariable_tenant_id', 'c0_envvariable_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
        'c0_envvariable_c0_vault_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_envvariable_tenant_id', 'c0_envvariable_c0_vault_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'foreign_columns' => ['c0_vault_tenant_id', 'c0_vault_id']
        ],
        'c0_envvariable_c0_template_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_envvariable_tenant_id', 'c0_envvariable_c0_template_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Templates',
            'foreign_columns' => ['c0_template_tenant_id', 'c0_template_id']
        ]
    ];
    public $indexes = [
        'c0_environment_variables_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_envvariable_name', 'c0_envvariable_code', 'c0_envvariable_keywords']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_envvariable_name' => 'name',
        'c0_envvariable_name*' => 'avatar_circle_small',
        'c0_envvariable_code' => 'name',
        'c0_envvariable_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_envvariable_inactive' => 0,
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

    public $attributes = [
        'map' => [
            'c0_envvariable_tenant_id' => 'wg_attribute_tenant_id',
            'c0_envvariable_id' => 'wg_attribute_c0_envvariable_id',
        ]
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];

    public $scoped_records = [
        'column_key' => 'c0_envvariable_id',
        'column_pk_type' => 'int',
        'column_name' => 'C/0 Environment Variable #',
        'access_settings' => [
            'default' => 'Owner-*-Write,Owner-Not_Self-None,Access-*-Admin'
        ]
    ];
}
