<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Template;

use Object\ActiveRecord;

class DetailsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Details::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_templdet_tenant_id','c0_templdet_c0_template_id','c0_templdet_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_templdet_tenant_id = null {
        get => $this->c0_templdet_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_tenant_id', $value);
            $this->c0_templdet_tenant_id = $value;
        }
    }

    /**
     * Template #
     *
     *
     *
     * {domain{template_id}}
     *
     * @var int|null Domain: template_id Type: integer
     */
    public int|null $c0_templdet_c0_template_id = null {
        get => $this->c0_templdet_c0_template_id;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_c0_template_id', $value);
            $this->c0_templdet_c0_template_id = $value;
        }
    }

    /**
     * Detail #
     *
     *
     *
     * {domain{detail_id}}
     *
     * @var int|null Domain: detail_id Type: integer
     */
    public int|null $c0_templdet_id = null {
        get => $this->c0_templdet_id;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_id', $value);
            $this->c0_templdet_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $c0_templdet_c0_templfield_code = null {
        get => $this->c0_templdet_c0_templfield_code;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_c0_templfield_code', $value);
            $this->c0_templdet_c0_templfield_code = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Credentials\Credentials\Model\Template\FieldTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $c0_templdet_c0_templfldtype_code = null {
        get => $this->c0_templdet_c0_templfldtype_code;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_c0_templfldtype_code', $value);
            $this->c0_templdet_c0_templfldtype_code = $value;
        }
    }

    /**
     * Icon
     *
     *
     *
     * {domain{icon}}
     *
     * @var string|null Domain: icon Type: varchar
     */
    public string|null $c0_templdet_icon = null {
        get => $this->c0_templdet_icon;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_icon', $value);
            $this->c0_templdet_icon = $value;
        }
    }

    /**
     * Searchable
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $c0_templdet_searchable = 0 {
        get => $this->c0_templdet_searchable;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_searchable', $value);
            $this->c0_templdet_searchable = $value;
        }
    }

    /**
     * Description
     *
     *
     *
     * {domain{description}}
     *
     * @var string|null Domain: description Type: varchar
     */
    public string|null $c0_templdet_description = null {
        get => $this->c0_templdet_description;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_description', $value);
            $this->c0_templdet_description = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $c0_templdet_order = 0 {
        get => $this->c0_templdet_order;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_order', $value);
            $this->c0_templdet_order = $value;
        }
    }

    /**
     * Required
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $c0_templdet_required = 0 {
        get => $this->c0_templdet_required;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_required', $value);
            $this->c0_templdet_required = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $c0_templdet_inactive = 0 {
        get => $this->c0_templdet_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_templdet_inactive', $value);
            $this->c0_templdet_inactive = $value;
        }
    }
}
