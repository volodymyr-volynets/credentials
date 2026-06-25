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
use Numbers\Credentials\Credentials\Model\Template\Fields;

class Templates extends Base
{
    public $form_link = 'c0_templates';
    public $module_code = 'C0';
    public $title = 'C/0 Templates Form';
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
        'details_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Credentials\Credentials\Model\Template\Details',
            'details_pk' => ['c0_templdet_id'],
            'details_autoincrement' => ['c0_templdet_id'],
            'required' => true,
            'order' => 800,
        ],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'c0_template_id' => [
                'c0_template_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Template #', 'domain' => 'template_id_sequence', 'percent' => 50, 'navigation' => true],
                'c0_template_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => 'c', 'percent' => 45, 'navigation' => true],
                'c0_template_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'c0_template_name' => [
                'c0_template_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'c0_template_c0_templtype_code' => [
                'c0_template_c0_templtype_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'required' => true, 'method' => 'select', 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\TemplateTypes'],
                'c0_template_icon' => ['order' => 2, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'percent' => 50],
            ]
        ],
        'details_container' => [
            'row1' => [
                'c0_templdet_c0_templfield_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Field', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 75, 'method' => 'select', 'details_unique_select' => true, 'options_model' => '\Numbers\Credentials\Credentials\Model\Template\Fields::optionsActive', 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                'c0_templdet_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'percent' => 20, 'required' => true],
                'c0_templdet_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ],
            'row2' => [
                'c0_templdet_icon' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true],
                'c0_templdet_searchable' => ['order' => 2, 'label_name' => 'Searchable', 'type' => 'boolean', 'percent' => 5],
                'c0_templdet_required' => ['order' => 3, 'label_name' => 'Required', 'type' => 'boolean', 'percent' => 5],
            ],
            'row3' => [
                'c0_templdet_description' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'method' => 'textarea', 'rows' => 3],
            ],
            self::HIDDEN => [
                'c0_templdet_id' => ['label_name' => 'Detail #', 'domain' => 'detail_id', 'null' => true, 'method' => 'hidden'],
                'c0_templdet_c0_templfldtype_code' => ['order_for_defaults' => PHP_INT_MAX - 1000,'label_name' => 'Type', 'domain' => 'group_code', 'null' => true, 'default' => 'dependant:100', 'method' => 'hidden'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'C0 Templates',
        'model' => '\Numbers\Credentials\Credentials\Model\Templates',
        'details' => [
            '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                'name' => 'C0 Template Details',
                'pk' => ['c0_templdet_tenant_id', 'c0_templdet_c0_template_id', 'c0_templdet_id'],
                'type' => '1M',
                'map' => ['c0_template_tenant_id' => 'c0_templdet_tenant_id', 'c0_template_id' => 'c0_templdet_c0_template_id']
            ]
        ]
    ];
    public $preset_fields = null;

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['c0_template_code'])) {
            $form->values['c0_template_code'] = Sequence::nextval('DEFAULT', 'TEM', 'C0', \Tenant::id(), true);
        }
    }

    public function processDefaultValue(& $form, $key, $default, & $value, & $neighbouring_values, $changed_field = [], $options = [])
    {
        if ($key == 'c0_templdet_c0_templfldtype_code') {
            if (!isset($this->preset_fields)) {
                $this->preset_fields = Fields::getStatic([
                    'where' => [
                        'c0_templfield_tenant_id' => \Tenant::id(),
                    ],
                    'pk' => ['c0_templfield_code']
                ]);
            }
            if ($changed_field['detail'] == 'c0_templdet_c0_templfield_code' && !empty($neighbouring_values['c0_templdet_c0_templfield_code'])) {
                $neighbouring_values['c0_templdet_c0_templfldtype_code'] = $this->preset_fields[$neighbouring_values['c0_templdet_c0_templfield_code']]['c0_templfield_c0_templfldtype_code'];
                $neighbouring_values['c0_templdet_icon'] = $this->preset_fields[$neighbouring_values['c0_templdet_c0_templfield_code']]['c0_templfield_icon'];
                $neighbouring_values['c0_templdet_searchable'] = $this->preset_fields[$neighbouring_values['c0_templdet_c0_templfield_code']]['c0_templfield_searchable'];
                $neighbouring_values['c0_templdet_description'] = $this->preset_fields[$neighbouring_values['c0_templdet_c0_templfield_code']]['c0_templfield_description'];
                $neighbouring_values['c0_templdet_order'] = $this->preset_fields[$neighbouring_values['c0_templdet_c0_templfield_code']]['c0_templfield_order'];
            }
        }
    }
}
