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

class EnvironmentVariablesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = EnvironmentVariables::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_envvariable_tenant_id','c0_envvariable_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_envvariable_tenant_id = null {
        get => $this->c0_envvariable_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_tenant_id', $value);
            $this->c0_envvariable_tenant_id = $value;
        }
    }

    /**
     * Environment Variable #
     *
     *
     *
     * {domain{environment_variable_id_sequence}}
     *
     * @var int|null Domain: environment_variable_id_sequence Type: bigserial
     */
    public int|null $c0_envvariable_id = null {
        get => $this->c0_envvariable_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_id', $value);
            $this->c0_envvariable_id = $value;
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
    public string|null $c0_envvariable_code = null {
        get => $this->c0_envvariable_code;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_code', $value);
            $this->c0_envvariable_code = $value;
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
    public string|null $c0_envvariable_name = null {
        get => $this->c0_envvariable_name;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_name', $value);
            $this->c0_envvariable_name = $value;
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
    public int|null $c0_envvariable_c0_vault_id = null {
        get => $this->c0_envvariable_c0_vault_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_c0_vault_id', $value);
            $this->c0_envvariable_c0_vault_id = $value;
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
    public int|null $c0_envvariable_c0_key_id = null {
        get => $this->c0_envvariable_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_c0_key_id', $value);
            $this->c0_envvariable_c0_key_id = $value;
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
    public int|null $c0_envvariable_c0_template_id = null {
        get => $this->c0_envvariable_c0_template_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_c0_template_id', $value);
            $this->c0_envvariable_c0_template_id = $value;
        }
    }

    /**
     * Keywords
     *
     *
     *
     * {domain{keywords_text}}
     *
     * @var string|null Domain: keywords_text Type: text
     */
    public string|null $c0_envvariable_keywords = null {
        get => $this->c0_envvariable_keywords;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_keywords', $value);
            $this->c0_envvariable_keywords = $value;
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
    public string|null $c0_envvariable_color_code = null {
        get => $this->c0_envvariable_color_code;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_color_code', $value);
            $this->c0_envvariable_color_code = $value;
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
    public int|null $c0_envvariable_inactive = 0 {
        get => $this->c0_envvariable_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_inactive', $value);
            $this->c0_envvariable_inactive = $value;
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
    public string|null $c0_envvariable_optimistic_lock = 'now()' {
        get => $this->c0_envvariable_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_optimistic_lock', $value);
            $this->c0_envvariable_optimistic_lock = $value;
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
    public string|null $c0_envvariable_inserted_timestamp = null {
        get => $this->c0_envvariable_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_inserted_timestamp', $value);
            $this->c0_envvariable_inserted_timestamp = $value;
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
    public int|null $c0_envvariable_inserted_user_id = null {
        get => $this->c0_envvariable_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_inserted_user_id', $value);
            $this->c0_envvariable_inserted_user_id = $value;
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
    public string|null $c0_envvariable_updated_timestamp = null {
        get => $this->c0_envvariable_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_updated_timestamp', $value);
            $this->c0_envvariable_updated_timestamp = $value;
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
    public int|null $c0_envvariable_updated_user_id = null {
        get => $this->c0_envvariable_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvariable_updated_user_id', $value);
            $this->c0_envvariable_updated_user_id = $value;
        }
    }
}
