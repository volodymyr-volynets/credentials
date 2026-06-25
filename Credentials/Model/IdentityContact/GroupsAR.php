<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\IdentityContact;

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
    public array $object_table_pk = ['c0_idencngrp_tenant_id','c0_idencngrp_c0_idencon_id','c0_idencngrp_c0_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_idencngrp_tenant_id = null {
        get => $this->c0_idencngrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencngrp_tenant_id', $value);
            $this->c0_idencngrp_tenant_id = $value;
        }
    }

    /**
     * Identity Contact #
     *
     *
     *
     * {domain{identity_contact_id}}
     *
     * @var int|null Domain: identity_contact_id Type: bigint
     */
    public int|null $c0_idencngrp_c0_idencon_id = null {
        get => $this->c0_idencngrp_c0_idencon_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencngrp_c0_idencon_id', $value);
            $this->c0_idencngrp_c0_idencon_id = $value;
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
    public int|null $c0_idencngrp_c0_group_id = null {
        get => $this->c0_idencngrp_c0_group_id;
        set {
            $this->setFullPkAndFilledColumn('c0_idencngrp_c0_group_id', $value);
            $this->c0_idencngrp_c0_group_id = $value;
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
    public int|null $c0_idencngrp_inactive = 0 {
        get => $this->c0_idencngrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_idencngrp_inactive', $value);
            $this->c0_idencngrp_inactive = $value;
        }
    }
}
