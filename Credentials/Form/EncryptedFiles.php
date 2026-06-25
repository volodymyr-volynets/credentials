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
use Numbers\Credentials\Credentials\Model\Settings;
use Numbers\Users\Documents\Base\Helper\MassUpload;
use Numbers\Users\Documents\Base\Model\Files;
use Numbers\Users\Documents\Base\Base as DocumentBase;
use Numbers\Credentials\Credentials\Helper\CryptHelper;

class EncryptedFiles extends Base
{
    public $form_link = 'c0_encrypted_files';
    public $module_code = 'C0';
    public $title = 'C/0 Encrypted Files Form';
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
            'details_key' => '\Numbers\Credentials\Credentials\Model\EncryptedFile\Groups',
            'details_pk' => ['c0_encfilgrp_c0_group_id'],
            'order' => 32001,
        ],
        'folders_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\EncryptedFile\Folders',
            'details_pk' => ['c0_encfilfldr_c0_folder_id'],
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
            'c0_encfile_id' => [
                'c0_encfile_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'File #', 'domain' => 'file_id_sequence', 'percent' => 50, 'navigation' => true],
                'c0_encfile_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'c0_encfile_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_encfile_name' => [
                'c0_encfile_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 75, 'required' => true],
                'c0_encfile_color_code' => ['order' => 2, 'label_name' => 'Color', 'domain' => 'html_color_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'color_picker' => true, 'options_model' => '\Numbers\Frontend\HTML\Renderers\Common\Colors'],
            ],
            'c0_encfile_c0_key_id' => [
                'c0_encfile_c0_vault_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Vault', 'domain' => 'vault_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\DataSource\Vaults', 'onchange' => 'this.form.submit();'],
                'c0_encfile_c0_key_id' => ['order' => 2, 'label_name' => 'Key', 'domain' => 'key_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\DataSource\Keys', 'options_params' => ['my_own_user' => 1, 'permit_global' => 1], 'onchange' => 'this.form.submit();'],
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
            '__file_upload' => [
                '__file_upload' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Upload Files', 'type' => 'mixed', 'method' => 'file', 'multiple' => true, 'validator_method' => '\Numbers\Users\Documents\Base\Validator\Files::validate', 'validator_params' => ['types' => ['__all']], 'description' => 'Max 10 files.'],
            ],
            '__file_preview' => [
                '__file_preview' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Preview Files', 'custom_renderer' => 'self::renderPreview'],
            ],
            'sep_4' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 1, 'row_order' => 300, 'label_name' => 'Note', 'icon' => 'fa-solid fa-note-sticky', 'percent' => 100],
            ],
            'c0_encfile_note_wysiwyg' => [
                'c0_encfile_note_wysiwyg' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Secure Note', 'domain' => 'encrypted_with_key', 'null' => true, 'required' => false, 'percent' => 100, 'method' => 'wysiwyg'],
            ],
            self::HIDDEN => [
                'c0_encfile_file_id_1' => ['label_name' => 'File 1', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_2' => ['label_name' => 'File 2', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_3' => ['label_name' => 'File 3', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_4' => ['label_name' => 'File 4', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_5' => ['label_name' => 'File 5', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_6' => ['label_name' => 'File 6', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_7' => ['label_name' => 'File 7', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_8' => ['label_name' => 'File 8', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_9' => ['label_name' => 'File 9', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
                'c0_encfile_file_id_10' => ['label_name' => 'File 10', 'domain' => 'file_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'c0_encfilgrp_c0_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'c0_encfilgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'folders_container' => [
            'row1' => [
                'c0_encfilfldr_c0_folder_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Folder', 'domain' => 'folder_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Folders::optionsGrouped', 'onchange' => 'this.form.submit();'],
                'c0_encfilfldr_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Encrypted Files',
        'model' => '\Numbers\Credentials\Credentials\Model\EncryptedFiles',
        'details' => [
            '\Numbers\Credentials\Credentials\Model\EncryptedFile\Groups' => [
                'name' => 'C0 Encrypted File Groups',
                'pk' => ['c0_encfilgrp_tenant_id', 'c0_encfilgrp_c0_encfile_id', 'c0_encfilgrp_c0_group_id'],
                'type' => '1M',
                'map' => ['c0_encfile_tenant_id' => 'c0_encfilgrp_tenant_id', 'c0_encfile_id' => 'c0_encfilgrp_c0_encfile_id']
            ],
            '\Numbers\Credentials\Credentials\Model\EncryptedFile\Folders' => [
                'name' => 'C0 Encrypted File Folders',
                'pk' => ['c0_encfilfldr_tenant_id', 'c0_encfilfldr_c0_encfile_id', 'c0_encfilfldr_c0_folder_id'],
                'type' => '1M',
                'map' => ['c0_encfile_tenant_id' => 'c0_encfilfldr_tenant_id', 'c0_encfile_id' => 'c0_encfilfldr_c0_encfile_id']
            ]
        ]
    ];
    public $preload_models = [
        'c0_vaults' => [
            'model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'partial' => true,
            'ids_from_collection' => ['c0_encfile_c0_vault_id'],
            'pk' => ['c0_vault_id']
        ],
        'c0_keys' => [
            'model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'partial' => true,
            'ids_from_collection' => ['c0_encfile_c0_key_id'],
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
        if ($form->changed_field === 'c0_encfile_c0_vault_id' && !empty($form->values['c0_encfile_c0_vault_id'])) {
            $form->values['c0_encfile_c0_key_id'] = $form->getPreloadModel('c0_vaults', [$form->values['c0_encfile_c0_vault_id']], 'c0_vault_c0_key_id');
            if (!empty($form->values['c0_encfile_c0_key_id'])) {
                $flag_key_changed = true;
            }
        }
        // key changed
        if ($form->changed_field === 'c0_encfile_c0_key_id' && !empty($form->values['c0_encfile_c0_key_id'])) {
            $flag_key_changed = true;
        }
        // key changed logic
        if ($flag_key_changed) {
            $key_type = $form->getPreloadModel('c0_keys', [$form->values['c0_encfile_c0_key_id']], 'c0_key_c0_keytype_code');
            $key_name = $form->getPreloadModel('c0_keys', [$form->values['c0_encfile_c0_key_id']], 'c0_key_name');
            // master password
            $existing_authorization = \Session::get('numbers.c0.master_password.' . $form->values['c0_encfile_c0_key_id'] . '.encrypted');
            if ($key_type == 'ZERO_KNOWLEDGE' && !$existing_authorization) {
                $message = loc('NF.Form.MasterPasswordIsRequiredForNameAndID', 'Master password required for key {key_name} #{key_id}.', [
                    'key_name' => $key_name,
                    'key_id' => $form->values['c0_encfile_c0_key_id']
                ]);
                $subform_onclick = $form->generateSubformLink(
                    'c0_check_master_password_subform',
                    $this->subforms['c0_check_master_password_subform'],
                    [
                        'c0_key_id' => $form->values['c0_encfile_c0_key_id'],
                        '__message' => $message,
                    ],
                    [
                        'link_only' => true
                    ]
                );
                \Layout::onLoad($subform_onclick);
            }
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
        if (!$form->values_loaded) {
            $form->validateQuickRequired('__file_upload');
        }
        if ($form->hasErrors()) {
            return;
        }
        // mass file upload
        if (!empty($form->values['__file_upload'])) {
            $settings = Settings::getSingleStatic();
            if (empty($settings['c0_setting_default_dt_catalog_code'])) {
                throw new \Exception('You must sent default catalog in settings!');
            }
            $profile_crypt_model = new CryptHelper();
            $profile = $profile_crypt_model->prepareKeyProfile($form->values['c0_encfile_c0_key_id']);
            $encryption_key = $profile_crypt_model::generateDynamicEncryptionKey(
                $profile['c0_key_encryption_key'],
                $profile['c0_key_encryption_salt'],
                \Tenant::id(),
            );
            MassUpload::uploadFewFilesInForm(
                $form,
                10,
                $form->values['__file_upload'],
                'c0_encfile_file_id_',
                $form->fields['__file_upload']['options']['validator_params'] ?? [],
                $settings['c0_setting_default_dt_catalog_code'],
                [
                    'encrypt' => true,
                    'encryption_key' => $encryption_key,
                ]
            );
        }
        // generate new sequence
        if (empty($form->values['c0_encfile_code'])) {
            $form->values['c0_encfile_code'] = Sequence::nextval('DEFAULT', 'EFL', 'C0', \Tenant::id(), true);
        }
    }

    public function overrideFieldValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == '__file_upload') {
            if ($form->values_loaded) {
                $options['options']['row_hidden'] = true;
            }
        }
    }

    public function renderPreview(& $form, & $options, & $value, & $neighbouring_values)
    {
        $result = '';
        $files = [];
        for ($i = 1; $i <= 30; $i++) {
            if (!empty($neighbouring_values['c0_encfile_file_id_' . $i])) {
                $files[] = $neighbouring_values['c0_encfile_file_id_' . $i];
            } else {
                break;
            }
        }
        if (!empty($files)) {
            // generate key
            $profile_crypt_model = new CryptHelper();
            $profile = $profile_crypt_model->prepareKeyProfile($form->values['c0_encfile_c0_key_id']);
            $encryption_key = $profile_crypt_model::generateDynamicEncryptionKey(
                $profile['c0_key_encryption_key'],
                $profile['c0_key_encryption_salt'],
                \Tenant::id(),
            );
            $crypt = new \Crypt();
            \Session::set('numbers.c0.encryption.' . $form->values['c0_encfile_c0_key_id'] . '.encrypted', base64_encode($crypt->encrypt($encryption_key)));
            // fetch files
            $files = Files::getStatic([
                'where' => [
                    'dt_file_id' => $files
                ],
                'pk' => ['dt_file_id']
            ]);
            foreach ($files as $k => $v) {
                $result .= \HTML::a([
                    'href' => DocumentBase::generateURLView($k, false, $v['dt_file_name'], [
                        'key_id' => $form->values['c0_encfile_c0_key_id'],
                    ]),
                    'value' => \HTML::icon(['type' => 'fa-solid fa-link']) . ' ' . $v['dt_file_name'],
                    'target' => '_blank'
                ]);
                $result .= '<br/>';
            }
        }
        return $result;
    }
}
