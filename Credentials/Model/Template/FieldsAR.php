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

class FieldsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Fields::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_templfield_tenant_id','c0_templfield_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_templfield_tenant_id = null {
        get => $this->c0_templfield_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_tenant_id', $value);
            $this->c0_templfield_tenant_id = $value;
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
    public string|null $c0_templfield_code = null {
        get => $this->c0_templfield_code;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_code', $value);
            $this->c0_templfield_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $c0_templfield_name = null {
        get => $this->c0_templfield_name;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_name', $value);
            $this->c0_templfield_name = $value;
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
    public string|null $c0_templfield_description = null {
        get => $this->c0_templfield_description;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_description', $value);
            $this->c0_templfield_description = $value;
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
    public string|null $c0_templfield_c0_templfldtype_code = null {
        get => $this->c0_templfield_c0_templfldtype_code;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_c0_templfldtype_code', $value);
            $this->c0_templfield_c0_templfldtype_code = $value;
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
    public string|null $c0_templfield_icon = null {
        get => $this->c0_templfield_icon;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_icon', $value);
            $this->c0_templfield_icon = $value;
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
    public int|null $c0_templfield_searchable = 0 {
        get => $this->c0_templfield_searchable;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_searchable', $value);
            $this->c0_templfield_searchable = $value;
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
    public int|null $c0_templfield_order = 0 {
        get => $this->c0_templfield_order;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_order', $value);
            $this->c0_templfield_order = $value;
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
    public int|null $c0_templfield_inactive = 0 {
        get => $this->c0_templfield_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_inactive', $value);
            $this->c0_templfield_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $c0_templfield_optimistic_lock = 'now()' {
        get => $this->c0_templfield_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_optimistic_lock', $value);
            $this->c0_templfield_optimistic_lock = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $c0_templfield_inserted_timestamp = null {
        get => $this->c0_templfield_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_inserted_timestamp', $value);
            $this->c0_templfield_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $c0_templfield_inserted_user_id = null {
        get => $this->c0_templfield_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_inserted_user_id', $value);
            $this->c0_templfield_inserted_user_id = $value;
        }
    }

    /**
     * Updated Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $c0_templfield_updated_timestamp = null {
        get => $this->c0_templfield_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_updated_timestamp', $value);
            $this->c0_templfield_updated_timestamp = $value;
        }
    }

    /**
     * Updated User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $c0_templfield_updated_user_id = null {
        get => $this->c0_templfield_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_templfield_updated_user_id', $value);
            $this->c0_templfield_updated_user_id = $value;
        }
    }
}
