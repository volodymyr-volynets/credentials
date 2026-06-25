<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Transaction;

use Object\Data;

class EntryTypes extends Data
{
    public $module_code = 'C0';
    public $title = 'C/0 Entry Types';
    public $column_key = 'c0_enttype_code';
    public $column_prefix = 'c0_enttype_';
    public $orderby = ['c0_enttype_order' => SORT_ASC];
    public $columns = [
        'c0_enttype_code' => ['name' => 'Entry Type', 'domain' => 'type_code'],
        'c0_enttype_name' => ['name' => 'Name', 'type' => 'text'],
        'c0_enttype_order' => ['name' => 'Order', 'domain' => 'order']
    ];
    public $data = [
        'KEY' => ['c0_enttype_name' => 'Key', 'c0_enttype_order' => 1000],
        'VLT' => ['c0_enttype_name' => 'Vault', 'c0_enttype_order' => 1100],
        'GRP' => ['c0_enttype_name' => 'Group', 'c0_enttype_order' => 2000],
        'TEM' => ['c0_enttype_name' => 'Template', 'c0_enttype_order' => 3000],
        'KPR' => ['c0_enttype_name' => 'Key Pair', 'c0_enttype_order' => 4000],
        'EVR' => ['c0_enttype_name' => 'Environment Variable', 'c0_enttype_order' => 5000],
        'PAS' => ['c0_enttype_name' => 'Password', 'c0_enttype_order' => 6000],
        'BMK' => ['c0_enttype_name' => 'Bookmark', 'c0_enttype_order' => 7000],
        'SNT' => ['c0_enttype_name' => 'Secure Note', 'c0_enttype_order' => 8000],
        'ICT' => ['c0_enttype_name' => 'Identity Contact', 'c0_enttype_order' => 9000],
        'MFA' => ['c0_enttype_name' => 'MFA', 'c0_enttype_order' => 10000],
        'CRC' => ['c0_enttype_name' => 'Credit Card', 'c0_enttype_order' => 11000],
        'EFL' => ['c0_enttype_name' => 'Encrypted File', 'c0_enttype_order' => 12000],
    ];
}
