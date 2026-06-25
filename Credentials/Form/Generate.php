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
use Numbers\FakeNames\FakeNames\FakerFactory;
use NF\Message;
use Numbers\Credentials\Credentials\Model\Generate\GenerateTypes;
use Numbers\Credentials\Credentials\Model\Generate\PreviousValues;
use Numbers\Credentials\Credentials\Model\Settings;

class Generate extends Base
{
    public $form_link = 'c0_generate';
    public $module_code = 'C0';
    public $title = 'C/0 Generate Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true
        ],
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'tabs2' => ['default_row_type' => 'grid', 'order' => 1000, 'type' => 'tabs'],
        'old_passwords_container' => ['order' => 200, 'custom_renderer' => 'self::renderOldPasswords']
    ];
    public $rows = [
        'tabs' => [
            'password_parameters' => ['order' => 100, 'label_name' => 'Password', '__type' => 'PASSWORD'],
            'passphrase_parameters' => ['order' => 200, 'label_name' => 'Passphrase', '__type' => 'PASSPHRASE'],
        ],
        'tabs2' => [
            'old_passwords' => ['order' => 400, 'label_name' => 'Previous Value(s)'],
        ]
    ];
    public $elements = [
        'top' => [
            '__type' => [
                '__type' => ['order' => 1, 'row_order' => 50, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'default' => 'PASSWORD', 'required' => true, 'preserved' => true, 'method' => 'select', 'no_choose' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Generate\GenerateTypes', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
            ],
            '__password' => [
                '__password' => ['order' => 1, 'row_order' => 100, 'label_name' => ' ', 'type' => 'text', 'null' => true, 'preserved' => true, 'method' => 'textarea', 'rows' => 1, 'method_renderer' => 'self::renderGeneratedPassword'],
            ],
            self::HIDDEN => [
                '__first_open' => ['label_name' => 'First Open', 'type' => 'boolean', 'default' => 1, 'method' => 'hidden']
            ]
        ],
        'tabs' => [
            'password_parameters' => [
                'password_parameters' => ['container' => 'password_parameters_container', 'order' => 100]
            ],
            'passphrase_parameters' => [
                'passphrase_parameters' => ['container' => 'passphrase_parameters_container', 'order' => 100]
            ],
        ],
        'tabs2' => [
            'old_passwords' => [
                'old_passwords' => ['container' => 'old_passwords_container', 'order' => 100]
            ]
        ],
        'password_parameters_container' => [
            'row0' => [
                '__password_length' => ['order' => 1, 'row_order' => 50, 'label_name' => 'Password Length', 'domain' => 'counter', 'default' => 14, 'required' => 'c', 'required_if_set' => ['__type' => 'PASSWORD'], 'percent' => 25, 'preserved' => true],
            ],
            'row1' => [
                '__small_letters' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Lowercase (a-z)', 'type' => 'boolean', 'percent' => 25, 'preserved' => true],
                '__big_letters' => ['order' => 2, 'label_name' => 'Uppercase (A-Z)', 'type' => 'boolean', 'percent' => 25, 'preserved' => true],
                '__numbers' => ['order' => 3, 'label_name' => 'Numbers (0-9)', 'type' => 'boolean', 'percent' => 25, 'preserved' => true],
                '__special_characters' => ['order' => 3, 'label_name' => 'Specials (!@#$%^&*)', 'type' => 'boolean', 'percent' => 25, 'preserved' => true],
            ],
            'row2' => [
                '__small_letter_min' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Lowercase Min', 'domain' => 'counter', 'null' => true, 'required_if_set' => ['__small_letters' => 1], 'percent' => 25, 'preserved' => true],
                '__big_letter_min' => ['order' => 2, 'label_name' => 'Uppercase Min', 'domain' => 'counter', 'null' => true, 'required_if_set' => ['__big_letters' => 1], 'percent' => 25, 'preserved' => true],
                '__number_min' => ['order' => 3, 'label_name' => 'Numbers Min', 'domain' => 'counter', 'null' => true, 'required_if_set' => ['__numbers' => 1], 'percent' => 25, 'preserved' => true],
                '__special_character_min' => ['order' => 4, 'label_name' => 'Specials Min', 'domain' => 'counter', 'null' => true, 'required_if_set' => ['__special_characters' => 1], 'default' => null, 'percent' => 25, 'preserved' => true],
            ]
        ],
        'passphrase_parameters_container' => [
            'row1' => [
                '__words_count' => ['order' => 1, 'row_order' => 50, 'label_name' => 'Words Count', 'domain' => 'counter', 'default' => 5, 'required' => 'c', 'required_if_set' => ['__type' => 'PASSPHRASE'], 'percent' => 25, 'preserved' => true],
                '__words_separator' => ['order' => 2, 'label_name' => 'Words Separator', 'domain' => 'name', 'default' => '-', 'null' => true, 'required_if_set' => ['__type' => 'PASSPHRASE'], 'percent' => 25, 'preserved' => true],
            ]
        ],
        'buttons' => [
            self::BUTTONS => [
                self::BUTTON_SUBMIT_GENERATE => self::BUTTON_SUBMIT_GENERATE_DATA
            ]
        ]
    ];
    public $collection = [];

    public function overrides(& $form)
    {
        if (empty($form->values['__first_open'])) {
            $form->values['__small_letters'] = 1;
            $form->values['__small_letter_min'] = 1;
            $form->values['__big_letters'] = 1;
            $form->values['__big_letter_min'] = 1;
            $form->values['__numbers'] = 1;
            $form->values['__number_min'] = 1;
            // set it back
            $form->values['__first_open'] = 1;
        }
    }

    public function refresh(& $form)
    {
        if ($form->changed_field == '__type') {
            if ($form->values['__type'] == 'PASSWORD') {
                $form->changeTab('tabs', 'password_parameters');
            }
            if ($form->values['__type'] == 'PASSPHRASE') {
                $form->changeTab('tabs', 'passphrase_parameters');
            }
        }
    }

    public function validate(& $form)
    {
        if (!empty($form->hasErrors())) {
            return;
        }
        // re-generate
        if (!empty($form->process_submit[$form::BUTTON_SUBMIT_GENERATE])) {
            $crypt = new \Crypt();
            $to_save = false;
            if ($form->values['__type'] == 'PASSWORD') {
                $form->values['__password'] = $crypt->passwordPolicyGenerate(
                    $form->values['__password_length'],
                    [
                        'uppercase' => !empty($form->values['__big_letters']) ? ($form->values['__big_letter_min'] ?? 1) : 0,
                        'lowercase' => !empty($form->values['__small_letters']) ? ($form->values['__small_letter_min'] ?? 1) : 0,
                        'number' => !empty($form->values['__numbers']) ? ($form->values['__number_min'] ?? 1) : 0,
                        'special' => !empty($form->values['__special_characters']) ? ($form->values['__special_character_min'] ?? 1) : 0,
                        'special_characters_list' => '!@#$%^&*',
                    ]
                );
                $to_save = true;
            } elseif ($form->values['__type'] == 'PASSPHRASE') {
                $names = FakerFactory::create();
                $temp = [];
                for ($i = 0; $i < $form->values['__words_count']; $i++) {
                    $temp[] = $names->randomName('place');
                }
                $form->values['__password'] = implode($form->values['__words_separator'], $temp);
                $to_save = true;
            } elseif ($form->values['__type'] == 'USERNAME') {
                $names = FakerFactory::create();
                $form->values['__password'] = $names->userName('first_name');
                $to_save = true;
            } elseif ($form->values['__type'] == 'UUID') {
                $form->values['__password'] = \Db::uuid4();
                $to_save = true;
            } elseif ($form->values['__type'] == 'FIRST_AND_LAST_NAMES') {
                $names = FakerFactory::create();
                $form->values['__password'] = $names->first_name . ' ' . $names->last_name;
                $to_save = true;
            }
            // saving to db
            if ($to_save) {
                $settings = Settings::getSingleStatic();
                if (empty($settings['c0_setting_default_c0_key_id'])) {
                    throw new \Exception('You must sent default key in settings!');
                }
                $save_result = PreviousValues::collectionStatic()->merge([
                    'c0_genpreval_c0_key_id' => $settings['c0_setting_default_c0_key_id'],
                    'c0_genpreval_um_user_id' => \User::id(),
                    'c0_genpreval_c0_generatetype_code' => $form->values['__type'],
                    'c0_genpreval_value' => $form->values['__password'],
                    'c0_genpreval_inactive' => 0,
                ]);
                if (!$save_result['success']) {
                    $form->error(DANGER, $save_result['error']);
                }
            }
        }
    }

    public function overrideTabs(& $form, & $tab_options, & $tab_name, & $neighbouring_values = [])
    {
        foreach (['password_parameters', 'passphrase_parameters'] as $v) {
            if ($tab_name == $v && isset($tab_options['options']['__type'])) {
                if ($form->values['__type'] == $tab_options['options']['__type']) {
                    return ['hidden' => false];
                } else {
                    return ['hidden' => true];
                }
            }
        }
    }

    public function renderOldPasswords(& $form)
    {
        $list = PreviousValues::collectionStatic()->get([
            'where' => [
                'c0_genpreval_tenant_id' => \Tenant::id(),
                'c0_genpreval_um_user_id' => \User::id(),
            ],
            'orderby' => [
                'c0_genpreval_inserted_timestamp' => SORT_DESC,
            ]
        ]);
        if (count($list['data']) == 0) {
            return \HTML::message(WARNING, loc(Message::NO_ROWS_FOUND));
        }
        $types = GenerateTypes::optionsStatic();
        $result = '<table class="table table-striped">';
        $result .= '<tr>';
        $result .= '<th>&nbsp;</th>';
        $result .= '<th>Type</th>';
        $result .= '<th>Value</th>';
        $result .= '<th>Created</th>';
        $result .= '</tr>';
        $index = 1;
        foreach ($list['data'] as $v) {
            $result .= '<tr>';
            $result .= '<td>' . $index . '.</td>';
            $result .= '<td>' . $types[$v['c0_genpreval_c0_generatetype_code']]['name'] . '</td>';
            $result .= '<td>';
            $result .= '<table>';
            $result .= '<tr>';
            $result .= '<td width="99%" align="left">' . $v['c0_genpreval_value'] . '</td>';
            $result .= '<td width="1%" align="right">' . \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard('{$v['c0_genpreval_value']}');"]) . '</td>';
            $result .= '</tr>';
            $result .= '</table>';
            $result .= '</td>';
            $result .= '<td>' . (new \Datetime2($v['c0_genpreval_inserted_timestamp']))->ago() . '</td>';
            $result .= '</tr>';
            $index++;
        }
        $result .= '</table>';
        return $result;
    }

    public function renderGeneratedPassword(& $form, & $options, & $value, & $neighbouring_values)
    {
        $id = $options['options']['id'];
        $result = [
            'left' => loc('NF.Form.Generated', 'Generated'),
            'value' => $value,
            'right' => [],
        ];
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'class' => 'text-danger', 'value' => loc('NF.Form.ReGenerate', 'Re-Generate'), 'onclick' => "Numbers.Form.triggerSubmit(this, '__submit_generate');"]);
        if ($form->values['__password']) {
            $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard($('#" . $id . "').val());"]);
        }
        return \HTML::inputGroup($result);
    }
}
