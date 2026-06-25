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

class FoldersAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Folders::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_folder_tenant_id','c0_folder_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_folder_tenant_id = null {
        get => $this->c0_folder_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_tenant_id', $value);
            $this->c0_folder_tenant_id = $value;
        }
    }

    /**
     * Folder #
     *
     *
     *
     * {domain{folder_id_sequence}}
     *
     * @var int|null Domain: folder_id_sequence Type: serial
     */
    public int|null $c0_folder_id = null {
        get => $this->c0_folder_id;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_id', $value);
            $this->c0_folder_id = $value;
        }
    }

    /**
     * Parent Folder #
     *
     *
     *
     * {domain{folder_id}}
     *
     * @var int|null Domain: folder_id Type: integer
     */
    public int|null $c0_folder_parent_c0_folder_id = null {
        get => $this->c0_folder_parent_c0_folder_id;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_parent_c0_folder_id', $value);
            $this->c0_folder_parent_c0_folder_id = $value;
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
    public string|null $c0_folder_name = null {
        get => $this->c0_folder_name;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_name', $value);
            $this->c0_folder_name = $value;
        }
    }

    /**
     * Path
     *
     *
     *
     * {domain{folder_path}}
     *
     * @var string|null Domain: folder_path Type: text
     */
    public string|null $c0_folder_path = null {
        get => $this->c0_folder_path;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_path', $value);
            $this->c0_folder_path = $value;
        }
    }

    /**
     * Description
     *
     *
     *
     * {domain{description}}
     *
     * @var string|null Domain: description Type: varchar
     */
    public string|null $c0_folder_description = null {
        get => $this->c0_folder_description;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_description', $value);
            $this->c0_folder_description = $value;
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
    public string|null $c0_folder_icon = null {
        get => $this->c0_folder_icon;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_icon', $value);
            $this->c0_folder_icon = $value;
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
    public int|null $c0_folder_inactive = 0 {
        get => $this->c0_folder_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_inactive', $value);
            $this->c0_folder_inactive = $value;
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
    public string|null $c0_folder_optimistic_lock = 'now()' {
        get => $this->c0_folder_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_optimistic_lock', $value);
            $this->c0_folder_optimistic_lock = $value;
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
    public string|null $c0_folder_inserted_timestamp = null {
        get => $this->c0_folder_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_inserted_timestamp', $value);
            $this->c0_folder_inserted_timestamp = $value;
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
    public int|null $c0_folder_inserted_user_id = null {
        get => $this->c0_folder_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_inserted_user_id', $value);
            $this->c0_folder_inserted_user_id = $value;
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
    public string|null $c0_folder_updated_timestamp = null {
        get => $this->c0_folder_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_updated_timestamp', $value);
            $this->c0_folder_updated_timestamp = $value;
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
    public int|null $c0_folder_updated_user_id = null {
        get => $this->c0_folder_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_folder_updated_user_id', $value);
            $this->c0_folder_updated_user_id = $value;
        }
    }
}
