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
use Numbers\Frontend\HTML\Renderers\Common\Helper\Colors;

class PasswordDirectory extends Base
{
    public $form_link = 'um_password_directory';
    public $module_code = 'UM';
    public $title = 'U/M Password Directory Form';
    public $options = [
        'segment' => self::SEGMENT_LIST,
        'actions' => [
            'refresh' => true,
        ],
        'skip_web_sockets' => true,
    ];
    public $containers = [
        'panels' => ['default_row_type' => 'grid', 'order' => 50, 'type' => 'panels'],
        'tree_container' => ['default_row_type' => 'grid', 'order' => 100],
        'details_container' => ['default_row_type' => 'grid', 'order' => 200],
    ];
    public $rows = [
        'panels' => [
            'tree' => ['order' => 100, 'label_name' => 'Tree View', 'loc' => 'NF.Form.TreeView', 'panel_icon' => ['type' => 'fa-solid fa-sign-in-alt'], 'panel_type' => 'primary', 'percent' => 25],
            'details' => ['order' => 200, 'label_name' => 'Details', 'loc' => 'NF.Form.Details', 'panel_icon' => ['type' => 'fa-solid fa-sign-in-alt'], 'panel_type' => 'primary', 'percent' => 75],
        ]
    ];
    public $elements = [
        'panels' => [
            'tree' => [
                'tree' => ['container' => 'tree_container', 'order' => 100],
            ],
            'details' => [
                'details' => ['container' => 'details_container', 'order' => 100],
            ],
        ],
        'tree_container' => [
            'search' => [
                'search' => ['order' => 1, 'row_order' => 100, 'label_name' => '', 'type' => 'text', 'percent' => 100, 'placeholder' => 'Type here...', 'onkeyup' => "numbers_tree_search_for_text('numbers_tree_option_table_name_column_grouped', this);"]
            ],
            'tree' => [
                'tree' => ['order' => 1, 'row_order' => 200, 'label_name' => '', 'type' => 'text', 'percent' => 100, 'custom_renderer' => 'self::renderTreeListing']
            ],
            self::HIDDEN => [
                'cursor_id' => ['order' => 1, 'label_name' => 'Cursor #', 'type' => 'text', 'method' => 'hidden']
            ]
        ],
        'details_container' => [
            'details' => [
                'details' => ['order' => 1, 'row_order' => 200, 'label_name' => '', 'type' => 'text', 'percent' => 100, 'custom_renderer' => 'self::renderDetailsListing']
            ],
        ]
    ];
    public $collection = [];
    public $notification = [];

