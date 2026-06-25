<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Form;

use Numbers\Tenants\Tenants\Helper\Sequence;
use Object\Form\Wrapper\Base;

class Settings extends Base
{
    public $form_link = 'c0_settings';
    public $module_code = 'C0';
    public $title = 'C/0 Settings Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true
        ],
    ];
    public $containers = [
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'sequences_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 0,
            'details_key' => '\Numbers\Tenants\Tenants\Model\Module\Sequences',
            'details_pk' => ['tm_mdlseq_type_code'],
            'details_cannot_delete' => true,
            'required' => true,
            'order' => 35002
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'sequences' => ['order' => 200, 'label_name' => 'Sequences'],
        ],
    ];
    public $elements = [
        'tabs' => [
            'sequences' => [
                'sequences' => ['container' => 'sequences_container', 'order' => 100],
            ],
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ]
        ],
        'general_container' => [
            'c0_setting_email_au_sender_id' => [
                'c0_setting_default_c0_key_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Default C/0 Key #', 'domain' => 'key_id', 'null' => true, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Keys::optionsActive', 'options_params' => ['c0_key_c0_keytype_code' => 'GLOBAL_SHARED']],
                'c0_setting_default_c0_group_id' => ['order' => 2, 'label_name' => 'Default C/0 Group #', 'domain' => 'group_id', 'null' => true, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Groups::optionsActive'],
            ],
            'c0_setting_default_dt_catalog_code' => [
                'c0_setting_default_dt_catalog_code' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Default D/T Catalog Code', 'domain' => 'group_code', 'null' => true, 'method' => 'select', 'options_model' => '\Numbers\Users\Documents\Base\Model\Catalogs::optionsActive'],
            ],
            self::HIDDEN => [
                'c0_setting_sequence' => ['label_name' => 'Sequence', 'type' => 'bigserial', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'sequences_container' => [
            'row1' => [
                'tm_mdlseq_type_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Type', 'domain' => 'type_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Transaction\EntryTypes', 'readonly' => true],
                'tm_mdlseq_prefix' => ['order' => 2, 'label_name' => 'Prefix', 'domain' => 'type_code', 'null' => true, 'percent' => 25, 'placeholder' => 'Prefix'],
                'tm_mdlseq_length' => ['order' => 3, 'label_name' => 'Length', 'domain' => 'counter', 'default' => 18, 'percent' => 10],
                'tm_mdlseq_suffix' => ['order' => 4, 'label_name' => 'Suffix', 'domain' => 'type_code', 'null' => true, 'percent' => 25, 'placeholder' => 'Suffix'],
                'tm_mdlseq_counter' => ['order' => 5, 'row_order' => 200, 'label_name' => 'Current Value', 'domain' => 'bigcounter', 'percent' => 15],
            ],
        ],
        'buttons' => [
            self::BUTTONS => [
                self::BUTTON_SUBMIT_SAVE => self::BUTTON_SUBMIT_SAVE_DATA
            ]
        ]
    ];
    public $collection = [
        'name' => 'C0 Settings',
        'model' => '\Numbers\Credentials\Credentials\Model\Settings',
        'details' => [
            '\Numbers\Tenants\Tenants\Model\Module\Sequences' => [
                'name' => 'Sequences',
                'pk' => ['tm_mdlseq_tenant_id', 'tm_mdlseq_module_id', 'tm_mdlseq_type_code'],
                'type' => '1M',
                'map' => ['c0_setting_tenant_id' => 'tm_mdlseq_tenant_id', 'c0_setting_module_id' => 'tm_mdlseq_module_id'],
            ],
        ]
    ];

    public function refresh(& $form)
    {
        // preset sequences
        Sequence::presetIfNotSet($form, [
            [
                'tm_mdlseq_type_code' => 'KEY',
                'tm_mdlseq_prefix' => 'KEY',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'GRP',
                'tm_mdlseq_prefix' => 'GRP',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'TEM',
                'tm_mdlseq_prefix' => 'TEM',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'KPR',
                'tm_mdlseq_prefix' => 'KPR',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'EVR',
                'tm_mdlseq_prefix' => 'EVR',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'PAS',
                'tm_mdlseq_prefix' => 'PAS',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'BMK',
                'tm_mdlseq_prefix' => 'BMK',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'VLT',
                'tm_mdlseq_prefix' => 'VLT',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'SNT',
                'tm_mdlseq_prefix' => 'SNT',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'ICT',
                'tm_mdlseq_prefix' => 'ICT',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'MFA',
                'tm_mdlseq_prefix' => 'MFA',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'CRC',
                'tm_mdlseq_prefix' => 'CRC',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
            [
                'tm_mdlseq_type_code' => 'EFL',
                'tm_mdlseq_prefix' => 'EFL',
                'tm_mdlseq_length' => 22,
                'tm_mdlseq_suffix' => null,
                'tm_mdlseq_counter' => 0,
            ],
        ]);
    }

    public function validate(& $form)
    {
        Sequence::validateSequenceTypes($form);
        if ($form->hasErrors()) {
            return;
        }
        // update sequence
        if (empty($form->values['c0_setting_sequence'])) {
            $form->values['c0_setting_sequence'] = $form->collection_object->primary_model->sequence('c0_setting_sequence');
        }
    }
}
