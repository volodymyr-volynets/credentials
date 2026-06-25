<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Data\Preset;

use Object\Import;

class ImportTemplateFields extends Import
{
    public $data = [
        'template_fields' => [
            'options' => [
                'pk' => ['c0_templfield_tenant_id', 'c0_templfield_code'],
                'model' => '\Numbers\Credentials\Credentials\Model\Template\Fields',
                'method' => 'save'
            ],
            'data' => [
                // misc
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'NAME',
                    'c0_templfield_name' => 'Name',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'TEXT',
                    'c0_templfield_icon' => 'fa-solid fa-grip-lines',
                    'c0_templfield_searchable' => 1,
                    'c0_templfield_order' => 10_000,
                    'c0_templfield_inactive' => 0,
                ],
                // password fields
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'URL',
                    'c0_templfield_name' => 'URL',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'URL',
                    'c0_templfield_icon' => 'fa-solid fa-atlas',
                    'c0_templfield_searchable' => 1,
                    'c0_templfield_order' => 20_000,
                    'c0_templfield_inactive' => 0,
                ],
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'USERNAME',
                    'c0_templfield_name' => 'Username',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'USERNAME',
                    'c0_templfield_icon' => 'fa-solid fa-user',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 20_100,
                    'c0_templfield_inactive' => 0,
                ],
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'PASSWORD',
                    'c0_templfield_name' => 'Password',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'PASSWORD',
                    'c0_templfield_icon' => 'fa-solid fa-key',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 20_200,
                    'c0_templfield_inactive' => 0,
                ],
                // private / public key
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'KEY_PRIVATE',
                    'c0_templfield_name' => 'Private Key',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'KEY',
                    'c0_templfield_icon' => 'fa-solid fa-wrench',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 30_100,
                    'c0_templfield_inactive' => 0,
                ],
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'KEY_PUBLIC',
                    'c0_templfield_name' => 'Public Key',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'KEY',
                    'c0_templfield_icon' => 'fa-solid fa-wrench',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 30_200,
                    'c0_templfield_inactive' => 0,
                ],
                // environment
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'ENV_NAME',
                    'c0_templfield_name' => 'Env. Variable Name',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'ENV',
                    'c0_templfield_icon' => 'fa-regular fa-file-alt',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 40_100,
                    'c0_templfield_inactive' => 0,
                ],
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'ENV_VALUE',
                    'c0_templfield_name' => 'Env. Variable Value',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'TEXT',
                    'c0_templfield_icon' => 'fa-regular fa-file-alt',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 40_200,
                    'c0_templfield_inactive' => 0,
                ],
                [
                    'c0_templfield_tenant_id' => null,
                    'c0_templfield_code' => 'ENV_GROUP',
                    'c0_templfield_name' => 'Env. Variable Group',
                    'c0_templfield_description' => null,
                    'c0_templfield_c0_templfldtype_code' => 'ENV',
                    'c0_templfield_icon' => 'fa-regular fa-file-alt',
                    'c0_templfield_searchable' => 0,
                    'c0_templfield_order' => 40_300,
                    'c0_templfield_inactive' => 0,
                ],
            ],
        ],
    ];
}
