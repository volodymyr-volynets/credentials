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
use Numbers\Users\Widgets\Comments\Model\Templates;

class IdentityContacts extends Base
{
    public $form_link = 'c0_identity_contacts';
    public $module_code = 'C0';
    public $title = 'C/0 Identity Contacts Form';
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
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\IdentityContact\Groups',
            'details_pk' => ['c0_idencngrp_c0_group_id'],
            'order' => 32001,
        ],
        'folders_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\IdentityContact\Folders',
            'details_pk' => ['c0_idencnfldr_c0_folder_id'],
            'order' => 32002,
        ]
    ];
    public $rows = [
        'tabs' => [
            'details' => ['order' => 100, 'label_name' => 'Details'],
            'groups' => ['order' => 200, 'label_name' => 'Groups'],
            'folders' => ['order' => 300, 'label_name' => 'Folders'],
            \Numbers\Tenants\Widgets\Attributes\Base::ATTRIBUTES => \Numbers\Tenants\Widgets\Attributes\Base::ATTRIBUTES_DATA,
        ]
    ];
    public $elements = [
        'top' => [
            'c0_idencon_id' => [
                'c0_idencon_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Identity Contact #', 'domain' => 'identity_contact_id_sequence', 'percent' => 50, 'navigation' => true],
                'c0_idencon_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'c0_idencon_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_idencon_name' => [
                'c0_idencon_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 75, 'required' => true],
                'c0_idencon_color_code' => ['order' => 2, 'label_name' => 'Color', 'domain' => 'html_color_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'color_picker' => true, 'options_model' => '\Numbers\Frontend\HTML\Renderers\Common\Colors'],
            ],
            'c0_idencon_c0_key_id' => [
                'c0_idencon_c0_vault_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Vault', 'domain' => 'vault_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\DataSource\Vaults', 'onchange' => 'this.form.submit();'],
                'c0_idencon_c0_key_id' => ['order' => 2, 'label_name' => 'Key', 'domain' => 'key_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\DataSource\Keys', 'options_params' => ['my_own_user' => 1, 'permit_global' => 1], 'onchange' => 'this.form.submit();'],
            ],
        ],
        'tabs' => [
            'details' => [
                'details' => ['container' => 'details_container', 'order' => 100]
            ],
            'groups' => [
                'groups' => ['container' => 'groups_container', 'order' => 100]
            ],
            'folders' => [
                'folders' => ['container' => 'folders_container', 'order' => 100]
            ],
        ],
        'details_container' => [
            'c0_idencon_title' => [
                'c0_idencon_title' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Title', 'domain' => 'encrypted_with_key', 'null' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\User\Titles::optionsActive'],
                'c0_idencon_first_name' => ['order' => 2, 'label_name' => 'First Name', 'domain' => 'encrypted_with_key', 'null' => true, 'required' => true, 'percent' => 25, 'placeholder' => 'First Name'],
                'c0_idencon_middle_name' => ['order' => 3, 'label_name' => 'Middle Name', 'domain' => 'encrypted_with_key', 'null' => true, 'percent' => 25, 'placeholder' => 'Middle Name'],
                'c0_idencon_last_name' => ['order' =>  4, 'label_name' => 'Last Name', 'domain' => 'encrypted_with_key', 'null' => true, 'required' => true, 'percent' => 25, 'placeholder' => 'Last Name'],
            ],
            'c0_idencon_company' => [
                'c0_idencon_company' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Company', 'domain' => 'encrypted_with_key', 'null' => true, 'percent' => 50, 'placeholder' => 'Company'],
                'c0_idencon_username' => ['order' => 2, 'label_name' => 'Username', 'domain' => 'encrypted_with_key', 'null' => true, 'percent' => 50, 'placeholder' => 'Username'],
            ],
            'sep_1' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 300, 'label_name' => 'Contact Information', 'icon' => 'fa-regular fa-envelope', 'percent' => 100],
            ],
            'c0_idencon_email' => [
                'c0_idencon_email' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Email', 'domain' => 'encrypted_with_key', 'null' => true, 'validator_method' => '\Object\Validator\Email::validate', 'placeholder' => 'Email'],
                'c0_idencon_phone' => ['order' => 2, 'label_name' => 'Phone', 'domain' => 'encrypted_with_key', 'null' => true, 'validator_method' => '\Object\Validator\Phone::validate', 'placeholder' => 'Phone'],
            ],
            'sep_2' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 500, 'label_name' => 'Identification Fields', 'icon' => 'fa-regular fa-id-badge', 'percent' => 100],
            ],
            'c0_idencon_sin' => [
                'c0_idencon_sin' => ['order' => 1, 'row_order' => 600, 'label_name' => 'SIN', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'SIN'],
                'c0_idencon_driver_license' => ['order' => 2, 'label_name' => 'Driver License', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Driver License'],
                'c0_idencon_passport' => ['order' => 3, 'label_name' => 'Passport', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Passport'],
                'c0_idencon_health_card' => ['order' => 4, 'label_name' => 'Health Card', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Health Card'],
            ],
            'sep_3' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 700, 'label_name' => 'Address Information', 'icon' => 'fa-regular fa-envelope', 'percent' => 100],
            ],
            'c0_idencon_address1' => [
                'c0_idencon_address1' => ['order' => 1, 'row_order' => 800, 'label_name' => 'Address Line 1', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Address Line 1'],
                'c0_idencon_address2' => ['order' => 2, 'label_name' => 'Address Line 2', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Address Line 2'],
            ],
            'c0_idencon_city' => [
                'c0_idencon_city' => ['order' => 1, 'row_order' => 900, 'label_name' => 'City', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'City'],
                'c0_idencon_province' => ['order' => 2, 'label_name' => 'Province', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Province'],
            ],
            'c0_idencon_country' => [
                'c0_idencon_country' => ['order' => 1, 'row_order' => 1000, 'label_name' => 'Country', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Country'],
                'c0_idencon_postal_code' => ['order' => 2, 'label_name' => 'Postal Code', 'domain' => 'encrypted_with_key', 'null' => true, 'placeholder' => 'Postal Code'],
            ],
            'sep_4' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 1, 'row_order' => 1100, 'label_name' => 'Note', 'icon' => 'fa-solid fa-note-sticky', 'percent' => 100],
            ],
            'c0_idencon_note_wysiwyg' => [
                'c0_idencon_note_wysiwyg' => ['order' => 1, 'row_order' => 1200, 'label_name' => 'Secure Note', 'domain' => 'encrypted_with_key', 'null' => true, 'percent' => 100, 'method' => 'wysiwyg'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'c0_idencngrp_c0_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'c0_idencngrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'folders_container' => [
            'row1' => [
                'c0_idencnfldr_c0_folder_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Folder', 'domain' => 'folder_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Folders::optionsGrouped', 'onchange' => 'this.form.submit();'],
                'c0_idencnfldr_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Identity Contacts',
        'model' => '\Numbers\Credentials\Credentials\Model\IdentityContacts',
        'details' => [
            '\Numbers\Credentials\Credentials\Model\IdentityContact\Groups' => [
                'name' => 'C0 Identity Contact Groups',
                'pk' => ['c0_idencngrp_tenant_id', 'c0_idencngrp_c0_idencon_id', 'c0_idencngrp_c0_group_id'],
                'type' => '1M',
                'map' => ['c0_idencon_tenant_id' => 'c0_idencngrp_tenant_id', 'c0_idencon_id' => 'c0_idencngrp_c0_idencon_id']
            ],
            '\Numbers\Credentials\Credentials\Model\IdentityContact\Folders' => [
                'name' => 'C0 Identity Contact Folders',
                'pk' => ['c0_idencnfldr_tenant_id', 'c0_idencnfldr_c0_idencon_id', 'c0_idencnfldr_c0_folder_id'],
                'type' => '1M',
                'map' => ['c0_idencon_tenant_id' => 'c0_idencnfldr_tenant_id', 'c0_idencon_id' => 'c0_idencnfldr_c0_idencon_id']
            ]
        ]
    ];
    public $preload_models = [
        'c0_vaults' => [
            'model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'partial' => true,
            'ids_from_collection' => ['c0_idencon_c0_vault_id'],
            'pk' => ['c0_vault_id']
        ],
        'c0_keys' => [
            'model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'partial' => true,
            'ids_from_collection' => ['c0_idencon_c0_key_id'],
            'pk' => ['c0_key_id']
        ]
    ];

    public $subforms = [
        'c0_check_master_password_subform' => [
            'form' => '\Numbers\Credentials\Credentials\Form\Subform\CheckMasterPasswordSubform',
            'label_name' => 'Check Master Password',
            'icon' => 'fa-solid fa-asterisk',
            'actions' => [
                'edit' => ['name' => 'Check Master Password', 'url_edit' => true, 'icon' => 'fa-solid fa-asterisk'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ]
    ];

    public function refresh(& $form)
    {
        // vault change
        $flag_key_changed = false;
        if ($form->changed_field === 'c0_idencon_c0_vault_id' && !empty($form->values['c0_idencon_c0_vault_id'])) {
            $form->values['c0_idencon_c0_key_id'] = $form->getPreloadModel('c0_vaults', [$form->values['c0_idencon_c0_vault_id']], 'c0_vault_c0_key_id');
            if (!empty($form->values['c0_idencon_c0_key_id'])) {
                $flag_key_changed = true;
            }
        }
        // key changed
        if ($form->changed_field === 'c0_idencon_c0_key_id' && !empty($form->values['c0_idencon_c0_key_id'])) {
            $flag_key_changed = true;
        }
        // key changed logic
        if ($flag_key_changed) {
            $key_type = $form->getPreloadModel('c0_keys', [$form->values['c0_idencon_c0_key_id']], 'c0_key_c0_keytype_code');
            $key_name = $form->getPreloadModel('c0_keys', [$form->values['c0_idencon_c0_key_id']], 'c0_key_name');
            // master password
            $existing_authorization = \Session::get('numbers.c0.master_password.' . $form->values['c0_idencon_c0_key_id'] . '.encrypted');
            if ($key_type == 'ZERO_KNOWLEDGE' && !$existing_authorization) {
                $message = loc('NF.Form.MasterPasswordIsRequiredForNameAndID', 'Master password required for key {key_name} #{key_id}.', [
                    'key_name' => $key_name,
                    'key_id' => $form->values['c0_idencon_c0_key_id']
                ]);
                $subform_onclick = $form->generateSubformLink(
                    'c0_check_master_password_subform',
                    $this->subforms['c0_check_master_password_subform'],
                    [
                        'c0_key_id' => $form->values['c0_idencon_c0_key_id'],
                        '__message' => $message,
                    ],
                    [
                        'link_only' => true
                    ]
                );
                \Layout::onLoad($subform_onclick);
            }
        }
        // template change
        if ($form->changed_field === 'c0_idencon_um_notetemplate_id' && !empty($form->values['c0_idencon_um_notetemplate_id'])) {
            $template = Templates::getSingleStatic([
                'where' => [
                    'um_notetemplate_id' => $form->values['c0_idencon_um_notetemplate_id']
                ],
            ]);
            $form->values['c0_idencon_note_wysiwyg'] = nl2br2($template['um_notetemplate_template']);
        }
    }

    public function errored(& $form, $result)
    {
        if (!empty($result['missing_master_password'])) {
            $subform_onclick = $form->generateSubformLink(
                'c0_check_master_password_subform',
                $this->subforms['c0_check_master_password_subform'],
                [
                    'c0_key_id' => $result['missing_master_password'],
                    '__message' => $result['error'][0],
                ],
                [
                    'link_only' => true
                ]
            );
            \Layout::onLoad($subform_onclick);
        }
    }

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['c0_idencon_code'])) {
            $form->values['c0_idencon_code'] = Sequence::nextval('DEFAULT', 'ICT', 'C0', \Tenant::id(), true);
        }
    }
}
