<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Bookmark;

use Object\Table;

class Details extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Bookmark Details';
    public $name = 'c0_bookmark_details';
    public $pk = ['c0_bkmarkdetail_tenant_id', 'c0_bkmarkdetail_c0_bookmark_id', 'c0_bkmarkdetail_id'];
    public $tenant = true;
    public $orderby = [
        'c0_bkmarkdetail_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'c0_bkmarkdetail_';
    public $columns = [
        'c0_bkmarkdetail_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_bkmarkdetail_c0_bookmark_id' => ['name' => 'Bookmark #', 'domain' => 'bookmark_id'],
        'c0_bkmarkdetail_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'c0_bkmarkdetail_c0_templfield_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'c0_bkmarkdetail_c0_templfldtype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\FieldTypes'],
        'c0_bkmarkdetail_order' => ['name' => 'Order', 'domain' => 'order'],
        'c0_bkmarkdetail_searchable' => ['name' => 'Searchable', 'type' => 'boolean'],
        'c0_bkmarkdetail_required' => ['name' => 'Required', 'type' => 'boolean'],
        'c0_bkmarkdetail_c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id', 'null' => true],
        'c0_bkmarkdetail_encrypted_value' => ['name' => 'Encrypted Value', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_bkmarkdetail_description' => ['name' => 'Description', 'domain' => 'description', 'null' => true],
        'c0_bkmarkdetail_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'c0_bookmark_details_pk' => ['type' => 'pk', 'columns' => ['c0_bkmarkdetail_tenant_id', 'c0_bkmarkdetail_c0_bookmark_id', 'c0_bkmarkdetail_id']],
        'c0_bkmarkdetail_c0_bookmark_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_bkmarkdetail_tenant_id', 'c0_bkmarkdetail_c0_bookmark_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Bookmarks',
            'foreign_columns' => ['c0_bookmark_tenant_id', 'c0_bookmark_id']
        ],
        'c0_bkmarkdetail_c0_templfield_code_fk' => [
            'type' => 'fk',
            'columns' => ['c0_bkmarkdetail_tenant_id', 'c0_bkmarkdetail_c0_templfield_code'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Template\Fields',
            'foreign_columns' => ['c0_templfield_tenant_id', 'c0_templfield_code']
        ],
        'c0_bkmarkdetail_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_bkmarkdetail_tenant_id', 'c0_bkmarkdetail_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
    ];
    public $encryption_details = [
        'profile_id' => 'c0_bkmarkdetail_c0_key_id',
        'model' => '\Numbers\Credentials\Credentials\Helper\CryptHelper',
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
