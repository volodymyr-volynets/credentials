<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\PasswordListing;

use Object\ActiveRecord;

class TypesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Types::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_passlisttype_id'];

    /**
     * Type #
     *
     *
     *
     * {domain{type_id}}
     *
     * @var int|null Domain: type_id Type: smallint
     */
    public int|null $c0_passlisttype_id = null {
        get => $this->c0_passlisttype_id;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_id', $value);
            $this->c0_passlisttype_id = $value;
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
    public string|null $c0_passlisttype_name = null {
        get => $this->c0_passlisttype_name;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_name', $value);
            $this->c0_passlisttype_name = $value;
        }
    }

    /**
     * Icon
     *
     *
     *
     * {domain{icon}}
     *
     * @var string|null Domain: icon Type: varchar
     */
    public string|null $c0_passlisttype_icon = null {
        get => $this->c0_passlisttype_icon;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_icon', $value);
            $this->c0_passlisttype_icon = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $c0_passlisttype_order = 0 {
        get => $this->c0_passlisttype_order;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_order', $value);
            $this->c0_passlisttype_order = $value;
        }
    }

    /**
     * Parent Type #
     *
     *
     *
     * {domain{type_id}}
     *
     * @var int|null Domain: type_id Type: smallint
     */
    public int|null $c0_passlisttype_parent_c0_passlisttype_id = null {
        get => $this->c0_passlisttype_parent_c0_passlisttype_id;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_parent_c0_passlisttype_id', $value);
            $this->c0_passlisttype_parent_c0_passlisttype_id = $value;
        }
    }

    /**
     * Root
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $c0_passlisttype_root = 0 {
        get => $this->c0_passlisttype_root;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_root', $value);
            $this->c0_passlisttype_root = $value;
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
    public int|null $c0_passlisttype_inactive = 0 {
        get => $this->c0_passlisttype_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_passlisttype_inactive', $value);
            $this->c0_passlisttype_inactive = $value;
        }
    }
}
