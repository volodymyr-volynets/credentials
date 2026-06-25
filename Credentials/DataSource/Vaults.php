<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\DataSource;

use Object\DataSource;

class Vaults extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['c0_vault_id'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row;
    public $single_value;
    public $options_map = [
        'c0_vault_name' => 'name',
        'c0_vault_code' => 'name',
        'c0_vault_name*' => 'avatar_circle_small',
        'c0_vault_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_vault_inactive' => 0
    ];
    public $column_prefix = 'c0_vault_';

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = true;

    public $primary_model = '\Numbers\Credentials\Credentials\Model\Vaults';
    public $parameters = [
        'permit_global' => ['name' => 'Permit Global', 'type' => 'boolean'],
        'my_own_user' => ['name' => 'My Own User', 'type' => 'boolean']
    ];

    public function query($parameters, $options = [])
    {
        // columns
        $this->query->columns([
            'c0_vault_id' => 'a.c0_vault_id',
            'c0_vault_code' => 'a.c0_vault_code',
            'c0_vault_name' => 'a.c0_vault_name',
            'c0_vault_inactive' => 'a.c0_vault_inactive',
        ]);
        // todo handle permissions
        // where
        if (!empty($parameters['my_own_user']) || !empty($parameters['permit_global'])) {
            $this->query->where('AND', function (& $query) use ($parameters) {
                if (!empty($parameters['my_own_user'])) {
                    $query->where('OR', ['a.c0_vault_um_user_id', '=', \User::id()]);
                }
                if (!empty($parameters['permit_global'])) {
                    $query->where('OR', ['a.c0_vault_global', '=', 1]);
                }
            });
        }
    }
}
