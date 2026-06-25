<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Template;

use Object\Table;

class Fields extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Template Feilds';
    public $name = 'c0_template_fields';
    public $pk = ['c0_templfield_tenant_id', 'c0_templfield_code'];
    public $tenant = true;
    public $orderby = [
        'c0_templfield_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'c0_templfield_';
    public $columns = [
        'c0_templfield_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_templfield_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'c0_templfield_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_templfield_description' => ['name' => 'Description', 'domain' => 'description', 'null' => true],
        'c0_templfield_c0_templfldtype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\FieldTypes'],
        'c0_templfield_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'c0_templfield_searchable' => ['name' => 'Searchable', 'type' => 'boolean'],
        'c0_templfield_order' => ['name' => 'Order', 'domain' => 'order'],
        'c0_templfield_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_template_fields_pk' => ['type' => 'pk', 'columns' => ['c0_templfield_tenant_id', 'c0_templfield_code']],
    ];
    public $indexes = [
        'c0_template_fields_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_templfield_name', 'c0_templfield_code', 'c0_templfield_description']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_templfield_name' => 'name',
        'c0_templfield_code' => 'name',
        'c0_templfield_icon' => 'icon_class',
        'c0_templfield_order' => 'order',
        'c0_templfield_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_templfield_inactive' => 0,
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