    public $subforms = [
        'c0_bookmarks_minimal' => [
            'form' => '\Numbers\Credentials\Credentials\Form\BookmarksMinimal',
            'label_name' => 'Edit Bookmark',
            'icon' => 'fa-regular fa-bookmark',
            'actions' => [
                'edit' => ['name' => 'Edit Bookmark', 'url_edit' => true, 'icon' => 'fa-regular fa-bookmark'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_passwords_minimal' => [
            'form' => '\Numbers\Credentials\Credentials\Form\PasswordsMinimal',
            'label_name' => 'Edit Password',
            'icon' => 'fa-solid fa-asterisk',
            'actions' => [
                'edit' => ['name' => 'Edit Password', 'url_edit' => true, 'icon' => 'fa-solid fa-asterisk'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_environment_variables_minimal' => [
            'form' => '\Numbers\Credentials\Credentials\Form\EnvironmentVariablesMinimal',
            'label_name' => 'Edit Environment Variable',
            'icon' => 'fa-brands fa-font-awesome-flag',
            'actions' => [
                'edit' => ['name' => 'Edit Environment Variable', 'url_edit' => true, 'icon' => 'fa-brands fa-font-awesome-flag'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_key_pairs_minimal' => [
            'form' => '\Numbers\Credentials\Credentials\Form\KeyPairsMinimal',
            'label_name' => 'Edit Key Pair',
            'icon' => 'fa-solid fa-wrench',
            'actions' => [
                'edit' => ['name' => 'Edit Key Pair', 'url_edit' => true, 'icon' => 'fa-solid fa-wrench'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_secure_notes_minimal' => [
            'form' => '\Numbers\Credentials\Credentials\Form\SecureNotesMinimal',
            'label_name' => 'Edit Secure Note',
            'icon' => 'fa-solid fa-note-sticky',
            'actions' => [
                'edit' => ['name' => 'Edit Secure Note', 'url_edit' => true, 'icon' => 'fa-solid fa-note-sticky'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_identity_contacts' => [
            'form' => '\Numbers\Credentials\Credentials\Form\IdentityContacts',
            'label_name' => 'Edit Identity Contact',
            'icon' => 'fa-solid fa-users',
            'actions' => [
                'edit' => ['name' => 'Edit Identity Contact', 'url_edit' => true, 'icon' => 'fa-solid fa-users'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_mfas' => [
            'form' => '\Numbers\Credentials\Credentials\Form\MFAs',
            'label_name' => 'Edit MFA',
            'icon' => 'fa-brands fa-fly',
            'actions' => [
                'edit' => ['name' => 'Edit MFA', 'url_edit' => true, 'icon' => 'fa-brands fa-fly'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_credit_cards' => [
            'form' => '\Numbers\Credentials\Credentials\Form\CreditCards',
            'label_name' => 'Edit Credit Card',
            'icon' => 'fa-regular fa-credit-card',
            'actions' => [
                'edit' => ['name' => 'Edit Credit Card', 'url_edit' => true, 'icon' => 'fa-regular fa-credit-card'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ],
        'c0_encrypted_files' => [
            'form' => '\Numbers\Credentials\Credentials\Form\EncryptedFiles',
            'label_name' => 'Edit Encrypted File',
            'icon' => 'fa-solid fa-file-download',
            'actions' => [
                'edit' => ['name' => 'Edit Encrypted File', 'url_edit' => true, 'icon' => 'fa-solid fa-file-download'],
                'button' => [
                    'options' => [
                        '__subform_stripped_version' => 1
                    ]
                ]
            ],
        ]
    ];

    public function renderTreeListing(& $form, & $options, & $value, & $neighbouring_values)
    {
        $data = (new \Numbers\Credentials\Credentials\DataSource\PasswordDirectory\PasswordDirectory())->optionsGroupedConverted();
        return \HTML::tree([
            'id' => 'numbers_tree_id_directory_listing_tree_table',
            'form_id' => 'form_um_password_directory_form',
            'options' => $data,
            'icon_key' => 'icon',
            'loc_prefix' => 'NF.System.',
            'collapse' => true,
            'id_column' => 'id',
            // cursor
            'cursor' => true,
            'cursor_id' => $form->values['cursor_id'] ?? null,
            'cursor_onclick' => "$('#form_um_password_directory_element_cursor_id').val(id_column_id); $('#form_um_password_directory_element_cursor_id').submit();",
            // search
            'search' => $form->values['search'] ?? null,
            'search_id' => 'form_um_password_directory_element_search',
        ]);
    }

    public function renderDetailsListing(& $form, & $options, & $value, & $neighbouring_values)
    {
        $cursor = explode('-', $form->values['cursor_id'] ?? '');
        $result = '';
        $data = [];
        $mapping = [
            'dir_type-1000' => 'dir_type',
            'dir_type-7000' => 'bookmark_standalone',
            'dir_type-3000' => 'cc_standalone',
            'dir_type-2000' => 'password_standalone',
            'dir_type-4000' => 'identity_contact_standalone',
            'dir_type-5000' => 'envvars_standalone',
            'dir_type-6000' => 'keypairs_standalone',
            'dir_type-8000' => 'mfa_standalone',
            'dir_type-9000' => 'secure_note_standalone',
            'dir_type-10000' => 'ef_standalone',
            'dir_type-20000' => 'vaults_standalone',
            'dir_type-32000' => 'password_folder',
            'password_folder' => 'password_folder_folder',
            'password_folder_folder' => 'password_folder_bookmark',
        ];
        $types = [
            'dir_type-1000' => 'General',
            'dir_type-32000' => 'Folders',
            'password_folder' => 'Folder',
            'password_folder_folder' => 'Folder',
            'password_folder_bookmark' => 'Bookmark',
            'bookmark_standalone' => 'Bookmark',
            'bookmark_one' => 'Bookmark',
            'password_folder_password' => 'Password',
            'password_standalone' => 'Password',
            'password_one' => 'Password',
            'password_folder_envvars' => 'Env.Var.',
            'envvars_standalone' => 'Env.Var.',
            'envvars_one' => 'Env.Var.',
            'password_folder_keypairs' => 'Key Pair',
            'keypairs_standalone' => 'Key Pair',
            'keypairs_one' => 'Key Pair',
            'password_folder_secure_notes' => 'S. Note',
            'secure_note_standalone' => 'S. Note',
            'secure_note_one' => 'S. Note',
            'password_folder_identity_contacts' => 'Identity',
            'identity_contact_standalone' => 'Identity',
            'identity_contact_one' => 'Identity',
            'password_folder_mfas' => 'MFA',
            'mfa_standalone' => 'MFA',
            'mfa_one' => 'MFA',
            'password_folder_ccs' => 'CC',
            'cc_standalone' => 'CC',
            'cc_one' => 'CC',
            'password_folder_efs' => 'File',
            'ef_standalone' => 'File',
            'ef_one' => 'File',
            'vaults_standalone' => 'Vault',
            'vaults_one' => 'Vault',
        ];
        $type_long = [
            'dir_type-1000' => 'General',
            'dir_type-32000' => 'Folders',
            'password_folder' => 'Folders',
            'password_folder_folder' => 'Folders',
            'password_folder_bookmark' => 'Bookmarks',
            'bookmark_standalone' => 'Bookmarks',
            'bookmark_one' => 'Bookmarks',
            'password_folder_password' => 'Passwords',
            'password_standalone' => 'Passwords',
            'password_one' => 'Passwords',
            'password_folder_envvars' => 'Environment Variables',
            'envvars_standalone' => 'Environment Variables',
            'envvars_one' => 'Environment Variables',
            'password_folder_keypairs' => 'Key Pairs',
            'keypairs_standalone' => 'Key Pairs',
            'keypairs_one' => 'Key Pairs',
            'password_folder_secure_notes' => 'Secure Notes',
            'secure_note_standalone' => 'Secure Notes',
            'secure_note_one' => 'Secure Notes',
            'password_folder_identity_contacts' => 'Identities',
            'identity_contact_standalone' => 'Identities',
            'identity_contact_one' => 'Identities',
            'password_folder_mfas' => 'Multi-Factor Authentication',
            'mfa_standalone' => 'Multi-Factor Authentication',
            'mfa_one' => 'Multi-Factor Authentication',
            'password_folder_ccs' => 'Credit Cards',
            'cc_standalone' => 'Credit Cards',
            'cc_one' => 'Credit Cards',
            'password_folder_efs' => 'Files',
            'ef_standalone' => 'Files',
            'ef_one' => 'Files',
            'vaults_standalone' => 'Vaults',
            'vaults_one' => 'Vaults',
        ];
        $cursor[0] = $mapping[$cursor[0] . '-' . ($cursor[1] ?? '')] ?? $mapping[$cursor[0]] ?? $cursor[0];
        $cursor[1] = $cursor[1] ?? null;
        $cursor[1] = $only_parent = strpos($cursor[0], '-') !== false ? explode('-', $cursor[0])[1] : $cursor[1];
        $only_vault = (isset($cursor[2]) && $cursor[2] == 'vaults_one') ? $cursor[3] : null;
        //$result.= print_r2($cursor, '', true);
        // main switch
        switch ($cursor[0]) {
            case 'dir_type':
                $data = \Numbers\Credentials\Credentials\DataSource\PasswordDirectory\PasswordDirectory::getStatic([
                    'where' => [
                        'only_type' => 'dir_type',
                        'only_parent' => $only_parent,
                    ]
                ]);
                break;
                // drill downs
            case 'password_folder':
            case 'bookmark_standalone':
            case 'bookmark_one':
            case 'password_standalone':
            case 'password_one':
            case 'envvars_standalone':
            case 'envvars_one':
            case 'keypairs_standalone':
            case 'keypairs_one':
            case 'secure_note_standalone':
            case 'secure_note_one':
            case 'identity_contact_standalone':
            case 'identity_contact_one':
            case 'mfa_standalone':
            case 'mfa_one':
            case 'cc_standalone':
            case 'cc_one':
            case 'ef_standalone':
            case 'ef_one':
            case 'vaults_one':
                // if we filter by vault
                if (str_ends_with($cursor[0], '_standalone')) {
                    $data = \Numbers\Credentials\Credentials\DataSource\PasswordDirectory\PasswordDirectory::getStatic([
                        'where' => [
                            'only_type' => $cursor[0],
                            'only_parent' => $cursor[1],
                            'only_vault' => $only_vault,
                        ],
                    ]);
                } else {
                    $data = \Numbers\Credentials\Credentials\DataSource\PasswordDirectory\PasswordDirectory::getStatic([
                        'where' => [
                            'only_type' => $cursor[0],
                            'only_parent' => $cursor[1],
                        ],
                    ]);
                }
                break;
            case 'vaults_standalone':
                $data = \Numbers\Credentials\Credentials\DataSource\PasswordDirectory\PasswordDirectory::getStatic([
                    'where' => [
                        'only_type' => $cursor[0],
                        'only_parent' => $cursor[1],
                    ],
                ]);
                break;
            case 'password_folder_folder':
            case 'password_folder_bookmark':
            case 'password_folder_password':
            case 'password_folder_envvars':
            case 'password_folder_keypairs':
            case 'password_folder_secure_notes':
            case 'password_folder_identity_contacts':
            case 'password_folder_mfas':
            case 'password_folder_ccs':
            case 'password_folder_efs':
                $data = [];
                foreach (['password_folder_folder', 'password_folder_bookmark', 'password_folder_password', 'password_folder_envvars', 'password_folder_keypairs', 'password_folder_secure_notes', 'password_folder_identity_contacts', 'password_folder_mfas', 'password_folder_ccs', 'password_folder_efs'] as $b) {
                    $one_type = \Numbers\Credentials\Credentials\DataSource\PasswordDirectory\PasswordDirectory::getStatic([
                        'where' => [
                            'only_type' => $b,
                            'only_parent' => $cursor[1],
                        ],
                    ]);
                    $data = array_merge($data, $one_type);
                }
                break;
            default:
                $result .= loc('NF.Form.NoAdditionalInformationDot', 'No additional information.');
        }
        // render header
        if (!empty($cursor[0])) {
            $breadcrumbs = [$type_long[$cursor[0]]];
            $result .= '<table width="100%">';
            $result .= '<tr>';
            $result .= '<td width="50%">' . \HTML::breadcrumbs($breadcrumbs) . '</td>';
            //$result .= '<td width="50%" align="right">' . 'New' . '</td>';
            $result .= '</tr>';
            $result .= '</table>';
            $result .= \HTML::hr();
        }
        // render table
        if (count($data) > 0) {
            $result .= '<table class="table table-striped" width="100%">';
            $result .= '<tr>';
            $result .= '<th width="1%">&nbsp;</th>';
            $result .= '<th width="10%">' . loc('NF.Form.Type', 'Type') . '</th>';
            $result .= '<th width="10%">' . loc('NF.Form.ID', 'ID') . '</th>';
            $result .= '<th width="30%">' . loc('NF.Form.Name', 'Name') . '</th>';
            $result .= '<th width="12%">' . loc('NF.Form.Groups', 'Groups') . '</th>';
            $result .= '<th width="6%">' . loc('NF.Form.Vault', 'Vault') . '</th>';
            $result .= '<th width="6%">' . loc('NF.Form.Owner', 'Owner') . '</th>';
            $result .= '<th width="12%">' . loc('NF.Form.Shared', 'Shared') . '</th>';
            $result .= '<th width="6%">' . loc('NF.Form.Created', 'Created') . '</th>';
            $result .= '<th width="6%">' . loc('NF.Form.Updated', 'Updated') . '</th>';
            $result .= '<th width="10%">' . loc('NF.Form.Open', 'Open') . '</th>';
            $result .= '<th width="1%">' . loc('NF.Form.Active', 'Active') . '</th>';
            $result .= '</tr>';
            $index = 1;
            foreach ($data as $k => $v) {
                $result .= '<tr>';
                $result .= '<td width="1%">' . $index . '.' . '</td>';
                $result .= '<td width="10%">' . $types[$v['type']] . '</td>';
                $result .= '<td width="10%">';
                if ($v['edit_url']) {
                    $result .= \HTML::a(['value' => '#' . $v['reference'], 'href' => $v['edit_url'], 'target' => '_blank']);
                } else {
                    $result .= $v['reference'] ? ('#' . $v['reference']) : '&nbsp;';
                }
                $result .= '</td>';
                $icon = '';
                if ($v['favicon']) {
                    $icon = \HTML::img(['src' => $v['favicon'], 'width' => 16, 'height' => 16, 'style' => 'display: inline-block;']) . ' ';
                } elseif ($v['icon']) {
                    $icon = \HTML::icon(['type' => $v['icon']]) . ' ';
                } elseif ($v['avatar']) {
                    $temp = explode('_', $v['avatar']);
                    $icon = Colors::renderAvatar($v['name'], $temp[1], $temp[2] == 'small') . ' ';
                }
                $result .= '<td width="30%">' . $icon . $v['name'] . '</td>';
                // groups
                $groups_avatars = [];
                foreach ($v['groups'] ?? [] as $v2) {
                    $groups_avatars[] = Colors::renderAvatar($v2, 'square', false, $v2);
                }
                $result .= '<td width="12%">' . implode('', $groups_avatars) . '</td>';
                // vault
                $vault_avatar = '&nbsp;';
                if (!empty($v['vault'])) {
                    $temp = explode('-', $v['vault']);
                    $vault_avatar = Colors::renderAvatar($temp[2], 'square', false, $temp[2]);
                }
                $result .= '<td width="6%">' . $vault_avatar . '</td>';
                // owner
                $owner_avatar = '&nbsp;';
                if (!empty($v['owner'])) {
                    $temp = explode('-', $v['owner']);
                    $owner_avatar = Colors::renderAvatar($temp[2], 'user', false, $temp[2]);
                }
                $result .= '<td width="6%">' . $owner_avatar . '</td>';
                // shared
                $result .= '<td width="12%">' . '&nbsp;' . '</td>';
                // created/updated
                $result .= '<td width="6%">' . (new \Datetime2($v['created']))->ago(['short' => true, 'skip_ago_before' => true]) . '</td>';
                $result .= '<td width="6%">' . (new \Datetime2($v['updated']))->ago(['short' => true, 'skip_ago_before' => true]) . '</td>';
                // open
                $result .= '<td width="10%">';
                $onclick = '';
                if (in_array($v['type'], ['password_folder_bookmark', 'bookmark_standalone', 'bookmark_one'])) {
                    $onclick = $form->generateSubformLink('c0_bookmarks_minimal', $this->subforms['c0_bookmarks_minimal'], ['c0_bookmark_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_password', 'password_standalone', 'password_one'])) {
                    $onclick = $form->generateSubformLink('c0_passwords_minimal', $this->subforms['c0_passwords_minimal'], ['c0_password_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_envvars', 'envvars_standalone', 'envvars_one'])) {
                    $onclick = $form->generateSubformLink('c0_environment_variables_minimal', $this->subforms['c0_environment_variables_minimal'], ['c0_envvariable_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_keypairs', 'keypairs_standalone', 'keypairs_one'])) {
                    $onclick = $form->generateSubformLink('c0_key_pairs_minimal', $this->subforms['c0_key_pairs_minimal'], ['c0_keypair_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_secure_notes', 'secure_note_standalone', 'secure_note_one'])) {
                    $onclick = $form->generateSubformLink('c0_secure_notes_minimal', $this->subforms['c0_secure_notes_minimal'], ['c0_secnote_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_identity_contacts', 'identity_contact_standalone', 'identity_contact_one'])) {
                    $onclick = $form->generateSubformLink('c0_identity_contacts', $this->subforms['c0_identity_contacts'], ['c0_idencon_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_mfas', 'mfa_standalone', 'mfa_one'])) {
                    $onclick = $form->generateSubformLink('c0_mfas', $this->subforms['c0_mfas'], ['c0_mfa_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_ccs', 'cc_standalone', 'cc_one'])) {
                    $onclick = $form->generateSubformLink('c0_credit_cards', $this->subforms['c0_credit_cards'], ['c0_creditcard_id' => $v['reference']], ['link_only' => true]);
                } elseif (in_array($v['type'], ['password_folder_efs', 'ef_standalone', 'ef_one'])) {
                    $onclick = $form->generateSubformLink('c0_encrypted_files', $this->subforms['c0_encrypted_files'], ['c0_encfile_id' => $v['reference']], ['link_only' => true]);
                }
                if ($onclick) {
                    $result .= \HTML::a(['value' => loc('NF.Form.Inline', 'Inline'), 'href' => 'javascript:void(0);', 'onclick' => $onclick]);
                } elseif ($v['type'] == 'password_folder' || $v['type'] == 'dir_type' || $v['type'] == 'vaults_standalone' || $v['type'] == 'vaults_one') {
                    $onclick = "$('#numbers_tree_id_directory_listing_tree_table_item_id_{$v['parent']}').val(1); $('#form_um_password_directory_element_cursor_id').val('{$v['id']}'); $('#form_um_password_directory_element_cursor_id').submit();";
                    $result .= \HTML::a(['value' => loc('NF.Form.Open', 'Open'), 'href' => 'javascript:void(0);', 'onclick' => $onclick]);
                } else {
                    $result .= '&nbsp;';
                }
                $result .= '</td>';
                $result .= '<td width="1%">' . ($v['inactive'] ? loc('NF.Form.No', 'No') : loc('NF.Form.Yes', 'Yes')) . '</td>';

                $result .= '</tr>';
                $index++;
            }
            $result .= '</table>';
        }
        return $result;
    }
}
