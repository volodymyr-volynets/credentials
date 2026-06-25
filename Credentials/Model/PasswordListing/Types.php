<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\PasswordListing;

use Object\Table;

class Types extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Password Listing Types';
    public $name = 'c0_password_listing_types';
    public $pk = ['c0_passlisttype_id'];
    public $orderby = [
        'c0_passlisttype_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'c0_passlisttype_';
    public $columns = [
        'c0_passlisttype_id' => ['name' => 'Type #', 'domain' => 'type_id'],
        'c0_passlisttype_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_passlisttype_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'c0_passlisttype_order' => ['name' => 'Order', 'domain' => 'order'],
        'c0_passlisttype_parent_c0_passlisttype_id' => ['name' => 'Parent Type #', 'domain' => 'type_id', 'null' => true],
        'c0_passlisttype_root' => ['name' => 'Root', 'type' => 'boolean'],
        'c0_passlisttype_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_password_listing_types_pk' => ['type' => 'pk', 'columns' => ['c0_passlisttype_id']]
    ];
    public $history = false;
    public $audit = false;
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
