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

class SettingsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Settings::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_setting_tenant_id','c0_setting_module_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_setting_tenant_id = null {
        get => $this->c0_setting_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_tenant_id', $value);
            $this->c0_setting_tenant_id = $value;
        }
    }

    /**
     * Module #
     *
     *
     *
     * {domain{module_id}}
     *
     * @var int|null Domain: module_id Type: integer
     */
    public int|null $c0_setting_module_id = null {
        get => $this->c0_setting_module_id;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_module_id', $value);
            $this->c0_setting_module_id = $value;
        }
    }

    /**
     * Default C/0 Key #
     *
     *
     *
     * {domain{key_id}}
     *
     * @var int|null Domain: key_id Type: integer
     */
    public int|null $c0_setting_default_c0_key_id = null {
        get => $this->c0_setting_default_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_default_c0_key_id', $value);
            $this->c0_setting_default_c0_key_id = $value;
        }
    }

    /**
     * Default C/0 Group #
     *
     *
     *
     * {domain{group_id}}
     *
     * @var int|null Domain: group_id Type: integer
     */
    public int|null $c0_setting_default_c0_group_id = null {
        get => $this->c0_setting_default_c0_group_id;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_default_c0_group_id', $value);
            $this->c0_setting_default_c0_group_id = $value;
        }
    }

    /**
     * Default D/T Catalog Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $c0_setting_default_dt_catalog_code = null {
        get => $this->c0_setting_default_dt_catalog_code;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_default_dt_catalog_code', $value);
            $this->c0_setting_default_dt_catalog_code = $value;
        }
    }

    /**
     * Sequence
     *
     *
     *
     *
     *
     * @var int|null Type: bigserial
     */
    public int|null $c0_setting_sequence = null {
        get => $this->c0_setting_sequence;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_sequence', $value);
            $this->c0_setting_sequence = $value;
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
    public int|null $c0_setting_inactive = 0 {
        get => $this->c0_setting_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_inactive', $value);
            $this->c0_setting_inactive = $value;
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
    public string|null $c0_setting_optimistic_lock = 'now()' {
        get => $this->c0_setting_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_setting_optimistic_lock', $value);
            $this->c0_setting_optimistic_lock = $value;
        }
    }
}
