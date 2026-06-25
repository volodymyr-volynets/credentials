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

class EncryptedFilesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = EncryptedFiles::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['c0_encfile_tenant_id','c0_encfile_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $c0_encfile_tenant_id = null {
        get => $this->c0_encfile_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_tenant_id', $value);
            $this->c0_encfile_tenant_id = $value;
        }
    }

    /**
     * File #
     *
     *
     *
     * {domain{file_id_sequence}}
     *
     * @var int|null Domain: file_id_sequence Type: bigserial
     */
    public int|null $c0_encfile_id = null {
        get => $this->c0_encfile_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_id', $value);
            $this->c0_encfile_id = $value;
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
    public string|null $c0_encfile_code = null {
        get => $this->c0_encfile_code;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_code', $value);
            $this->c0_encfile_code = $value;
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
    public string|null $c0_encfile_name = null {
        get => $this->c0_encfile_name;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_name', $value);
            $this->c0_encfile_name = $value;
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
    public int|null $c0_encfile_c0_vault_id = null {
        get => $this->c0_encfile_c0_vault_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_c0_vault_id', $value);
            $this->c0_encfile_c0_vault_id = $value;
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
    public int|null $c0_encfile_c0_key_id = null {
        get => $this->c0_encfile_c0_key_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_c0_key_id', $value);
            $this->c0_encfile_c0_key_id = $value;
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
    public string|null $c0_encfile_color_code = null {
        get => $this->c0_encfile_color_code;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_color_code', $value);
            $this->c0_encfile_color_code = $value;
        }
    }

    /**
     * File 1
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_1 = null {
        get => $this->c0_encfile_file_id_1;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_1', $value);
            $this->c0_encfile_file_id_1 = $value;
        }
    }

    /**
     * File 2
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_2 = null {
        get => $this->c0_encfile_file_id_2;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_2', $value);
            $this->c0_encfile_file_id_2 = $value;
        }
    }

    /**
     * File 3
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_3 = null {
        get => $this->c0_encfile_file_id_3;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_3', $value);
            $this->c0_encfile_file_id_3 = $value;
        }
    }

    /**
     * File 4
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_4 = null {
        get => $this->c0_encfile_file_id_4;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_4', $value);
            $this->c0_encfile_file_id_4 = $value;
        }
    }

    /**
     * File 5
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_5 = null {
        get => $this->c0_encfile_file_id_5;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_5', $value);
            $this->c0_encfile_file_id_5 = $value;
        }
    }

    /**
     * File 6
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_6 = null {
        get => $this->c0_encfile_file_id_6;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_6', $value);
            $this->c0_encfile_file_id_6 = $value;
        }
    }

    /**
     * File 7
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_7 = null {
        get => $this->c0_encfile_file_id_7;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_7', $value);
            $this->c0_encfile_file_id_7 = $value;
        }
    }

    /**
     * File 8
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_8 = null {
        get => $this->c0_encfile_file_id_8;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_8', $value);
            $this->c0_encfile_file_id_8 = $value;
        }
    }

    /**
     * File 9
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_9 = null {
        get => $this->c0_encfile_file_id_9;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_9', $value);
            $this->c0_encfile_file_id_9 = $value;
        }
    }

    /**
     * File 10
     *
     *
     *
     * {domain{file_id}}
     *
     * @var int|null Domain: file_id Type: bigint
     */
    public int|null $c0_encfile_file_id_10 = null {
        get => $this->c0_encfile_file_id_10;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_file_id_10', $value);
            $this->c0_encfile_file_id_10 = $value;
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
    public string|null $c0_encfile_note_wysiwyg = null {
        get => $this->c0_encfile_note_wysiwyg;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_note_wysiwyg', $value);
            $this->c0_encfile_note_wysiwyg = $value;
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
    public int|null $c0_encfile_inactive = 0 {
        get => $this->c0_encfile_inactive;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_inactive', $value);
            $this->c0_encfile_inactive = $value;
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
    public string|null $c0_encfile_optimistic_lock = 'now()' {
        get => $this->c0_encfile_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_optimistic_lock', $value);
            $this->c0_encfile_optimistic_lock = $value;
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
    public string|null $c0_encfile_inserted_timestamp = null {
        get => $this->c0_encfile_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_inserted_timestamp', $value);
            $this->c0_encfile_inserted_timestamp = $value;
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
    public int|null $c0_encfile_inserted_user_id = null {
        get => $this->c0_encfile_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_inserted_user_id', $value);
            $this->c0_encfile_inserted_user_id = $value;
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
    public string|null $c0_encfile_updated_timestamp = null {
        get => $this->c0_encfile_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_updated_timestamp', $value);
            $this->c0_encfile_updated_timestamp = $value;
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
    public int|null $c0_encfile_updated_user_id = null {
        get => $this->c0_encfile_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('c0_encfile_updated_user_id', $value);
            $this->c0_encfile_updated_user_id = $value;
        }
    }
}
