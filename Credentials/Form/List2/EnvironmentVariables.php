<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Form\List2;

use Object\Form\Wrapper\List2;

class EnvironmentVariables extends List2
{
    public $form_link = 'c0_environment_variables_list';
    public $module_code = 'C0';
    public $title = 'C/0 Environment Variables List';
    public $options = [
        'segment' => self::SEGMENT_LIST,
        'actions' => [
            'refresh' => true,
            'new' => ['onclick' => null],
            'filter_sort' => ['value' => 'Filter/Sort', 'sort' => 32000, 'icon' => 'fa-solid fa-filter', 'onclick' => 'Numbers.Form.listFilterSortToggle(this);']
        ]
    ];
    public $containers = [
        'tabs' => ['default_row_type' => 'grid', 'order' => 1000, 'type' => 'tabs', 'class' => 'numbers_form_filter_sort_container'],
        'filter' => ['default_row_type' => 'grid', 'order' => 1500],
        'sort' => self::LIST_SORT_CONTAINER,
        self::LIST_CONTAINER => ['default_row_type' => 'grid', 'order' => PHP_INT_MAX],
    ];
    public $rows = [
        'tabs' => [
            'filter' => ['order' => 100, 'label_name' => 'Filter'],
            'sort' => ['order' => 200, 'label_name' => 'Sort'],
        ]
    ];
    public $elements = [
        'tabs' => [
            'filter' => [
                'filter' => ['container' => 'filter', 'order' => 100]
            ],
            'sort' => [
                'sort' => ['container' => 'sort', 'order' => 100]
            ]
        ],
        'filter' => [
            'c0_envvariable_id' => [
                'c0_envvariable_id1' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Environment Variable #', 'domain' => 'environment_variable_id', 'percent' => 25, 'null' => true, 'query_builder' => 'a.c0_envvariable_id;>='],
                'c0_envvariable_id2' => ['order' => 2, 'label_name' => 'Environment Variable #', 'domain' => 'environment_variable_id', 'percent' => 25, 'null' => true, 'query_builder' => 'a.c0_envvariable_id;<='],
                'c0_envvariable_inactive1' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 50, 'method' => 'multiselect', 'multiple_column' => 1, 'options_model' => '\Object\Data\Model\Inactive', 'query_builder' => 'a.c0_envvariable_inactive;=']
            ],
            'c0_envvariable_c0_vault_id' => [
                'c0_envvariable_c0_vault_id1' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Vault', 'domain' => 'vault_id', 'null' => true, 'percent' => 100, 'method' => 'multiselect', 'multiple_column' => 1, 'options_model' => '\Numbers\Credentials\Credentials\Model\Vaults', 'query_builder' => 'a.c0_envvariable_c0_vault_id;='],
            ],
            'full_text_search' => [
                'full_text_search' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Text Search', 'full_text_search_columns' => ['a.c0_envvariable_name', 'a.c0_envvariable_code', 'a.c0_envvariable_keywords'], 'placeholder' => true, 'domain' => 'name', 'percent' => 100, 'null' => true],
            ]
        ],
        'sort' => [
            '__sort' => [
                '__sort' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Sort', 'domain' => 'code', 'details_unique_select' => true, 'percent' => 50, 'null' => true, 'method' => 'select', 'options' => self::LIST_SORT_OPTIONS, 'onchange' => 'this.form.submit();'],
                '__order' => ['order' => 2, 'label_name' => 'Order', 'type' => 'smallint', 'default' => SORT_ASC, 'percent' => 50, 'null' => true, 'method' => 'select', 'no_choose' => true, 'options_model' => '\Object\Data\Model\Order', 'onchange' => 'this.form.submit();'],
            ]
        ],
        self::LIST_BUTTONS => self::LIST_BUTTONS_DATA,
        self::LIST_CONTAINER => [
            'row1' => [
                'c0_envvariable_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Env. Var. #', 'domain' => 'environment_variable_id', 'percent' => 10, 'url_edit' => true],
                'c0_envvariable_name' => ['order' => 2, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 30],
                'c0_envvariable_code' => ['order' => 3, 'label_name' => 'Code', 'domain' => 'group_code', 'percent' => 25],
                'c0_envvariable_c0_vault_id' => ['order' => 4, 'label_name' => 'Vault', 'domain' => 'vault_id', 'percent' => 25, 'options_model' => '\Numbers\Credentials\Credentials\Model\Alias\Vaults'],
                'c0_envvariable_color_code' => ['order' => 5, 'label_name' => 'Color', 'domain' => 'html_color_code', 'percent' => 5, 'custom_renderer' => 'self::renderColorCode'],
                'c0_envvariable_inactive' => ['order' => 6, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ]
    ];
    public $query_primary_model = '\Numbers\Credentials\Credentials\Model\EnvironmentVariables';
    public $list_options = [
        'pagination_top' => '\Numbers\Frontend\HTML\Form\Renderers\HTML\Pagination\Base',
        'pagination_bottom' => '\Numbers\Frontend\HTML\Form\Renderers\HTML\Pagination\Base',
        'default_limit' => 30,
        'default_sort' => [
            'c0_envvariable_id' => SORT_ASC
        ]
    ];
    public const LIST_SORT_OPTIONS = [
        'c0_envvariable_id' => ['name' => 'Environment Variable #'],
        'c0_envvariable_code' => ['name' => 'Code'],
        'c0_envvariable_name' => ['name' => 'Name']
    ];

    public function renderColorCode(& $form, & $options, & $value, & $neighbouring_values)
    {
        return \HTML::span(['value' => '&nbsp;', 'style' => 'background: #' . $value . '; height: 1.25em; width: 1.25em; display: inline-block;']);
    }
}
