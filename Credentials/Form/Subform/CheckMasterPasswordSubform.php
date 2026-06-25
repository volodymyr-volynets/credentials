<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Form\Subform;

use Object\Form\Wrapper\Base;
use Numbers\Credentials\Credentials\Model\Keys;

class CheckMasterPasswordSubform extends Base
{
    public $form_link = 'c0_check_master_password_subform';
    public $module_code = 'C0';
    public $title = 'C/0 Check Master Password Subform';
    public $options = [
        'actions' => [
            'refresh' => true,
        ],
        'skip_web_sockets' => true,
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            '__c0_key_master_password' => [
                '__c0_key_master_password' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Master Password', 'domain' => 'password', 'null' => true, 'required' => true, 'percent' => 100, 'method' => 'password', 'method_renderer' => 'self::renderValue', 'autofocus' => true],
            ],
            self::HIDDEN => [
                'c0_key_id' => ['label_name' => 'Key #', 'domain' => 'key_id', 'null' => true, 'method' => 'hidden'],
                '__message' => ['label_name' => 'Message', 'domain' => 'name', 'null' => true, 'method' => 'hidden', 'preserved' => true],
            ]
        ],
        'buttons' => [
            self::BUTTONS => [
                self::BUTTON_SUBMIT => self::BUTTON_SUBMIT_DATA,
            ]
        ]
    ];
    public $collection = [];

    public function refresh(& $form)
    {
        $form->error(INFO, $form->values['__message']);
    }

    public function validate(& $form)
    {
        if ($form->hasErrors()) {
            return;
        }
        $key = Keys::getSingleStatic([
            'where' => [
                'c0_key_tenant_id' => \Tenant::id(),
                'c0_key_id' => $form->values['c0_key_id'],
            ],
            'columns' => ['c0_key_master_password'],
        ]);
        if (!password_verify($form->values['__c0_key_master_password'], $key['c0_key_master_password'])) {
            $form->error(DANGER, loc('NF.Form.InvalidMasterPassword', 'Invalid master password!'));
        }
        if ($form->hasErrors()) {
            return;
        }
        // set sessions
        $crypt = new \Crypt();
        $encrypted = base64_encode($crypt->encrypt($form->values['__c0_key_master_password']));
        \Session::set('numbers.c0.master_password.' . $form->values['c0_key_id'] . '.encrypted', $encrypted);
        $form->hideSubform();
        $form->refreshMainForm();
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
        //$result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard($('#" . $id . "').val());"]);
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Paste', 'Paste'), 'onclick' => "Numbers.Form.pasteFromClipboard('#" . $id . "');"]);
        return \HTML::inputGroup($result);
    }
}
