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

class ImportTemplates extends Import
{
    public $data = [
        'template_fields' => [
            'options' => [
                'pk' => ['c0_template_tenant_id', 'c0_template_id'],
                'model' => '\Numbers\Credentials\Credentials\Model\Collection\Templates',
                'method' => 'save'
            ],
            'data' => [
                [
                    'c0_template_tenant_id' => null,
                    'c0_template_id' => '::id::C0_PRIVATE_PUBLIC_KEY_PAIR',
                    'c0_template_code' => 'C0_PRIVATE_PUBLIC_KEY_PAIR',
                    'c0_template_name' => 'C/0 Private/Public Key Pair',
                    'c0_template_c0_templtype_code' => 'KEYPAIR',
                    'c0_template_icon' => 'fa-solid fa-wrench',
                    'c0_template_inactive' => 0,
                    '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                        [
                            'c0_templdet_id' => 1,
                            'c0_templdet_c0_templfield_code' => 'KEY_PRIVATE',
                            'c0_templdet_c0_templfldtype_code' => 'KEY',
                            'c0_templdet_icon' => 'fa-solid fa-wrench',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Private Key',
                            'c0_templdet_order' => 1000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 2,
                            'c0_templdet_c0_templfield_code' => 'KEY_PUBLIC',
                            'c0_templdet_c0_templfldtype_code' => 'KEY',
                            'c0_templdet_icon' => 'fa-solid fa-wrench',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Public Key',
                            'c0_templdet_order' => 2000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ]
                    ]
                ],
                [
                    'c0_template_tenant_id' => null,
                    'c0_template_id' => '::id::C0_WEBSITE_CREDENTIALS',
                    'c0_template_code' => 'C0_WEBSITE_CREDENTIALS',
                    'c0_template_name' => 'C/0 Website Credentials',
                    'c0_template_c0_templtype_code' => 'PASSWORD',
                    'c0_template_icon' => 'fa-solid fa-key',
                    'c0_template_inactive' => 0,
                    '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                        [
                            'c0_templdet_id' => 1,
                            'c0_templdet_c0_templfield_code' => 'URL',
                            'c0_templdet_c0_templfldtype_code' => 'URL',
                            'c0_templdet_icon' => 'fa-solid fa-atlas',
                            'c0_templdet_searchable' => 1,
                            'c0_templdet_description' => 'Website URL',
                            'c0_templdet_order' => 1000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 2,
                            'c0_templdet_c0_templfield_code' => 'USERNAME',
                            'c0_templdet_c0_templfldtype_code' => 'USERNAME',
                            'c0_templdet_icon' => 'fa-solid fa-user',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Website Username',
                            'c0_templdet_order' => 2000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 3,
                            'c0_templdet_c0_templfield_code' => 'PASSWORD',
                            'c0_templdet_c0_templfldtype_code' => 'PASSWORD',
                            'c0_templdet_icon' => 'fa-solid fa-key',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Website Password',
                            'c0_templdet_order' => 3000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ]
                    ]
                ],
                [
                    'c0_template_tenant_id' => null,
                    'c0_template_id' => '::id::C0_ENVIRONMENT_VARIABLES',
                    'c0_template_code' => 'C0_ENVIRONMENT_VARIABLES',
                    'c0_template_name' => 'C/0 Environment Variables',
                    'c0_template_c0_templtype_code' => 'ENVIRONMENT',
                    'c0_template_icon' => 'fa-regular fa-file-alt',
                    'c0_template_inactive' => 0,
                    '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                        [
                            'c0_templdet_id' => 1,
                            'c0_templdet_c0_templfield_code' => 'ENV_NAME',
                            'c0_templdet_c0_templfldtype_code' => 'ENV',
                            'c0_templdet_icon' => 'fa-regular fa-file-alt',
                            'c0_templdet_searchable' => 1,
                            'c0_templdet_description' => 'Environment Variable Name',
                            'c0_templdet_order' => 1000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 2,
                            'c0_templdet_c0_templfield_code' => 'ENV_VALUE',
                            'c0_templdet_c0_templfldtype_code' => 'TEXT',
                            'c0_templdet_icon' => 'fa-regular fa-file-alt',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Environment Variable Name',
                            'c0_templdet_order' => 2000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 3,
                            'c0_templdet_c0_templfield_code' => 'ENV_GROUP',
                            'c0_templdet_c0_templfldtype_code' => 'ENV',
                            'c0_templdet_icon' => 'fa-regular fa-file-alt',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Environment Variable Group',
                            'c0_templdet_order' => 3000,
                            'c0_templdet_required' => 0,
                            'c0_templdet_inactive' => 0,
                        ],
                    ]
                ],
                [
                    'c0_template_tenant_id' => null,
                    'c0_template_id' => '::id::C0_BOOKMARKS',
                    'c0_template_code' => 'C0_BOOKMARKS',
                    'c0_template_name' => 'C/0 Bookmarks',
                    'c0_template_c0_templtype_code' => 'BOOKMARK',
                    'c0_template_icon' => 'fa-regular fa-bookmark',
                    'c0_template_inactive' => 0,
                    '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                        [
                            'c0_templdet_id' => 1,
                            'c0_templdet_c0_templfield_code' => 'URL',
                            'c0_templdet_c0_templfldtype_code' => 'URL',
                            'c0_templdet_icon' => 'fa-solid fa-atlas',
                            'c0_templdet_searchable' => 1,
                            'c0_templdet_description' => 'Website URL',
                            'c0_templdet_order' => 1000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                    ]
                ],
                [
                    'c0_template_tenant_id' => null,
                    'c0_template_id' => '::id::C0_APP_CREDENTIALS',
                    'c0_template_code' => 'C0_APP_CREDENTIALS',
                    'c0_template_name' => 'C/0 App Credentials',
                    'c0_template_c0_templtype_code' => 'PASSWORD',
                    'c0_template_icon' => 'fa-solid fa-key',
                    'c0_template_inactive' => 0,
                    '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                        [
                            'c0_templdet_id' => 1,
                            'c0_templdet_c0_templfield_code' => 'NAME',
                            'c0_templdet_c0_templfldtype_code' => 'NAME',
                            'c0_templdet_icon' => 'fa-solid fa-grip-lines',
                            'c0_templdet_searchable' => 1,
                            'c0_templdet_description' => 'Application Name',
                            'c0_templdet_order' => 1000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 2,
                            'c0_templdet_c0_templfield_code' => 'USERNAME',
                            'c0_templdet_c0_templfldtype_code' => 'USERNAME',
                            'c0_templdet_icon' => 'fa-solid fa-user',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Application Username',
                            'c0_templdet_order' => 2000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ],
                        [
                            'c0_templdet_id' => 3,
                            'c0_templdet_c0_templfield_code' => 'PASSWORD',
                            'c0_templdet_c0_templfldtype_code' => 'PASSWORD',
                            'c0_templdet_icon' => 'fa-solid fa-key',
                            'c0_templdet_searchable' => 0,
                            'c0_templdet_description' => 'Application Password',
                            'c0_templdet_order' => 3000,
                            'c0_templdet_required' => 1,
                            'c0_templdet_inactive' => 0,
                        ]
                    ]
                ],
            ],
        ],
    ];
}
