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

use Object\Form\Wrapper\Base;
use Numbers\Tenants\Tenants\Helper\Sequence;

class Vaults extends Base
{
    public $form_link = 'c0_vaults';
    public $module_code = 'C0';
    public $title = 'C/0 Vaults Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'c0_vault_id' => [
                'c0_vault_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Key #', 'domain' => 'key_id_sequence', 'percent' => 50, 'navigation' => true],
                'c0_vault_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'c0_vault_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_vault_name' => [
                'c0_vault_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'c0_vault_c0_key_id' => [
                'c0_vault_c0_vaulttype_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Vault\VaultTypes', 'onchange' => 'this.form.submit();'],
                'c0_vault_c0_key_id' => ['order' => 2, 'label_name' => 'Key', 'domain' => 'key_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Keys', 'options_depends' => ['c0_key_c0_keytype_code' => 'c0_vault_c0_vaulttype_code'], 'onchange' => 'this.form.submit();'],
            ],
            'c0_vault_um_user_id' => [
                'c0_vault_um_user_id' => ['order' => 1, 'row_order' => 400, 'label_name' => 'U/M User #', 'domain' => 'user_id', 'null' => true, 'percent' => 100, 'method' => 'select', 'searchable' => true, 'options_model' => '\Numbers\Users\Users\Model\Users::optionsActive'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Vaults',
        'model' => '\Numbers\Credentials\Credentials\Model\Vaults'
    ];

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['c0_vault_code'])) {
            $form->values['c0_vault_code'] = Sequence::nextval('DEFAULT', 'VLT', 'C0', \Tenant::id(), true);
        }
        // user #
        if ($form->values['c0_vault_c0_vaulttype_code'] == 'GLOBAL_PERSONAL' || $form->values['c0_vault_c0_vaulttype_code'] == 'ZERO_KNOWLEDGE') {
            $form->values['c0_vault_um_user_id'] = \User::id();
        } else {
            $form->values['c0_vault_um_user_id'] = null;
        }
    }
}
