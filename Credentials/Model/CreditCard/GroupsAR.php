<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\CreditCard;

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
    public array $object_table_pk = ['c0_creditcdgrp_tenant_id','c0_creditcdgrp_c0_creditcard_id','c0_creditcdgrp_c0_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_creditcdgrp_tenant_id = null {
        get => $this->c0_creditcdgrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcdgrp_tenant_id', $value);
            $this->c0_creditcdgrp_tenant_id = $value;
        }
    }

    /**
     * Credit Card #
     *
     *
     *
     * {domain{credit_card_id}}
     *
     * @var int|null Domain: credit_card_id Type: bigint
     */
    public int|null $c0_creditcdgrp_c0_creditcard_id = null {
        get => $this->c0_creditcdgrp_c0_creditcard_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcdgrp_c0_creditcard_id', $value);
            $this->c0_creditcdgrp_c0_creditcard_id = $value;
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
    public int|null $c0_creditcdgrp_c0_group_id = null {
        get => $this->c0_creditcdgrp_c0_group_id;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcdgrp_c0_group_id', $value);
            $this->c0_creditcdgrp_c0_group_id = $value;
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
    public int|null $c0_creditcdgrp_inactive = 0 {
        get => $this->c0_creditcdgrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_creditcdgrp_inactive', $value);
            $this->c0_creditcdgrp_inactive = $value;
        }
    }
}
