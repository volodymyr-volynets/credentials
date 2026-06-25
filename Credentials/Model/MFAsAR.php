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

class MFAsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = MFAs::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_mfa_tenant_id','c0_mfa_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_mfa_tenant_id = null {
        get => $this->c0_mfa_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_tenant_id', $value);
            $this->c0_mfa_tenant_id = $value;
        }
    }

    /**
     * MFA #
     *
     *
     *
     * {domain{mfa_id_sequence}}
     *
     * @var int|null Domain: mfa_id_sequence Type: bigserial
     */
    public int|null $c0_mfa_id = null {
        get => $this->c0_mfa_id;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_id', $value);
            $this->c0_mfa_id = $value;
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
    public string|null $c0_mfa_code = null {
        get => $this->c0_mfa_code;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_code', $value);
            $this->c0_mfa_code = $value;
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
    public string|null $c0_mfa_name = null {
        get => $this->c0_mfa_name;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_name', $value);
            $this->c0_mfa_name = $value;
        }
    }

    /**
     * Vault #
     *
     *
     *
     * {domain{vault_id}}
     *
     * @var int|null Domain: vault_id Type: integer
     */
    public int|null $c0_mfa_c0_vault_id = null {
        get => $this->c0_mfa_c0_vault_id;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_c0_vault_id', $value);
            $this->c0_mfa_c0_vault_id = $value;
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
    public int|null $c0_mfa_c0_key_id = null {
        get => $this->c0_mfa_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_c0_key_id', $value);
            $this->c0_mfa_c0_key_id = $value;
        }
    }

    /**
     * Color Code
     *
     *
     *
     * {domain{html_color_code}}
     *
     * @var string|null Domain: html_color_code Type: char
     */
    public string|null $c0_mfa_color_code = null {
        get => $this->c0_mfa_color_code;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_color_code', $value);
            $this->c0_mfa_color_code = $value;
        }
    }

    /**
     * Issuer
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_mfa_issuer = null {
        get => $this->c0_mfa_issuer;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_issuer', $value);
            $this->c0_mfa_issuer = $value;
        }
    }

    /**
     * Username
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_mfa_username = null {
        get => $this->c0_mfa_username;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_username', $value);
            $this->c0_mfa_username = $value;
        }
    }

    /**
     * Secret
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_mfa_secret = null {
        get => $this->c0_mfa_secret;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_secret', $value);
            $this->c0_mfa_secret = $value;
        }
    }

    /**
     * Digits
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_mfa_digits = null {
        get => $this->c0_mfa_digits;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_digits', $value);
            $this->c0_mfa_digits = $value;
        }
    }

    /**
     * Period
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_mfa_period = null {
        get => $this->c0_mfa_period;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_period', $value);
            $this->c0_mfa_period = $value;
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
    public int|null $c0_mfa_inactive = 0 {
        get => $this->c0_mfa_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_inactive', $value);
            $this->c0_mfa_inactive = $value;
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
    public string|null $c0_mfa_optimistic_lock = 'now()' {
        get => $this->c0_mfa_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_optimistic_lock', $value);
            $this->c0_mfa_optimistic_lock = $value;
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
    public string|null $c0_mfa_inserted_timestamp = null {
        get => $this->c0_mfa_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_inserted_timestamp', $value);
            $this->c0_mfa_inserted_timestamp = $value;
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
    public int|null $c0_mfa_inserted_user_id = null {
        get => $this->c0_mfa_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_inserted_user_id', $value);
            $this->c0_mfa_inserted_user_id = $value;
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
    public string|null $c0_mfa_updated_timestamp = null {
        get => $this->c0_mfa_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_updated_timestamp', $value);
            $this->c0_mfa_updated_timestamp = $value;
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
    public int|null $c0_mfa_updated_user_id = null {
        get => $this->c0_mfa_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_mfa_updated_user_id', $value);
            $this->c0_mfa_updated_user_id = $value;
        }
    }
}
