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

class Presets extends Import
{
    public $data = [
        'presets' => [
            'options' => [
                'pk' => ['um_imppreset_id'],
                'model' => '\Numbers\Users\Users\Model\Import\Presets',
                'method' => 'save'
            ],
            'data' => [
                [
                    'um_imppreset_id' => '::id::C0_Template_Fields',
                    'um_imppreset_code' => 'C0_Template_Fields',
                    'um_imppreset_name' => 'C/0 Template Fields',
                    'um_imppreset_module_code' => 'C0',
                    'um_imppreset_sm_model_id' => '::id::\Numbers\Credentials\Credentials\Model\Template\Fields',
                    'um_imppreset_sm_model_code' => '\Numbers\Credentials\Credentials\Model\Template\Fields',
                    'um_imppreset_activation_method' => '\Numbers\Credentials\Credentials\Data\Preset\ImportTemplateFields',
                    'um_imppreset_inactive' => 0,
                ],
                [
                    'um_imppreset_id' => '::id::C0_Templates',
                    'um_imppreset_code' => 'C0_Templates',
                    'um_imppreset_name' => 'C/0 Templates',
                    'um_imppreset_module_code' => 'C0',
                    'um_imppreset_sm_model_id' => '::id::\Numbers\Credentials\Credentials\Model\Templates',
                    'um_imppreset_sm_model_code' => '\Numbers\Credentials\Credentials\Model\Templates',
                    'um_imppreset_activation_method' => '\Numbers\Credentials\Credentials\Data\Preset\ImportTemplates',
                    'um_imppreset_inactive' => 0,
                ],
            ]
        ],
    ];
}
