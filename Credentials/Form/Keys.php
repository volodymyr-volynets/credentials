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

class Keys extends Base
{
    public $form_link = 'c0_keys';
    public $module_code = 'C0';
    public $title = 'C/0 Keys Form';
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
            'c0_key_id' => [
                'c0_key_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Key #', 'domain' => 'key_id_sequence', 'percent' => 50, 'navigation' => true],
                'c0_key_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'c0_key_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_key_name' => [
                'c0_key_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'c0_key_um_user_id' => [
                'c0_key_c0_keytype_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'persistent' => 'if_set', 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Key\KeyTypes', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                'c0_key_um_user_id' => ['order' => 2, 'label_name' => 'U/M User #', 'domain' => 'user_id', 'null' => true, 'required' => 'c', 'persistent' => 'if_set', 'required_if_set' => ['c0_key_c0_keytype_code' => ['GLOBAL_PERSONAL', 'ZERO_KNOWLEDGE']], 'percent' => 50, 'method' => 'select', 'searchable' => true, 'options_model' => '\Numbers\Users\Users\Model\Users::optionsActive'],
            ],
            'c0_key_master_password' => [
                '__c0_key_master_password' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Master Password', 'domain' => 'password', 'null' => true, 'required' => 'c', 'required_if_set' => ['c0_key_c0_keytype_code' => ['ZERO_KNOWLEDGE'], '__form_values_loaded' => 'no'], 'hide_if_set' => ['c0_key_c0_keytype_code' => [null, 'GLOBAL_PERSONAL', 'GLOBAL_SHARED'], '__hide' => 'row', '__form_values_loaded' => 'no'], 'percent' => 50, 'method' => 'password', 'method_renderer' => 'self::renderValue'],
                '__c0_key_master_password2' => ['order' => 2, 'label_name' => 'Master Password (Confirm)', 'domain' => 'password', 'null' => true, 'required' => 'c', 'required_if_set' => ['c0_key_c0_keytype_code' => ['ZERO_KNOWLEDGE'], '__form_values_loaded' => 'no'], 'percent' => 50, 'method' => 'password', 'method_renderer' => 'self::renderValue'],
            ],
            'c0_key_hint_master_password' => [
                '__c0_key_hint_master_password' => ['order' => 1, 'row_order' => 500, 'label_name' => 'Master Password Hint', 'domain' => 'name', 'null' => true, 'required' => 'c', 'required_if_set' => ['c0_key_c0_keytype_code' => ['ZERO_KNOWLEDGE'], '__form_values_loaded' => 'no'], 'hide_if_set' => ['c0_key_c0_keytype_code' => [null, 'GLOBAL_PERSONAL', 'GLOBAL_SHARED'], '__hide' => 'row', '__form_values_loaded' => 'no'], 'percent' => 100],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Keys',
        'model' => '\Numbers\Credentials\Credentials\Model\Keys'
    ];

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['c0_key_code'])) {
            $form->values['c0_key_code'] = Sequence::nextval('DEFAULT', 'KEY', 'C0', \Tenant::id(), true);
        }
        // for new records we generate new keys when
        if (empty($form->values_loaded)) {
            if ($form->values['c0_key_c0_keytype_code'] == 'ZERO_KNOWLEDGE') {
                $form->values['c0_key_encryption_key'] = null;
                $form->values['c0_key_encryption_salt'] = null;
                $form->values['c0_key_master_password'] = password_hash($form->values['__c0_key_master_password'], PASSWORD_DEFAULT);
                $form->values['c0_key_hint_master_password'] = $form->values['__c0_key_hint_master_password'];
                $form->values['c0_key_um_user_id'] = \User::id();
            } else {
                $crypt = new \Crypt();
                $form->values['c0_key_encryption_key'] = $crypt->passwordStringGenerate(32);
                $form->values['c0_key_encryption_salt'] = $crypt->passwordStringGenerate(16);
            }
        }
    }

    public function renderValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        $id = $options['options']['id'];
        $result = [
            'left' => loc('NF.Form.Password', 'Password'),
            'value' => $value,
            'right' => [],
        ];
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.ViewHide', 'View/Hide'), 'onclick' => "Numbers.Form.switchToInputOrPassword('#" . $id . "');"]);
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard($('#" . $id . "').val());"]);
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Paste', 'Paste'), 'onclick' => "Numbers.Form.pasteFromClipboard('#" . $id . "');"]);
        return \HTML::inputGroup($result);
    }
}
