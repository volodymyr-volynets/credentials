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

use Object\Table;

class MFAs extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 MFAs';
    public $name = 'c0_mfas';
    public $pk = ['c0_mfa_tenant_id', 'c0_mfa_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_mfa_';
    public $columns = [
        'c0_mfa_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_mfa_id' => ['name' => 'MFA #', 'domain' => 'mfa_id_sequence'],
        'c0_mfa_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        'c0_mfa_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_mfa_c0_vault_id' => ['name' => 'Vault #', 'domain' => 'vault_id', 'null' => true],
        'c0_mfa_c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id'],
        'c0_mfa_color_code' => ['name' => 'Color Code', 'domain' => 'html_color_code', 'null' => true],
        // TOTP RFC 6238
        'c0_mfa_issuer' => ['name' => 'Issuer', 'domain' => 'encrypted_with_key'],
        'c0_mfa_username' => ['name' => 'Username', 'domain' => 'encrypted_with_key'],
        'c0_mfa_secret' => ['name' => 'Secret', 'domain' => 'encrypted_with_key'],
        'c0_mfa_digits' => ['name' => 'Digits', 'domain' => 'encrypted_with_key'],
        'c0_mfa_period' => ['name' => 'Period', 'domain' => 'encrypted_with_key'],
        // other
        'c0_mfa_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_mfas_pk' => ['type' => 'pk', 'columns' => ['c0_mfa_tenant_id', 'c0_mfa_id']],
        'c0_mfa_code_un' => ['type' => 'unique', 'columns' => ['c0_mfa_tenant_id', 'c0_mfa_code']],
        'c0_mfa_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_mfa_tenant_id', 'c0_mfa_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
        'c0_mfa_c0_vault_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_mfa_tenant_id', 'c0_mfa_c0_vault_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'foreign_columns' => ['c0_vault_tenant_id', 'c0_vault_id']
        ],
    ];
    public $indexes = [];
    public $encryption_details = [
        'profile_id' => 'c0_mfa_c0_key_id',
        'model' => '\Numbers\Credentials\Credentials\Helper\CryptHelper',
    ];

    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_mfa_name' => 'name',
        'c0_mfa_code' => 'name',
        'c0_mfa_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_mfa_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $attributes = [
        'map' => [
            'c0_mfa_tenant_id' => 'wg_attribute_tenant_id',
            'c0_mfa_id' => 'wg_attribute_c0_mfa_id',
        ]
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];

    public $scoped_records = [
        'column_key' => 'c0_mfa_id',
        'column_pk_type' => 'int',
        'column_name' => 'C/0 Secure Note #',
        'access_settings' => [
            'default' => 'Owner-*-Write,Owner-Not_Self-None,Access-*-Admin'
        ]
    ];
}
