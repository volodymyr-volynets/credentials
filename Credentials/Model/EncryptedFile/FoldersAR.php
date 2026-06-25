<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\EncryptedFile;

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
    public array $object_table_pk = ['c0_encfilfldr_tenant_id','c0_encfilfldr_c0_encfile_id','c0_encfilfldr_c0_folder_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_encfilfldr_tenant_id = null {
        get => $this->c0_encfilfldr_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfilfldr_tenant_id', $value);
            $this->c0_encfilfldr_tenant_id = $value;
        }
    }

    /**
     * File #
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfilfldr_c0_encfile_id = null {
        get => $this->c0_encfilfldr_c0_encfile_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfilfldr_c0_encfile_id', $value);
            $this->c0_encfilfldr_c0_encfile_id = $value;
        }
    }

    /**
     * Folder #
     *
     *
     *
     * {domain{folder_id}}
     *
     * @var int|null Domain: folder_id Type: integer
     */
    public int|null $c0_encfilfldr_c0_folder_id = null {
        get => $this->c0_encfilfldr_c0_folder_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfilfldr_c0_folder_id', $value);
            $this->c0_encfilfldr_c0_folder_id = $value;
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
    public int|null $c0_encfilfldr_inactive = 0 {
        get => $this->c0_encfilfldr_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_encfilfldr_inactive', $value);
            $this->c0_encfilfldr_inactive = $value;
        }
    }
}
