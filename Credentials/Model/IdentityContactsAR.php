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

class IdentityContactsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = IdentityContacts::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_idencon_tenant_id','c0_idencon_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_idencon_tenant_id = null {
        get => $this->c0_idencon_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_tenant_id', $value);
            $this->c0_idencon_tenant_id = $value;
        }
    }

    /**
     * Identity Contact #
     *
     *
     *
     * {domain{identity_contact_id_sequence}}
     *
     * @var int|null Domain: identity_contact_id_sequence Type: bigserial
     */
    public int|null $c0_idencon_id = null {
        get => $this->c0_idencon_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_id', $value);
            $this->c0_idencon_id = $value;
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
    public string|null $c0_idencon_code = null {
        get => $this->c0_idencon_code;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_code', $value);
            $this->c0_idencon_code = $value;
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
    public string|null $c0_idencon_name = null {
        get => $this->c0_idencon_name;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_name', $value);
            $this->c0_idencon_name = $value;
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
    public int|null $c0_idencon_c0_vault_id = null {
        get => $this->c0_idencon_c0_vault_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_c0_vault_id', $value);
            $this->c0_idencon_c0_vault_id = $value;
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
    public int|null $c0_idencon_c0_key_id = null {
        get => $this->c0_idencon_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_c0_key_id', $value);
            $this->c0_idencon_c0_key_id = $value;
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
    public string|null $c0_idencon_color_code = null {
        get => $this->c0_idencon_color_code;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_color_code', $value);
            $this->c0_idencon_color_code = $value;
        }
    }

    /**
     * Title
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_title = null {
        get => $this->c0_idencon_title;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_title', $value);
            $this->c0_idencon_title = $value;
        }
    }

    /**
     * First Name
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_first_name = null {
        get => $this->c0_idencon_first_name;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_first_name', $value);
            $this->c0_idencon_first_name = $value;
        }
    }

    /**
     * Middle Name
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_middle_name = null {
        get => $this->c0_idencon_middle_name;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_middle_name', $value);
            $this->c0_idencon_middle_name = $value;
        }
    }

    /**
     * Last Name
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_last_name = null {
        get => $this->c0_idencon_last_name;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_last_name', $value);
            $this->c0_idencon_last_name = $value;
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
    public string|null $c0_idencon_username = null {
        get => $this->c0_idencon_username;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_username', $value);
            $this->c0_idencon_username = $value;
        }
    }

    /**
     * Company
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_company = null {
        get => $this->c0_idencon_company;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_company', $value);
            $this->c0_idencon_company = $value;
        }
    }

    /**
     * SIN
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_sin = null {
        get => $this->c0_idencon_sin;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_sin', $value);
            $this->c0_idencon_sin = $value;
        }
    }

    /**
     * Driver License
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_driver_license = null {
        get => $this->c0_idencon_driver_license;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_driver_license', $value);
            $this->c0_idencon_driver_license = $value;
        }
    }

    /**
     * Passport
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_passport = null {
        get => $this->c0_idencon_passport;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_passport', $value);
            $this->c0_idencon_passport = $value;
        }
    }

    /**
     * Health Card
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_health_card = null {
        get => $this->c0_idencon_health_card;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_health_card', $value);
            $this->c0_idencon_health_card = $value;
        }
    }

    /**
     * Email
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_email = null {
        get => $this->c0_idencon_email;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_email', $value);
            $this->c0_idencon_email = $value;
        }
    }

    /**
     * Phone
     *
     *
     *
     * {domain{encrypted_with_key}}
     *
     * @var string|null Domain: encrypted_with_key Type: bytea
     */
    public string|null $c0_idencon_phone = null {
        get => $this->c0_idencon_phone;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_phone', $value);
            $this->c0_idencon_phone = $value;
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
    public string|null $c0_idencon_address1 = null {
        get => $this->c0_idencon_address1;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_address1', $value);
            $this->c0_idencon_address1 = $value;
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
    public string|null $c0_idencon_address2 = null {
        get => $this->c0_idencon_address2;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_address2', $value);
            $this->c0_idencon_address2 = $value;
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
    public string|null $c0_idencon_city = null {
        get => $this->c0_idencon_city;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_city', $value);
            $this->c0_idencon_city = $value;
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
    public string|null $c0_idencon_province = null {
        get => $this->c0_idencon_province;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_province', $value);
            $this->c0_idencon_province = $value;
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
    public string|null $c0_idencon_country = null {
        get => $this->c0_idencon_country;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_country', $value);
            $this->c0_idencon_country = $value;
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
    public string|null $c0_idencon_postal_code = null {
        get => $this->c0_idencon_postal_code;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_postal_code', $value);
            $this->c0_idencon_postal_code = $value;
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
    public string|null $c0_idencon_note_wysiwyg = null {
        get => $this->c0_idencon_note_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_note_wysiwyg', $value);
            $this->c0_idencon_note_wysiwyg = $value;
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
    public int|null $c0_idencon_inactive = 0 {
        get => $this->c0_idencon_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_inactive', $value);
            $this->c0_idencon_inactive = $value;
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
    public string|null $c0_idencon_optimistic_lock = 'now()' {
        get => $this->c0_idencon_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_optimistic_lock', $value);
            $this->c0_idencon_optimistic_lock = $value;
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
    public string|null $c0_idencon_inserted_timestamp = null {
        get => $this->c0_idencon_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_inserted_timestamp', $value);
            $this->c0_idencon_inserted_timestamp = $value;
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
    public int|null $c0_idencon_inserted_user_id = null {
        get => $this->c0_idencon_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_inserted_user_id', $value);
            $this->c0_idencon_inserted_user_id = $value;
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
    public string|null $c0_idencon_updated_timestamp = null {
        get => $this->c0_idencon_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_updated_timestamp', $value);
            $this->c0_idencon_updated_timestamp = $value;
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
    public int|null $c0_idencon_updated_user_id = null {
        get => $this->c0_idencon_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencon_updated_user_id', $value);
            $this->c0_idencon_updated_user_id = $value;
        }
    }
}
