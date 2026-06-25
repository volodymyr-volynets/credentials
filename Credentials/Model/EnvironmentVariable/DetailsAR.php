<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\EnvironmentVariable;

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
    public array $object_table_pk = ['c0_envvardetail_tenant_id','c0_envvardetail_c0_envvariable_id','c0_envvardetail_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_envvardetail_tenant_id = null {
        get => $this->c0_envvardetail_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_tenant_id', $value);
            $this->c0_envvardetail_tenant_id = $value;
        }
    }

    /**
     * Environment Variable #
     *
     *
     *
     * {domain{environment_variable_id}}
     *
     * @var int|null Domain: environment_variable_id Type: bigint
     */
    public int|null $c0_envvardetail_c0_envvariable_id = null {
        get => $this->c0_envvardetail_c0_envvariable_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_c0_envvariable_id', $value);
            $this->c0_envvardetail_c0_envvariable_id = $value;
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
    public int|null $c0_envvardetail_id = null {
        get => $this->c0_envvardetail_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_id', $value);
            $this->c0_envvardetail_id = $value;
        }
    }

    /**
     * Group
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $c0_envvardetail_group = null {
        get => $this->c0_envvardetail_group;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_group', $value);
            $this->c0_envvardetail_group = $value;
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
    public string|null $c0_envvardetail_c0_templfield_code = null {
        get => $this->c0_envvardetail_c0_templfield_code;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_c0_templfield_code', $value);
            $this->c0_envvardetail_c0_templfield_code = $value;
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
    public string|null $c0_envvardetail_c0_templfldtype_code = null {
        get => $this->c0_envvardetail_c0_templfldtype_code;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_c0_templfldtype_code', $value);
            $this->c0_envvardetail_c0_templfldtype_code = $value;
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
    public int|null $c0_envvardetail_order = 0 {
        get => $this->c0_envvardetail_order;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_order', $value);
            $this->c0_envvardetail_order = $value;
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
    public int|null $c0_envvardetail_searchable = 0 {
        get => $this->c0_envvardetail_searchable;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_searchable', $value);
            $this->c0_envvardetail_searchable = $value;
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
    public int|null $c0_envvardetail_required = 0 {
        get => $this->c0_envvardetail_required;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_required', $value);
            $this->c0_envvardetail_required = $value;
        }
    }

    /**
     * Key #
     *
     *
     *
     * {domain{key_id}}
     *
     * @var int|null Domain: key_id Type: integer
     */
    public int|null $c0_envvardetail_c0_key_id = null {
        get => $this->c0_envvardetail_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_c0_key_id', $value);
            $this->c0_envvardetail_c0_key_id = $value;
        }
    }

    /**
     * Encrypted Value
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_envvardetail_encrypted_value = null {
        get => $this->c0_envvardetail_encrypted_value;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_encrypted_value', $value);
            $this->c0_envvardetail_encrypted_value = $value;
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
    public string|null $c0_envvardetail_description = null {
        get => $this->c0_envvardetail_description;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_description', $value);
            $this->c0_envvardetail_description = $value;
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
    public int|null $c0_envvardetail_inactive = 0 {
        get => $this->c0_envvardetail_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_envvardetail_inactive', $value);
            $this->c0_envvardetail_inactive = $value;
        }
    }
}
