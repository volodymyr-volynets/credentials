<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Vault;

use Object\Data;

class VaultTypes extends Data
{
    public $module_code = 'C0';
    public $title = 'C/0 Vault Types';
    public $column_key = 'c0_vaulttype_code';
    public $column_prefix = 'c0_vaulttype_';
    public $orderby = [
        'c0_vaulttype_order' => SORT_ASC,
    ];
    public $columns = [
        'c0_vaulttype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'c0_vaulttype_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_vaulttype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'GLOBAL_PERSONAL' => ['c0_vaulttype_name' => 'Personal Vault', 'c0_vaulttype_order' => 1000],
        'GLOBAL_SHARED' => ['c0_vaulttype_name' => 'Shared Vault (Global)', 'c0_vaulttype_order' => 2000],
        'ZERO_KNOWLEDGE' => ['c0_vaulttype_name' => 'Zero-Knowledge (Not Shared)', 'c0_vaulttype_order' => 3000],
    ];
}
