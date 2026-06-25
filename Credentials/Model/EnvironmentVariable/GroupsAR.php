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

class GroupsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Groups::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_envvargrp_tenant_id','c0_envvargrp_c0_envvariable_id','c0_envvargrp_c0_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_envvargrp_tenant_id = null {
        get => $this->c0_envvargrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvargrp_tenant_id', $value);
            $this->c0_envvargrp_tenant_id = $value;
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
    public int|null $c0_envvargrp_c0_envvariable_id = null {
        get => $this->c0_envvargrp_c0_envvariable_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvargrp_c0_envvariable_id', $value);
            $this->c0_envvargrp_c0_envvariable_id = $value;
        }
    }

    /**
     * Group #
     *
     *
     *
     * {domain{group_id}}
     *
     * @var int|null Domain: group_id Type: integer
     */
    public int|null $c0_envvargrp_c0_group_id = null {
        get => $this->c0_envvargrp_c0_group_id;
        set {
            $this->setFullPkAndFilledColumn('c0_envvargrp_c0_group_id', $value);
            $this->c0_envvargrp_c0_group_id = $value;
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
    public int|null $c0_envvargrp_inactive = 0 {
        get => $this->c0_envvargrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_envvargrp_inactive', $value);
            $this->c0_envvargrp_inactive = $value;
        }
    }
}
