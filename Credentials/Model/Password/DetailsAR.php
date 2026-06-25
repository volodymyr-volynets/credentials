<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Password;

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
    public array $object_table_pk = ['c0_passdetail_tenant_id','c0_passdetail_c0_password_id','c0_passdetail_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_passdetail_tenant_id = null {
        get => $this->c0_passdetail_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_tenant_id', $value);
            $this->c0_passdetail_tenant_id = $value;
        }
    }

    /**
     * Password #
     *
     *
     *
     * {domain{password_id}}
     *
     * @var int|null Domain: password_id Type: bigint
     */
    public int|null $c0_passdetail_c0_password_id = null {
        get => $this->c0_passdetail_c0_password_id;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_c0_password_id', $value);
            $this->c0_passdetail_c0_password_id = $value;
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
    public int|null $c0_passdetail_id = null {
        get => $this->c0_passdetail_id;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_id', $value);
            $this->c0_passdetail_id = $value;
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
    public string|null $c0_passdetail_c0_templfield_code = null {
        get => $this->c0_passdetail_c0_templfield_code;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_c0_templfield_code', $value);
            $this->c0_passdetail_c0_templfield_code = $value;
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
    public string|null $c0_passdetail_c0_templfldtype_code = null {
        get => $this->c0_passdetail_c0_templfldtype_code;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_c0_templfldtype_code', $value);
            $this->c0_passdetail_c0_templfldtype_code = $value;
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
    public int|null $c0_passdetail_order = 0 {
        get => $this->c0_passdetail_order;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_order', $value);
            $this->c0_passdetail_order = $value;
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
    public int|null $c0_passdetail_searchable = 0 {
        get => $this->c0_passdetail_searchable;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_searchable', $value);
            $this->c0_passdetail_searchable = $value;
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
    public int|null $c0_passdetail_required = 0 {
        get => $this->c0_passdetail_required;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_required', $value);
            $this->c0_passdetail_required = $value;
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
    public int|null $c0_passdetail_c0_key_id = null {
        get => $this->c0_passdetail_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_c0_key_id', $value);
            $this->c0_passdetail_c0_key_id = $value;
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
    public string|null $c0_passdetail_encrypted_value = null {
        get => $this->c0_passdetail_encrypted_value;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_encrypted_value', $value);
            $this->c0_passdetail_encrypted_value = $value;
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
    public string|null $c0_passdetail_description = null {
        get => $this->c0_passdetail_description;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_description', $value);
            $this->c0_passdetail_description = $value;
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
    public int|null $c0_passdetail_inactive = 0 {
        get => $this->c0_passdetail_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_passdetail_inactive', $value);
            $this->c0_passdetail_inactive = $value;
        }
    }
}
