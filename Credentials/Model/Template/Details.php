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

class Details extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Template Details';
    public $name = 'c0_template_details';
    public $pk = ['c0_templdet_tenant_id', 'c0_templdet_c0_template_id', 'c0_templdet_id'];
    public $tenant = true;
    public $orderby = [
        'c0_templdet_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'c0_templdet_';
    public $columns = [
        'c0_templdet_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_templdet_c0_template_id' => ['name' => 'Template #', 'domain' => 'template_id'],
        'c0_templdet_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'c0_templdet_c0_templfield_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'c0_templdet_c0_templfldtype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\FieldTypes'],
        'c0_templdet_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'c0_templdet_searchable' => ['name' => 'Searchable', 'type' => 'boolean'],
        'c0_templdet_description' => ['name' => 'Description', 'domain' => 'description', 'null' => true],
        'c0_templdet_order' => ['name' => 'Order', 'domain' => 'order'],
        'c0_templdet_required' => ['name' => 'Required', 'type' => 'boolean'],
        // other
        'c0_templdet_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'c0_template_details_pk' => ['type' => 'pk', 'columns' => ['c0_templdet_tenant_id', 'c0_templdet_c0_template_id', 'c0_templdet_id']],
        'c0_templdet_c0_template_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_templdet_tenant_id', 'c0_templdet_c0_template_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Templates',
            'foreign_columns' => ['c0_template_tenant_id', 'c0_template_id']
        ],
        'c0_templdet_c0_templfield_code_fk' => [
            'type' => 'fk',
            'columns' => ['c0_templdet_tenant_id', 'c0_templdet_c0_templfield_code'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Template\Fields',
            'foreign_columns' => ['c0_templfield_tenant_id', 'c0_templfield_code']
        ],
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
