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

class FieldTypes extends Data
{
    public $module_code = 'C0';
    public $title = 'C/0 Template Field Types';
    public $column_key = 'c0_templfldtype_code';
    public $column_prefix = 'c0_templfldtype_';
    public $orderby = [
        'c0_templfldtype_order' => SORT_ASC,
    ];
    public $columns = [
        'c0_templfldtype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'c0_templfldtype_name' => ['name' => 'Name', 'type' => 'text'],
        'c0_templfldtype_order' => ['name' => 'Order', 'domain' => 'order'],
        'c0_templfldtype_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'c0_templfldtype_validation_method' => ['name' => 'Validation Method', 'type' => 'text'],
    ];
    public $data = [
        'TEXT' => ['c0_templfldtype_name' => 'Text', 'c0_templfldtype_icon' => 'fa-solid fa-grip-lines', 'c0_templfldtype_order' => 1000],
        'USERNAME' => ['c0_templfldtype_name' => 'Username', 'c0_templfldtype_icon' => 'fa-solid fa-user', 'c0_templfldtype_order' => 2000],
        'PASSWORD' => ['c0_templfldtype_name' => 'Password', 'c0_templfldtype_icon' => 'fa-solid fa-key', 'c0_templfldtype_order' => 3000],
        'URL' => ['c0_templfldtype_name' => 'URL', 'c0_templfldtype_icon' => 'fa-solid fa-atlas', 'c0_templfldtype_order' => 4000, 'c0_templfldtype_validation_method' => '\Object\Validator\Host::validate'],
        'KEY' => ['c0_templfldtype_name' => 'Private/Public Key', 'c0_templfldtype_icon' => 'fa-solid fa-wrench', 'c0_templfldtype_order' => 5000],
        'ENV' => ['c0_templfldtype_name' => 'Environment Variable', 'c0_templfldtype_icon' => 'fa-regular fa-file-alt', 'c0_templfldtype_order' => 6000, 'c0_templfldtype_validation_method' => '\Object\Validator\EnvironmentVariableName::validate'],
    ];
}
