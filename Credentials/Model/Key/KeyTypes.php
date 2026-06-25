<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Key;

use Object\Data;

class KeyTypes extends Data
{
    public $module_code = 'C0';
    public $title = 'C/0 Key Types';
    public $column_key = 'c0_keytype_code';
    public $column_prefix = 'c0_keytype_';
    public $orderby = [
        'c0_keytype_order' => SORT_ASC,
    ];
    public $columns = [
        'c0_keytype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'c0_keytype_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_keytype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'GLOBAL_PERSONAL' => ['c0_keytype_name' => 'Personal Key', 'c0_keytype_order' => 1000],
        'GLOBAL_SHARED' => ['c0_keytype_name' => 'Shared Key (Global)', 'c0_keytype_order' => 2000],
        'ZERO_KNOWLEDGE' => ['c0_keytype_name' => 'Zero-Knowledge (Not Shared)', 'c0_keytype_order' => 3000],
    ];
}
