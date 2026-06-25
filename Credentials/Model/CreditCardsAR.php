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

class CreditCardsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = CreditCards::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_creditcard_tenant_id','c0_creditcard_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_creditcard_tenant_id = null {
        get => $this->c0_creditcard_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_tenant_id', $value);
            $this->c0_creditcard_tenant_id = $value;
        }
    }

    /**
     * Credit Card #
     *
     *
     *
     * {domain{credit_card_id_sequence}}
     *
     * @var int|null Domain: credit_card_id_sequence Type: bigserial
     */
    public int|null $c0_creditcard_id = null {
        get => $this->c0_creditcard_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_id', $value);
            $this->c0_creditcard_id = $value;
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
    public string|null $c0_creditcard_code = null {
        get => $this->c0_creditcard_code;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_code', $value);
            $this->c0_creditcard_code = $value;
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
    public string|null $c0_creditcard_name = null {
        get => $this->c0_creditcard_name;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_name', $value);
            $this->c0_creditcard_name = $value;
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
    public int|null $c0_creditcard_c0_vault_id = null {
        get => $this->c0_creditcard_c0_vault_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_c0_vault_id', $value);
            $this->c0_creditcard_c0_vault_id = $value;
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
    public int|null $c0_creditcard_c0_key_id = null {
        get => $this->c0_creditcard_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_c0_key_id', $value);
            $this->c0_creditcard_c0_key_id = $value;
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
    public string|null $c0_creditcard_color_code = null {
        get => $this->c0_creditcard_color_code;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_color_code', $value);
            $this->c0_creditcard_color_code = $value;
        }
    }

    /**
     * Card Type
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_cc_type_code = null {
        get => $this->c0_creditcard_cc_type_code;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_cc_type_code', $value);
            $this->c0_creditcard_cc_type_code = $value;
        }
    }

    /**
     * Card Number
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_cc_number = null {
        get => $this->c0_creditcard_cc_number;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_cc_number', $value);
            $this->c0_creditcard_cc_number = $value;
        }
    }

    /**
     * Card Expiry Year
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_cc_expiry_year = null {
        get => $this->c0_creditcard_cc_expiry_year;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_cc_expiry_year', $value);
            $this->c0_creditcard_cc_expiry_year = $value;
        }
    }

    /**
     * Card Expiry Month
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_cc_expiry_month = null {
        get => $this->c0_creditcard_cc_expiry_month;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_cc_expiry_month', $value);
            $this->c0_creditcard_cc_expiry_month = $value;
        }
    }

    /**
     * Card CVV
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_cc_cvv = null {
        get => $this->c0_creditcard_cc_cvv;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_cc_cvv', $value);
            $this->c0_creditcard_cc_cvv = $value;
        }
    }

    /**
     * Card Name
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_cc_name = null {
        get => $this->c0_creditcard_cc_name;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_cc_name', $value);
            $this->c0_creditcard_cc_name = $value;
        }
    }

    /**
     * Address Line 1
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_address1 = null {
        get => $this->c0_creditcard_address1;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_address1', $value);
            $this->c0_creditcard_address1 = $value;
        }
    }

    /**
     * Address Line 2
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_address2 = null {
        get => $this->c0_creditcard_address2;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_address2', $value);
            $this->c0_creditcard_address2 = $value;
        }
    }

    /**
     * City
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_city = null {
        get => $this->c0_creditcard_city;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_city', $value);
            $this->c0_creditcard_city = $value;
        }
    }

    /**
     * Province
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_province = null {
        get => $this->c0_creditcard_province;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_province', $value);
            $this->c0_creditcard_province = $value;
        }
    }

    /**
     * Country
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_country = null {
        get => $this->c0_creditcard_country;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_country', $value);
            $this->c0_creditcard_country = $value;
        }
    }

    /**
     * Postal Code
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_creditcard_postal_code = null {
        get => $this->c0_creditcard_postal_code;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_postal_code', $value);
            $this->c0_creditcard_postal_code = $value;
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
    public string|null $c0_creditcard_note_wysiwyg = null {
        get => $this->c0_creditcard_note_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_note_wysiwyg', $value);
            $this->c0_creditcard_note_wysiwyg = $value;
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
    public int|null $c0_creditcard_inactive = 0 {
        get => $this->c0_creditcard_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_inactive', $value);
            $this->c0_creditcard_inactive = $value;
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
    public string|null $c0_creditcard_optimistic_lock = 'now()' {
        get => $this->c0_creditcard_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_optimistic_lock', $value);
            $this->c0_creditcard_optimistic_lock = $value;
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
    public string|null $c0_creditcard_inserted_timestamp = null {
        get => $this->c0_creditcard_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_inserted_timestamp', $value);
            $this->c0_creditcard_inserted_timestamp = $value;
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
    public int|null $c0_creditcard_inserted_user_id = null {
        get => $this->c0_creditcard_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_inserted_user_id', $value);
            $this->c0_creditcard_inserted_user_id = $value;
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
    public string|null $c0_creditcard_updated_timestamp = null {
        get => $this->c0_creditcard_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_updated_timestamp', $value);
            $this->c0_creditcard_updated_timestamp = $value;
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
    public int|null $c0_creditcard_updated_user_id = null {
        get => $this->c0_creditcard_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcard_updated_user_id', $value);
            $this->c0_creditcard_updated_user_id = $value;
        }
    }
}
