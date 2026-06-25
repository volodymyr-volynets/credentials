<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Generate;

use Object\Data;

class GenerateTypes extends Data
{
    public $module_code = 'C0';
    public $title = 'C/0 Generate Types';
    public $column_key = 'c0_generatetype_code';
    public $column_prefix = 'c0_generatetype_';
    public $orderby = [
        'c0_generatetype_order' => SORT_ASC,
    ];
    public $columns = [
        'c0_generatetype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'c0_generatetype_name' => ['name' => 'Name', 'type' => 'text'],
        'c0_generatetype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'PASSWORD' => ['c0_generatetype_name' => 'Password', 'c0_generatetype_order' => 1000],
        'PASSPHRASE' => ['c0_generatetype_name' => 'Passphrase', 'c0_generatetype_order' => 2000],
        'USERNAME' => ['c0_generatetype_name' => 'Username', 'c0_generatetype_order' => 3000],
        'UUID' => ['c0_generatetype_name' => 'UUID', 'c0_generatetype_order' => 4000],
        'FIRST_AND_LAST_NAMES' => ['c0_generatetype_name' => 'First and Last Names', 'c0_generatetype_order' => 5000],
    ];
}
