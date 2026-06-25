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

use Object\Data;

class TemplateTypes extends Data
{
    public $module_code = 'C0';
    public $title = 'C/0 Template Types';
    public $column_key = 'c0_templtype_code';
    public $column_prefix = 'c0_templtype_';
    public $orderby = [
        'c0_templtype_order' => SORT_ASC,
    ];
    public $columns = [
        'c0_templtype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'c0_templtype_name' => ['name' => 'Name', 'type' => 'text'],
        'c0_templtype_order' => ['name' => 'Order', 'domain' => 'order'],
        'c0_templtype_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
    ];
    public $data = [
        'KEYPAIR' => ['c0_templtype_name' => 'Key Pairs', 'c0_templtype_icon' => 'fa-solid fa-wrench', 'c0_templtype_order' => 1000],
        'PASSWORD' => ['c0_templtype_name' => 'Passwords', 'c0_templtype_icon' => 'fa-solid fa-key', 'c0_templtype_order' => 2000],
        'ENVIRONMENT' => ['c0_templtype_name' => 'Environment Variables', 'c0_templtype_icon' => 'fa-regular fa-file-alt', 'c0_templtype_order' => 3000],
        'BOOKMARK' => ['c0_templtype_name' => 'Bookmarks', 'c0_templtype_icon' => 'fa-regular fa-bookmark', 'c0_templtype_order' => 4000],
    ];
}
