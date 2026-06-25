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
use Numbers\Credentials\Credentials\Model\Template\Details;
use Numbers\Credentials\Credentials\Model\Template\FieldTypes;
use Numbers\Backend\Cloud\Google\Helper\FaviconV2;

class Bookmarks extends Base
{
    public $form_link = 'c0_bookmarks';
    public $module_code = 'C0';
    public $title = 'C/0 Bookmarks Form';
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
        'details_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\Bookmark\Details',
            'details_pk' => ['c0_bkmarkdetail_id'],
            'details_autoincrement' => ['c0_bkmarkdetail_id'],
            'required' => true,
            'order' => 32000,
        ],
        'groups_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\Bookmark\Groups',
            'details_pk' => ['c0_bkmarkgrp_c0_group_id'],
            'order' => 32001,
        ],
        'folders_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\Bookmark\Folders',
            'details_pk' => ['c0_bkmarkfldr_c0_folder_id'],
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
            'c0_bookmark_id' => [
                'c0_bookmark_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Bookmark #', 'domain' => 'bookmark_id_sequence', 'percent' => 50, 'navigation' => true],
                'c0_bookmark_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'c0_bookmark_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_bookmark_name' => [
                'c0_bookmark_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 75, 'required' => true],
                'c0_bookmark_color_code' => ['order' => 2, 'label_name' => 'Color', 'domain' => 'html_color_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'color_picker' => true, 'options_model' => '\Numbers\Frontend\HTML\Renderers\Common\Colors'],
            ],
            'c0_bookmark_c0_vault_id' => [
                'c0_bookmark_c0_vault_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Vault', 'domain' => 'vault_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\DataSource\Vaults', 'onchange' => 'this.form.submit();'],
                'c0_bookmark_c0_key_id' => ['order' => 2, 'label_name' => 'Key', 'domain' => 'key_id', 'null' => true, 'required' => true, 'percent' => 50, 'persistent' => 'if_set', 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\DataSource\Keys', 'options_params' => ['my_own_user' => 1, 'permit_global' => 1], 'onchange' => 'this.form.submit();'],
            ],
            'c0_bookmark_c0_template_id' => [
                'c0_bookmark_c0_template_id' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Template', 'domain' => 'template_id', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Templates::optionsActive', 'options_params' => ['c0_template_c0_templtype_code' => 'BOOKMARK'], 'onchange' => 'this.form.submit();'],
            ],
            self::HIDDEN => [
                'c0_bookmark_url_icon' => ['label_name' => 'URL Icon', 'domain' => 'url', 'null' => true, 'method' => 'hidden'],
            ]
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
            'row1' => [
                'c0_bkmarkdetail_c0_templfield_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Field', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 75, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\Fields::optionsActive', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                'c0_bkmarkdetail_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'percent' => 20, 'required' => true],
                'c0_bkmarkdetail_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ],
            'row2' => [
                'c0_bkmarkdetail_encrypted_value' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Value', 'domain' => 'encrypted_with_key', 'null' => true, 'required' => 'c', 'required_if_set' => ['c0_bkmarkdetail_required' => 1], 'percent' => 50, 'method' => 'textarea', 'rows' => 3, 'placeholder' => 'Value', 'method_renderer' => 'self::renderValue'],
                'c0_bkmarkdetail_description' => ['order' => 2, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'method' => 'textarea', 'rows' => 3],
            ],
            self::HIDDEN => [
                'c0_bkmarkdetail_id' => ['label_name' => 'Detail #', 'domain' => 'detail_id', 'null' => true, 'method' => 'hidden'],
                'c0_bkmarkdetail_c0_templfldtype_code' => ['order_for_defaults' => PHP_INT_MAX - 1000,'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'default' => 'dependant:100', 'method' => 'hidden'],
                'c0_bkmarkdetail_icon' => ['row_order' => 200, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'method' => 'hidden'],
                'c0_bkmarkdetail_searchable' => ['label_name' => 'Searchable', 'type' => 'boolean', 'null' => true, 'method' => 'hidden'],
                'c0_bkmarkdetail_required' => ['label_name' => 'Required', 'type' => 'boolean', 'null' => true, 'method' => 'hidden'],
                'c0_bkmarkdetail_c0_key_id' => ['label_name' => 'Key #', 'domain' => 'key_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'groups_container' => [
            'row1' => [
                'c0_bkmarkgrp_c0_group_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Groups::optionsActive', 'onchange' => 'this.form.submit();'],
                'c0_bkmarkgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'folders_container' => [
            'row1' => [
                'c0_bkmarkfldr_c0_folder_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Folder', 'domain' => 'folder_id', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Folders::optionsGrouped', 'onchange' => 'this.form.submit();'],
                'c0_bkmarkfldr_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Bookmarks',
        'model' => '\Numbers\Credentials\Credentials\Model\Bookmarks',
        'details' => [
            '\Numbers\Credentials\Credentials\Model\Bookmark\Details' => [
                'name' => 'C0 Bookmark Details',
                'pk' => ['c0_bkmarkdetail_tenant_id', 'c0_bkmarkdetail_c0_bookmark_id', 'c0_bkmarkdetail_id'],
                'type' => '1M',
                'map' => ['c0_bookmark_tenant_id' => 'c0_bkmarkdetail_tenant_id', 'c0_bookmark_id' => 'c0_bkmarkdetail_c0_bookmark_id']
            ],
            '\Numbers\Credentials\Credentials\Model\Bookmark\Groups' => [
                'name' => 'C0 Bookmark Groups',
                'pk' => ['c0_bkmarkgrp_tenant_id', 'c0_bkmarkgrp_c0_bookmark_id', 'c0_bkmarkgrp_c0_group_id'],
                'type' => '1M',
                'map' => ['c0_bookmark_tenant_id' => 'c0_bkmarkgrp_tenant_id', 'c0_bookmark_id' => 'c0_bkmarkgrp_c0_bookmark_id']
            ],
            '\Numbers\Credentials\Credentials\Model\Bookmark\Folders' => [
                'name' => 'C0 Bookmark Folders',
                'pk' => ['c0_bkmarkfldr_tenant_id', 'c0_bkmarkfldr_c0_bookmark_id', 'c0_bkmarkfldr_c0_folder_id'],
                'type' => '1M',
                'map' => ['c0_bookmark_tenant_id' => 'c0_bkmarkfldr_tenant_id', 'c0_bookmark_id' => 'c0_bkmarkfldr_c0_bookmark_id']
            ]
        ]
    ];

    public $preload_models = [
        'c0_vaults' => [
            'model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'partial' => true,
            'ids_from_collection' => ['c0_bookmark_c0_vault_id'],
            'pk' => ['c0_vault_id']
        ],
        'c0_keys' => [
            'model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'partial' => true,
            'ids_from_collection' => ['c0_bookmark_c0_key_id'],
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
        if ($form->changed_field === 'c0_bookmark_c0_vault_id' && !empty($form->values['c0_bookmark_c0_vault_id'])) {
            $form->values['c0_bookmark_c0_key_id'] = $form->getPreloadModel('c0_vaults', [$form->values['c0_bookmark_c0_vault_id']], 'c0_vault_c0_key_id');
            if (!empty($form->values['c0_bookmark_c0_key_id'])) {
                $flag_key_changed = true;
            }
        }
        // key changed
        if ($form->changed_field === 'c0_bookmark_c0_key_id' && !empty($form->values['c0_bookmark_c0_key_id'])) {
            $flag_key_changed = true;
        }
        // key changed logic
        if ($flag_key_changed) {
            $key_type = $form->getPreloadModel('c0_keys', [$form->values['c0_bookmark_c0_key_id']], 'c0_key_c0_keytype_code');
            $key_name = $form->getPreloadModel('c0_keys', [$form->values['c0_bookmark_c0_key_id']], 'c0_key_name');
            // master password
            $existing_authorization = \Session::get('numbers.c0.master_password.' . $form->values['c0_bookmark_c0_key_id'] . '.encrypted');
            if ($key_type == 'ZERO_KNOWLEDGE' && !$existing_authorization) {
                $message = loc('NF.Form.MasterPasswordIsRequiredForNameAndID', 'Master password required for key {key_name} #{key_id}.', [
                    'key_name' => $key_name,
                    'key_id' => $form->values['c0_bookmark_c0_key_id']
                ]);
                $subform_onclick = $form->generateSubformLink(
                    'c0_check_master_password_subform',
                    $this->subforms['c0_check_master_password_subform'],
                    [
                        'c0_key_id' => $form->values['c0_bookmark_c0_key_id'],
                        '__message' => $message,
                    ],
                    [
                        'link_only' => true
                    ]
                );
                \Layout::onLoad($subform_onclick);
            }
        }
        // template changed
        if ($form->changed_field === 'c0_bookmark_c0_template_id' && !empty($form->values['c0_bookmark_c0_template_id'])) {
            $form->values['\Numbers\Credentials\Credentials\Model\Bookmark\Details'] = [];
            $details = Details::getStatic([
                'where' => [
                    'c0_templdet_tenant_id' => \Tenant::id(),
                    'c0_templdet_c0_template_id' => (int) $form->values['c0_bookmark_c0_template_id'],
                ],
                'pk' => ['c0_templdet_id']
            ]);
            foreach ($details as $k => $v) {
                $form->values['\Numbers\Credentials\Credentials\Model\Bookmark\Details'][] = [
                    'c0_bkmarkdetail_id' => $v['c0_templdet_id'],
                    'c0_bkmarkdetail_c0_templfield_code' => $v['c0_templdet_c0_templfield_code'],
                    'c0_bkmarkdetail_c0_templfldtype_code' => $v['c0_templdet_c0_templfldtype_code'],
                    'c0_bkmarkdetail_order' => $v['c0_templdet_order'],
                    'c0_bkmarkdetail_searchable' => $v['c0_templdet_searchable'],
                    'c0_bkmarkdetail_required' => $v['c0_templdet_required'],
                    'c0_bkmarkdetail_encrypted_value' => null,
                    'c0_bkmarkdetail_description' => $v['c0_templdet_description'],
                    'c0_bkmarkdetail_inactive' => 0,
                ];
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
        // generate new sequence
        if (empty($form->values['c0_bookmark_code'])) {
            $form->values['c0_bookmark_code'] = Sequence::nextval('DEFAULT', 'BMK', 'C0', \Tenant::id(), true);
        }
        // preset c0_key_id
        if (!empty($form->values['c0_bookmark_c0_key_id'])) {
            foreach ($form->values['\Numbers\Credentials\Credentials\Model\Bookmark\Details'] ?? [] as $k => $v) {
                $form->values['\Numbers\Credentials\Credentials\Model\Bookmark\Details'][$k]['c0_bkmarkdetail_c0_key_id'] = $form->values['c0_bookmark_c0_key_id'];
            }
        }
        // validate field
        $field_types = FieldTypes::getStatic();
        $first_url = null;
        foreach ($form->values['\Numbers\Credentials\Credentials\Model\Bookmark\Details'] ?? [] as $k => $v) {
            if (!$first_url && $v['c0_bkmarkdetail_c0_templfldtype_code'] == 'URL' && !empty($v['c0_bkmarkdetail_encrypted_value'])) {
                $first_url = $v['c0_bkmarkdetail_encrypted_value'];
            }
            if (empty($field_types[$v['c0_bkmarkdetail_c0_templfldtype_code']]['c0_templfldtype_validation_method'])) {
                continue;
            }
            $method_result = \Factory::callMethod($field_types[$v['c0_bkmarkdetail_c0_templfldtype_code']]['c0_templfldtype_validation_method'], true, [$v['c0_bkmarkdetail_encrypted_value']]);
            if (!$method_result['success']) {
                $form->error(DANGER, $method_result['error'], "\Numbers\Credentials\Credentials\Model\Bookmark\Details[{$k}][c0_bkmarkdetail_encrypted_value]");
            }
        }
        if (!$form->values['c0_bookmark_url_icon'] && $first_url) {
            $form->values['c0_bookmark_url_icon'] = FaviconV2::getIconFromURL($first_url);
        }
    }

    public function renderValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        $result = [
            'left' => '',
            'value' => $value,
            'right' => [],
        ];
        if (isset($neighbouring_values['c0_bkmarkdetail_encrypted_value']) & $neighbouring_values['c0_bkmarkdetail_c0_templfldtype_code'] == 'URL') {
            $result['right'][] = \HTML::a(['value' => loc('NF.Form.Link', 'Link'), 'href' => $neighbouring_values['c0_bkmarkdetail_encrypted_value']]);
        }
        return \HTML::inputGroup($result);
    }
}
