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

class Folders extends Base
{
    public $form_link = 'c0_folders';
    public $module_code = 'C0';
    public $title = 'C/0 Folders Form';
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
            'c0_folder_id' => [
                'c0_folder_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Folder #', 'domain' => 'folder_id_sequence', 'percent' => 95, 'navigation' => true],
                'c0_folder_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_folder_name' => [
                'c0_folder_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'c0_folder_parent_c0_folder_id' => [
                'c0_folder_parent_c0_folder_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Parent Folder', 'domain' => 'folder_id', 'null' => true, 'persistent' => 'if_set', 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Folders::optionsGrouped'],
                'c0_folder_path' => ['order' => 2, 'label_name' => 'Path', 'domain' => 'folder_path', 'null' => true, 'percent' => 50, 'readonly' => true],
            ],
            'c0_folder_icon' => [
                'c0_folder_icon' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'default' => 'fa-regular fa-folder'],
            ],
            'c0_folder_description' => [
                'c0_folder_description' => ['order' => 1, 'row_order' => 500, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'method' => 'textarea', 'rows' => 3],
            ],
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Folders',
        'model' => '\Numbers\Credentials\Credentials\Model\Folders'
    ];

    public function validate(& $form)
    {
        $folder_model = new \Numbers\Credentials\Credentials\Model\Folders();
        $path = $folder_model->calculateFullPath($form->values['c0_folder_parent_c0_folder_id'] ?? null);
        $form->values['c0_folder_path'] = $path . '/' . $form->values['c0_folder_name'] . '/';
    }
}
