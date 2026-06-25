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

class IdentityContacts extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'C0';
    public $title = 'C/0 Identity Contacts';
    public $name = 'c0_identity_contacts';
    public $pk = ['c0_idencon_tenant_id', 'c0_idencon_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'c0_idencon_';
    public $columns = [
        'c0_idencon_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'c0_idencon_id' => ['name' => 'Identity Contact #', 'domain' => 'identity_contact_id_sequence'],
        'c0_idencon_code' => ['name' => 'Code', 'domain' => 'group_code', 'null' => true],
        'c0_idencon_name' => ['name' => 'Name', 'domain' => 'name'],
        'c0_idencon_c0_vault_id' => ['name' => 'Vault #', 'domain' => 'vault_id', 'null' => true],
        'c0_idencon_c0_key_id' => ['name' => 'Key #', 'domain' => 'key_id'],
        'c0_idencon_color_code' => ['name' => 'Color Code', 'domain' => 'html_color_code', 'null' => true],
        // identity fields
        'c0_idencon_title' => ['name' => 'Title', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_first_name' => ['name' => 'First Name', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_middle_name' => ['name' => 'Middle Name', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_last_name' => ['name' => 'Last Name', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_username' => ['name' => 'Username', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_company' => ['name' => 'Company', 'domain' => 'encrypted_with_key', 'null' => true],
        // identification fields
        'c0_idencon_sin' => ['name' => 'SIN', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_driver_license' => ['name' => 'Driver License', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_passport' => ['name' => 'Passport', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_health_card' => ['name' => 'Health Card', 'domain' => 'encrypted_with_key', 'null' => true],
        // contact fields
        'c0_idencon_email' => ['name' => 'Email', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_phone' => ['name' => 'Phone', 'domain' => 'encrypted_with_key', 'null' => true],
        // address fields
        'c0_idencon_address1' => ['name' => 'Address Line 1', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_address2' => ['name' => 'Address Line 2', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_city' => ['name' => 'City', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_province' => ['name' => 'Province', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_country' => ['name' => 'Country', 'domain' => 'encrypted_with_key', 'null' => true],
        'c0_idencon_postal_code' => ['name' => 'Postal Code', 'domain' => 'encrypted_with_key', 'null' => true],
        // note
        'c0_idencon_note_wysiwyg' => ['name' => 'Secure Note', 'domain' => 'encrypted_with_key'],
        // other
        'c0_idencon_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'c0_identity_contacts_pk' => ['type' => 'pk', 'columns' => ['c0_idencon_tenant_id', 'c0_idencon_id']],
        'c0_idencon_code_un' => ['type' => 'unique', 'columns' => ['c0_idencon_tenant_id', 'c0_idencon_code']],
        'c0_idencon_c0_key_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_idencon_tenant_id', 'c0_idencon_c0_key_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Keys',
            'foreign_columns' => ['c0_key_tenant_id', 'c0_key_id']
        ],
        'c0_idencon_c0_vault_id_fk' => [
            'type' => 'fk',
            'columns' => ['c0_idencon_tenant_id', 'c0_idencon_c0_vault_id'],
            'foreign_model' => '\Numbers\Credentials\Credentials\Model\Vaults',
            'foreign_columns' => ['c0_vault_tenant_id', 'c0_vault_id']
        ],
    ];
    public $indexes = [
        'c0_identity_contacts_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['c0_idencon_name', 'c0_idencon_code']]
    ];
    public $encryption_details = [
        'profile_id' => 'c0_idencon_c0_key_id',
        'model' => '\Numbers\Credentials\Credentials\Helper\CryptHelper',
    ];

    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'c0_idencon_name' => 'name',
        'c0_idencon_code' => 'name',
        'c0_idencon_inactive' => 'inactive',
    ];
    public $options_active = [
        'c0_idencon_inactive' => 0,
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
            'c0_idencon_tenant_id' => 'wg_attribute_tenant_id',
            'c0_idencon_id' => 'wg_attribute_c0_idencon_id',
        ]
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];

    public $scoped_records = [
        'column_key' => 'c0_idencon_id',
        'column_pk_type' => 'int',
        'column_name' => 'C/0 Identity Contact #',
        'access_settings' => [
            'default' => 'Owner-*-Write,Owner-Not_Self-None,Access-*-Admin'
        ]
    ];
}
