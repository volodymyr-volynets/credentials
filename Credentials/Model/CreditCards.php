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

class CreditCards extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Credit Cards';
    public $name = 'c0_credit_cards';
    public $pk = ['c0_creditcard_tenant_id', 'c0_creditcard_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_creditcard_';
    public $columns = [
        'c0_creditcard_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_creditcard_id' => ['name' => 'Credit Card #', 'domain' => 'credit_card_id_sequence'],
        'c0_creditcard_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        'c0_creditcard_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_creditcard_c0_vault_id' => ['name' => 'Vault #', 'domain' => 'vault_id', 'null' => true],
        'c0_creditcard_c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id'],
        'c0_creditcard_color_code' => ['name' => 'Color Code', 'domain' => 'html_color_code', 'null' => true],
        // card fields
        'c0_creditcard_cc_type_code' => ['name' => 'Card Type', 'domain' => 'encrypted_with_key'],
        'c0_creditcard_cc_number' => ['name' => 'Card Number', 'domain' => 'encrypted_with_key'],
        'c0_creditcard_cc_expiry_year' => ['name' => 'Card Expiry Year', 'domain' => 'encrypted_with_key'],
        'c0_creditcard_cc_expiry_month' => ['name' => 'Card Expiry Month', 'domain' => 'encrypted_with_key'],
        'c0_creditcard_cc_cvv' => ['name' => 'Card CVV', 'domain' => 'encrypted_with_key'],
        'c0_creditcard_cc_name' => ['name' => 'Card Name', 'domain' => 'encrypted_with_key'],
        // address fields
        'c0_creditcard_address1' => ['name' => 'Address Line 1', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_creditcard_address2' => ['name' => 'Address Line 2', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_creditcard_city' => ['name' => 'City', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_creditcard_province' => ['name' => 'Province', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_creditcard_country' => ['name' => 'Country', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_creditcard_postal_code' => ['name' => 'Postal Code', 'domain' => 'encrypted_with_key', 'null' => true],
        // other
        'c0_creditcard_note_wysiwyg' => ['name' => 'Secure Note', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_creditcard_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_credit_cards_pk' => ['type' => 'pk', 'columns' => ['c0_creditcard_tenant_id', 'c0_creditcard_id']],
        'c0_creditcard_code_un' => ['type' => 'unique', 'columns' => ['c0_creditcard_tenant_id', 'c0_creditcard_code']],
        'c0_creditcard_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_creditcard_tenant_id', 'c0_creditcard_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
        'c0_creditcard_c0_vault_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_creditcard_tenant_id', 'c0_creditcard_c0_vault_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'foreign_columns' => ['c0_vault_tenant_id', 'c0_vault_id']
        ],
    ];
    public $indexes = [
        'c0_credit_cards_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_creditcard_name', 'c0_creditcard_code']]
    ];
    public $encryption_details = [
        'profile_id' => 'c0_creditcard_c0_key_id',
        'model' => '\Numbers\Credentials\Credentials\Helper\CryptHelper',
    ];

    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_creditcard_name' => 'name',
        'c0_creditcard_code' => 'name',
        'c0_creditcard_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_creditcard_inactive' => 0,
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
            'c0_creditcard_tenant_id' => 'wg_attribute_tenant_id',
            'c0_creditcard_id' => 'wg_attribute_c0_creditcard_id',
        ]
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];

    public $scoped_records = [
        'column_key' => 'c0_creditcard_id',
        'column_pk_type' => 'int',
        'column_name' => 'C/0 Secure Note #',
        'access_settings' => [
            'default' => 'Owner-*-Write,Owner-Not_Self-None,Access-*-Admin'
        ]
    ];
}
