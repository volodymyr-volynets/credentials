<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model;

use Object\ActiveRecord;

class VaultsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Vaults::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_vault_tenant_id','c0_vault_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_vault_tenant_id = null {
        get => $this->c0_vault_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_tenant_id', $value);
            $this->c0_vault_tenant_id = $value;
        }
    }

    /**
     * Vault #
     *
     *
     *
     * {domain{vault_id_sequence}}
     *
     * @var int|null Domain: vault_id_sequence Type: serial
     */
    public int|null $c0_vault_id = null {
        get => $this->c0_vault_id;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_id', $value);
            $this->c0_vault_id = $value;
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
    public string|null $c0_vault_code = null {
        get => $this->c0_vault_code;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_code', $value);
            $this->c0_vault_code = $value;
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
    public string|null $c0_vault_name = null {
        get => $this->c0_vault_name;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_name', $value);
            $this->c0_vault_name = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Credentials\Credentials\Model\Vault\VaultTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $c0_vault_c0_vaulttype_code = null {
        get => $this->c0_vault_c0_vaulttype_code;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_c0_vaulttype_code', $value);
            $this->c0_vault_c0_vaulttype_code = $value;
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
    public int|null $c0_vault_um_user_id = null {
        get => $this->c0_vault_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_um_user_id', $value);
            $this->c0_vault_um_user_id = $value;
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
    public int|null $c0_vault_c0_key_id = null {
        get => $this->c0_vault_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_c0_key_id', $value);
            $this->c0_vault_c0_key_id = $value;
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
    public int|null $c0_vault_inactive = 0 {
        get => $this->c0_vault_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_inactive', $value);
            $this->c0_vault_inactive = $value;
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
    public string|null $c0_vault_optimistic_lock = 'now()' {
        get => $this->c0_vault_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_optimistic_lock', $value);
            $this->c0_vault_optimistic_lock = $value;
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
    public string|null $c0_vault_inserted_timestamp = null {
        get => $this->c0_vault_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_inserted_timestamp', $value);
            $this->c0_vault_inserted_timestamp = $value;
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
    public int|null $c0_vault_inserted_user_id = null {
        get => $this->c0_vault_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_inserted_user_id', $value);
            $this->c0_vault_inserted_user_id = $value;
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
    public string|null $c0_vault_updated_timestamp = null {
        get => $this->c0_vault_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_updated_timestamp', $value);
            $this->c0_vault_updated_timestamp = $value;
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
    public int|null $c0_vault_updated_user_id = null {
        get => $this->c0_vault_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_vault_updated_user_id', $value);
            $this->c0_vault_updated_user_id = $value;
        }
    }
}
