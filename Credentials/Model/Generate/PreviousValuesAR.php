<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Generate;

use Object\ActiveRecord;

class PreviousValuesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = PreviousValues::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_genpreval_tenant_id','c0_genpreval_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_genpreval_tenant_id = null {
        get => $this->c0_genpreval_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_tenant_id', $value);
            $this->c0_genpreval_tenant_id = $value;
        }
    }

    /**
     * Secure Note #
     *
     *
     *
     * {domain{secure_note_id_sequence}}
     *
     * @var int|null Domain: secure_note_id_sequence Type: bigserial
     */
    public int|null $c0_genpreval_id = null {
        get => $this->c0_genpreval_id;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_id', $value);
            $this->c0_genpreval_id = $value;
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
    public int|null $c0_genpreval_c0_key_id = null {
        get => $this->c0_genpreval_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_c0_key_id', $value);
            $this->c0_genpreval_c0_key_id = $value;
        }
    }

    /**
     * U/M User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $c0_genpreval_um_user_id = null {
        get => $this->c0_genpreval_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_um_user_id', $value);
            $this->c0_genpreval_um_user_id = $value;
        }
    }

    /**
     * Type
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $c0_genpreval_c0_generatetype_code = null {
        get => $this->c0_genpreval_c0_generatetype_code;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_c0_generatetype_code', $value);
            $this->c0_genpreval_c0_generatetype_code = $value;
        }
    }

    /**
     * Secure Note
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_genpreval_value = null {
        get => $this->c0_genpreval_value;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_value', $value);
            $this->c0_genpreval_value = $value;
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
    public int|null $c0_genpreval_inactive = 0 {
        get => $this->c0_genpreval_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_inactive', $value);
            $this->c0_genpreval_inactive = $value;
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
    public string|null $c0_genpreval_optimistic_lock = 'now()' {
        get => $this->c0_genpreval_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_optimistic_lock', $value);
            $this->c0_genpreval_optimistic_lock = $value;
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
    public string|null $c0_genpreval_inserted_timestamp = null {
        get => $this->c0_genpreval_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_inserted_timestamp', $value);
            $this->c0_genpreval_inserted_timestamp = $value;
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
    public int|null $c0_genpreval_inserted_user_id = null {
        get => $this->c0_genpreval_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_genpreval_inserted_user_id', $value);
            $this->c0_genpreval_inserted_user_id = $value;
        }
    }
}
