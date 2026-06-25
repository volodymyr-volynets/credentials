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

class TemplateFields extends Base
{
    public $form_link = 'c0_template_fields';
    public $module_code = 'C0';
    public $title = 'C/0 Template Fields Form';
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
            'c0_templfield_id' => [
                'c0_templfield_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 95, 'navigation' => true],
                'c0_templfield_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_templfield_name' => [
                'c0_templfield_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'percent' => 100, 'required' => true],
            ],
            'c0_templfield_description' => [
                'c0_templfield_description' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'percent' => 100, 'method' => 'textarea', 'rows' => 3],
            ],
            'c0_templfield_c0_templfldtype_code' => [
                'c0_templfield_c0_templfldtype_code' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Type', 'domain' => 'group_code', 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\FieldTypes', 'onchange' => 'this.form.submit();'],
                'c0_templfield_icon' => ['order' => 2, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true],
            ],
            'c0_templfield_order' => [
                'c0_templfield_order' => ['order' => 1, 'row_order' => 500, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 50],
                'c0_templfield_searchable' => ['order' => 2, 'label_name' => 'Searchable', 'type' => 'boolean', 'percent' => 50],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Template Fields',
        'model' => '\Numbers\Credentials\Credentials\Model\Template\Fields'
    ];

    public function validate(& $form)
    {

    }
}
