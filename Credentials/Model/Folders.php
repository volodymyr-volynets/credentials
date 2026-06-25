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
use Helper\Tree;

class Folders extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Folders';
    public $name = 'c0_folders';
    public $pk = ['c0_folder_tenant_id', 'c0_folder_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_folder_';
    public $columns = [
        'c0_folder_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_folder_id' => ['name' => 'Folder #', 'domain' => 'folder_id_sequence'],
        'c0_folder_parent_c0_folder_id' => ['name' => 'Parent Folder #', 'domain' => 'folder_id', 'null' => true],
        'c0_folder_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_folder_path' => ['name' => 'Path', 'domain' => 'folder_path', 'null' => true],
        'c0_folder_description' => ['name' => 'Description', 'domain' => 'description', 'null' => true],
        'c0_folder_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'c0_folder_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_folders_pk' => ['type' => 'pk', 'columns' => ['c0_folder_tenant_id', 'c0_folder_id']],
        'c0_folder_name_un' => ['type' => 'unique', 'columns' => ['c0_folder_tenant_id', 'c0_folder_parent_c0_folder_id', 'c0_folder_name']],
        'c0_folder_parent_c0_folder_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_folder_tenant_id', 'c0_folder_parent_c0_folder_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Folders',
            'foreign_columns' => ['c0_folder_tenant_id', 'c0_folder_id']
        ]
    ];
    public $indexes = [
        'c0_folders_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_folder_name', 'c0_folder_description', 'c0_folder_path']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_folder_name' => 'name',
        'c0_folder_parent_c0_folder_id' => 'parent',
        'c0_folder_icon' => 'icon_class',
        'c0_folder_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_folder_inactive' => 0,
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

    public $scoped_records = [
        'column_key' => 'c0_folder_id',
        'column_pk_type' => 'int',
        'column_name' => 'C/0 Folder #',
        'access_settings' => [
            'default' => 'Owner-*-Write,Owner-Not_Self-None,Access-*-Admin'
        ]
    ];

    /**
     * @see $this->options()
     */
    public function optionsGrouped($options = [])
    {
        $result = $this->options($options);
        if (!empty($result)) {
            $converted = Tree::convertByParent($result, 'parent');
            $result = [];
            Tree::convertTreeToOptionsMulti($converted, 0, ['name_field' => 'name'], $result);
        }
        return $result;
    }

    public function calculateFullPath(int|null $parent_id): string|null
    {
        if ($parent_id == null) {
            return null;
        }
        $result = $this->options([]);
        $temp = [];
        while (isset($result[$parent_id])) {
            $temp[] = $result[$parent_id]['name'];
            $parent_id = $result[$parent_id]['parent'];
        }
        return '/' . implode('/', $temp);
    }
}
