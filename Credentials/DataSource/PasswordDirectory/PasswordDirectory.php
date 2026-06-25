<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\DataSource\PasswordDirectory;

use Object\DataSource;
use Helper\Tree;
use Numbers\Frontend\HTML\Renderers\Common\Helper\Colors;
use Numbers\Credentials\Credentials\Model\Bookmarks;
use Numbers\Credentials\Credentials\Model\Folders;
use Numbers\Credentials\Credentials\Model\Groups;
use Numbers\Credentials\Credentials\Model\Passwords;
use Numbers\Credentials\Credentials\Model\EnvironmentVariables;
use Numbers\Credentials\Credentials\Model\Vaults;
use Numbers\Users\Users\Model\Users;
use Numbers\Credentials\Credentials\Model\KeyPairs;
use Numbers\Credentials\Credentials\Model\SecureNotes;
use Numbers\Credentials\Credentials\Model\IdentityContacts;
use Numbers\Credentials\Credentials\Model\MFAs;
use Numbers\Credentials\Credentials\Model\CreditCards;
use Numbers\Credentials\Credentials\Model\EncryptedFiles;
use Numbers\Credentials\Credentials\Model\PasswordListing\Types;

class PasswordDirectory extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['id'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row;
    public $single_value;
    public $options_map = [
        'type' => 'type',
        'id' => 'id',
        'name' => 'name',
        'icon' => 'icon',
        'favicon' => 'favicon',
        'avatar' => 'avatar',
        'parent' => 'parent',
        'root' => 'root',
        'reference' => 'reference',
        'edit_url' => 'edit_url',
        'inactive' => 'inactive',
    ];
    public $options_active = [
        'inactive' => 0,
    ];
    public $column_prefix;

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $primary_model = '\Numbers\Credentials\Credentials\Model\PasswordListing\Types';
    public $parameters = [
        'only_type' => ['name' => 'Only Type', 'domain' => 'code'],
        'only_parent' => ['name' => 'Only Parent', 'domain' => 'big_id'],
        'only_vault' => ['name' => 'Only Vault', 'domain' => 'big_id'],
    ];

    public function query($parameters, $options = [])
    {
        $type = $parameters['only_type'] ?? 'all';
        $only_parent = $parameters['only_parent'] ?? null;
        $only_vault = $parameters['only_vault'] ?? null;
        // columns
        $this->query->columns([
            'type' => "'dir_type'",
            'id' => "concat_ws('-', 'dir_type', a.c0_passlisttype_id)",
            'name' => 'a.c0_passlisttype_name',
            'groups' => 'null',
            'vault' => 'null',
            'owner' => 'null',
            'created' => 'null',
            'updated' => 'null',
            'icon' => 'a.c0_passlisttype_icon',
            'favicon' => 'null',
            'avatar' => 'null',
            'parent' => "concat_ws('-', 'dir_type', a.c0_passlisttype_parent_c0_passlisttype_id)",
            'root' => 'a.c0_passlisttype_root',
            'reference' => '0',
            'order2' => 10000,
            'inactive' => 'a.c0_passlisttype_inactive',
        ]);
        $this->query->where('AND', ['a.c0_passlisttype_inactive', '=', 0]);
        if ($type == 'dir_type' && !empty($only_parent)) {
            $this->query->where('AND', ['a.c0_passlisttype_parent_c0_passlisttype_id', '=', $only_parent]);
            $this->query->orderby(['name' => SORT_ASC]);
        }
        if ($type != 'all' && $type != 'dir_type') {
            $this->query->where('AND', 'false');
        }
        if ($type == 'password_folder' || $type == 'password_folder_folder' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Folders::queryBuilderStatic(['alias' => 'b'])->select();
                $query2->columns([
                    'type' => "'password_folder'",
                    'id' => "concat_ws('-', 'password_folder_folder', b.c0_folder_id)",
                    'name' => 'b.c0_folder_name',
                    'groups' => 'null',
                    'vault' => 'null',
                    'owner' => "concat_ws('-', 'owner', b.c0_folder_inserted_user_id, bo.um_user_name)",
                    'created' => 'b.c0_folder_inserted_timestamp',
                    'updated' => 'b.c0_folder_updated_timestamp',
                    'icon' => "'fa-regular fa-folder'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "CASE WHEN b.c0_folder_parent_c0_folder_id IS NULL THEN 'dir_type-32000' ELSE concat_ws('-', 'password_folder_folder', b.c0_folder_parent_c0_folder_id) END", // a must
                    'root' => 0,
                    'reference' => 'b.c0_folder_id',
                    'order2' => 11000,
                    'inactive' => 'b.c0_folder_inactive',
                ]);
                $query2->join('INNER', new Users(), 'bo', 'ON', [
                    ['AND', ['b.c0_folder_inserted_user_id', '=', 'bo.um_user_id', true], false],
                ]);
                if ($type == 'password_folder' && !empty($only_parent)) {
                    $query2->where('AND', ['b.c0_folder_parent_c0_folder_id', 'IS', null]);
                }
                if ($type == 'password_folder_folder' && !empty($only_parent)) {
                    $query2->where('AND', ['b.c0_folder_parent_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // bookmarks in folders
        if ($type == 'password_folder_bookmark' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Bookmarks::queryBuilderStatic(['alias' => 'b1'])->select();
                $query2->columns([
                    'type' => "'password_folder_bookmark'",
                    'id' => "concat_ws('-', 'bookmark_one', b1.c0_bookmark_id, b1f.c0_bkmarkfldr_c0_folder_id)",
                    'name' => 'b1.c0_bookmark_name',
                    'groups' => 'b1grp.groups',
                    'vault' => "concat_ws('-', 'vault', b1.c0_bookmark_c0_vault_id, b1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', b1.c0_bookmark_inserted_user_id, b1o.um_user_name)",
                    'created' => 'b1.c0_bookmark_inserted_timestamp',
                    'updated' => 'b1.c0_bookmark_updated_timestamp',
                    'icon' => "'fa-regular fa-bookmark'",
                    'favicon' => 'b1.c0_bookmark_url_icon',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', b1f.c0_bkmarkfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'b1.c0_bookmark_id',
                    'order2' => 11000,
                    'inactive' => 'b1.c0_bookmark_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\Bookmark\Folders(), 'b1f', 'ON', [
                    ['AND', ['b1.c0_bookmark_id', '=', 'b1f.c0_bkmarkfldr_c0_bookmark_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'b1v', 'ON', [
                    ['AND', ['b1.c0_bookmark_c0_vault_id', '=', 'b1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'b1o', 'ON', [
                    ['AND', ['b1.c0_bookmark_inserted_user_id', '=', 'b1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\Bookmark\Groups::queryBuilderStatic(['alias' => 'b1g'])->select();
                    $query->columns([
                        'b1g.c0_bkmarkgrp_c0_bookmark_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', b1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'b1n', 'ON', [
                        ['AND', ['b1g.c0_bkmarkgrp_c0_group_id', '=', 'b1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['b1g.c0_bkmarkgrp_c0_bookmark_id']);
                }, 'b1grp', 'ON', [
                    ['AND', ['b1.c0_bookmark_id', '=', 'b1grp.c0_bkmarkgrp_c0_bookmark_id', true], false]
                ]);
                if ($type == 'password_folder_bookmark' && !empty($only_parent)) {
                    $query2->where('AND', ['b1f.c0_bkmarkfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_bookmark') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // bookmarks standalone
        if ($type == 'bookmark_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Bookmarks::queryBuilderStatic(['alias' => 'c1'])->select();
                $query2->columns([
                    'type' => "'bookmark_standalone'",
                    'id' => "concat_ws('-', 'bookmark_one', c1.c0_bookmark_id)",
                    'name' => 'c1.c0_bookmark_name',
                    'groups' => 'c1grp.groups',
                    'vault' => "concat_ws('-', 'vault', c1.c0_bookmark_c0_vault_id, c1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', c1.c0_bookmark_inserted_user_id, c1o.um_user_name)",
                    'created' => 'c1.c0_bookmark_inserted_timestamp',
                    'updated' => 'c1.c0_bookmark_updated_timestamp',
                    'icon' => "'fa-regular fa-bookmark'",
                    'favicon' => 'c1.c0_bookmark_url_icon',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-7000')", // a must
                    'root' => 0,
                    'reference' => 'c1.c0_bookmark_id',
                    'order2' => 12000,
                    'inactive' => 'c1.c0_bookmark_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'c1v', 'ON', [
                    ['AND', ['c1.c0_bookmark_c0_vault_id', '=', 'c1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'c1o', 'ON', [
                    ['AND', ['c1.c0_bookmark_inserted_user_id', '=', 'c1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\Bookmark\Groups::queryBuilderStatic(['alias' => 'c1g'])->select();
                    $query->columns([
                        'c1g.c0_bkmarkgrp_c0_bookmark_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', c1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'c1n', 'ON', [
                        ['AND', ['c1g.c0_bkmarkgrp_c0_group_id', '=', 'c1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['c1g.c0_bkmarkgrp_c0_bookmark_id']);
                }, 'c1grp', 'ON', [
                    ['AND', ['c1.c0_bookmark_id', '=', 'c1grp.c0_bkmarkgrp_c0_bookmark_id', true], false]
                ]);
                if ($type == 'bookmark_standalone' && !empty($only_parent)) {
                    //$query2->where('AND', ['c1.c0_bookmark_id', '=', $only_parent]);
                }
                if ($type == 'bookmark_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['c1.c0_bookmark_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'bookmark_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // bookmarks one
        if ($type == 'bookmark_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Bookmarks::queryBuilderStatic(['alias' => 'c2'])->select();
                $query2->columns([
                    'type' => "'bookmark_one'",
                    'id' => "concat_ws('-', 'bookmark_one', c2.c0_bookmark_id)",
                    'name' => 'c2.c0_bookmark_name',
                    'groups' => 'c2grp.groups',
                    'vault' => "concat_ws('-', 'vault', c2.c0_bookmark_c0_vault_id, c2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', c2.c0_bookmark_inserted_user_id, c2o.um_user_name)",
                    'created' => 'c2.c0_bookmark_inserted_timestamp',
                    'updated' => 'c2.c0_bookmark_updated_timestamp',
                    'icon' => "'fa-regular fa-bookmark'",
                    'favicon' => 'c2.c0_bookmark_url_icon',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-7000')", // a must
                    'root' => 0,
                    'reference' => 'c2.c0_bookmark_id',
                    'order2' => 12000,
                    'inactive' => 'c2.c0_bookmark_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'c2v', 'ON', [
                    ['AND', ['c2.c0_bookmark_c0_vault_id', '=', 'c2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'c2o', 'ON', [
                    ['AND', ['c2.c0_bookmark_inserted_user_id', '=', 'c2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\Bookmark\Groups::queryBuilderStatic(['alias' => 'c2g'])->select();
                    $query->columns([
                        'c2g.c0_bkmarkgrp_c0_bookmark_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', c2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'c2n', 'ON', [
                        ['AND', ['c2g.c0_bkmarkgrp_c0_group_id', '=', 'c2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['c2g.c0_bkmarkgrp_c0_bookmark_id']);
                }, 'c2grp', 'ON', [
                    ['AND', ['c2.c0_bookmark_id', '=', 'c2grp.c0_bkmarkgrp_c0_bookmark_id', true], false]
                ]);
                if ($type == 'bookmark_one' && !empty($only_parent)) {
                    $query2->where('AND', ['c2.c0_bookmark_id', '=', $only_parent]);
                }
                if ($type == 'bookmark_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // passwords in folders
        if ($type == 'password_folder_password' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Passwords::queryBuilderStatic(['alias' => 'd1'])->select();
                $query2->columns([
                    'type' => "'password_folder_password'",
                    'id' => "concat_ws('-', 'password_one', d1.c0_password_id, d1f.c0_passfldr_c0_folder_id)",
                    'name' => 'd1.c0_password_name',
                    'groups' => 'd1grp.groups',
                    'vault' => "concat_ws('-', 'vault', d1.c0_password_c0_vault_id, d1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', d1.c0_password_inserted_user_id, d1o.um_user_name)",
                    'created' => 'd1.c0_password_inserted_timestamp',
                    'updated' => 'd1.c0_password_updated_timestamp',
                    'icon' => "'fa-solid fa-asterisk'",
                    'favicon' => 'd1.c0_password_url_icon',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', d1f.c0_passfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'd1.c0_password_id',
                    'order2' => 11000,
                    'inactive' => 'd1.c0_password_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\Password\Folders(), 'd1f', 'ON', [
                    ['AND', ['d1.c0_password_id', '=', 'd1f.c0_passfldr_c0_password_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'd1v', 'ON', [
                    ['AND', ['d1.c0_password_c0_vault_id', '=', 'd1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'd1o', 'ON', [
                    ['AND', ['d1.c0_password_inserted_user_id', '=', 'd1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\Password\Groups::queryBuilderStatic(['alias' => 'd1g'])->select();
                    $query->columns([
                        'd1g.c0_passgrp_c0_password_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', d1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'd1n', 'ON', [
                        ['AND', ['d1g.c0_passgrp_c0_group_id', '=', 'd1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['d1g.c0_passgrp_c0_password_id']);
                }, 'd1grp', 'ON', [
                    ['AND', ['d1.c0_password_id', '=', 'd1grp.c0_passgrp_c0_password_id', true], false]
                ]);
                if ($type == 'password_folder_password' && !empty($only_parent)) {
                    $query2->where('AND', ['d1f.c0_passfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_password') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // passwords standalone
        if ($type == 'password_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Passwords::queryBuilderStatic(['alias' => 'e1'])->select();
                $query2->columns([
                    'type' => "'password_standalone'",
                    'id' => "concat_ws('-', 'password_one', e1.c0_password_id)",
                    'name' => 'e1.c0_password_name',
                    'groups' => 'e1grp.groups',
                    'vault' => "concat_ws('-', 'vault', e1.c0_password_c0_vault_id, e1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', e1.c0_password_inserted_user_id, e1o.um_user_name)",
                    'created' => 'e1.c0_password_inserted_timestamp',
                    'updated' => 'e1.c0_password_updated_timestamp',
                    'icon' => "'fa-solid fa-asterisk'",
                    'favicon' => 'e1.c0_password_url_icon',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-2000')", // a must
                    'root' => 0,
                    'reference' => 'e1.c0_password_id',
                    'order2' => 12000,
                    'inactive' => 'e1.c0_password_inactive',
                ]);
                $query2->join('INNER', new Users(), 'e1o', 'ON', [
                    ['AND', ['e1.c0_password_inserted_user_id', '=', 'e1o.um_user_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'e1v', 'ON', [
                    ['AND', ['e1.c0_password_c0_vault_id', '=', 'e1v.c0_vault_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\Password\Groups::queryBuilderStatic(['alias' => 'e1g'])->select();
                    $query->columns([
                        'e1g.c0_passgrp_c0_password_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', e1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'e1n', 'ON', [
                        ['AND', ['e1g.c0_passgrp_c0_group_id', '=', 'e1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['e1g.c0_passgrp_c0_password_id']);
                }, 'e1grp', 'ON', [
                    ['AND', ['e1.c0_password_id', '=', 'e1grp.c0_passgrp_c0_password_id', true], false]
                ]);
                if ($type == 'password_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'password_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['e1.c0_password_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'password_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // passwords one
        if ($type == 'password_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Passwords::queryBuilderStatic(['alias' => 'e2'])->select();
                $query2->columns([
                    'type' => "'password_one'",
                    'id' => "concat_ws('-', 'password_one', e2.c0_password_id)",
                    'name' => 'e2.c0_password_name',
                    'groups' => 'e2grp.groups',
                    'vault' => "concat_ws('-', 'vault', e2.c0_password_c0_vault_id, e2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', e2.c0_password_inserted_user_id, e2o.um_user_name)",
                    'created' => 'e2.c0_password_inserted_timestamp',
                    'updated' => 'e2.c0_password_updated_timestamp',
                    'icon' => "'fa-solid fa-asterisk'",
                    'favicon' => 'e2.c0_password_url_icon',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-2000')", // a must
                    'root' => 0,
                    'reference' => 'e2.c0_password_id',
                    'order2' => 12000,
                    'inactive' => 'e2.c0_password_inactive',
                ]);
                $query2->join('INNER', new Users(), 'e2o', 'ON', [
                    ['AND', ['e2.c0_password_inserted_user_id', '=', 'e2o.um_user_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'e2v', 'ON', [
                    ['AND', ['e2.c0_password_c0_vault_id', '=', 'e2v.c0_vault_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\Password\Groups::queryBuilderStatic(['alias' => 'e2g'])->select();
                    $query->columns([
                        'e2g.c0_passgrp_c0_password_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', e2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'e2n', 'ON', [
                        ['AND', ['e2g.c0_passgrp_c0_group_id', '=', 'e2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['e2g.c0_passgrp_c0_password_id']);
                }, 'e2grp', 'ON', [
                    ['AND', ['e2.c0_password_id', '=', 'e2grp.c0_passgrp_c0_password_id', true], false]
                ]);
                if ($type == 'password_one' && !empty($only_parent)) {
                    $query2->where('AND', ['e2.c0_password_id', '=', $only_parent]);
                }
                if ($type == 'password_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // env variables in folders
        if ($type == 'password_folder_envvars' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  EnvironmentVariables::queryBuilderStatic(['alias' => 'f1'])->select();
                $query2->columns([
                    'type' => "'password_folder_envvars'",
                    'id' => "concat_ws('-', 'envvars_one', f1.c0_envvariable_id, f1f.c0_envvarfldr_c0_folder_id)",
                    'name' => 'f1.c0_envvariable_name',
                    'groups' => 'f1grp.groups',
                    'vault' => "concat_ws('-', 'vault', f1.c0_envvariable_c0_vault_id, f1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', f1.c0_envvariable_inserted_user_id, f1o.um_user_name)",
                    'created' => 'f1.c0_envvariable_inserted_timestamp',
                    'updated' => 'f1.c0_envvariable_updated_timestamp',
                    'icon' => "'fa-brands fa-font-awesome-flag'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', f1f.c0_envvarfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'f1.c0_envvariable_id',
                    'order2' => 11000,
                    'inactive' => 'f1.c0_envvariable_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\EnvironmentVariable\Folders(), 'f1f', 'ON', [
                    ['AND', ['f1.c0_envvariable_id', '=', 'f1f.c0_envvarfldr_c0_envvariable_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'f1v', 'ON', [
                    ['AND', ['f1.c0_envvariable_c0_vault_id', '=', 'f1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'f1o', 'ON', [
                    ['AND', ['f1.c0_envvariable_inserted_user_id', '=', 'f1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\EnvironmentVariable\Groups::queryBuilderStatic(['alias' => 'f1g'])->select();
                    $query->columns([
                        'f1g.c0_envvargrp_c0_envvariable_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', f1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'f1n', 'ON', [
                        ['AND', ['f1g.c0_envvargrp_c0_group_id', '=', 'f1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['f1g.c0_envvargrp_c0_envvariable_id']);
                }, 'f1grp', 'ON', [
                    ['AND', ['f1.c0_envvariable_id', '=', 'f1grp.c0_envvargrp_c0_envvariable_id', true], false]
                ]);
                if ($type == 'password_folder_envvars' && !empty($only_parent)) {
                    $query2->where('AND', ['f1f.c0_envvarfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_envvars') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // env variables standalone
        if ($type == 'envvars_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 = EnvironmentVariables::queryBuilderStatic(['alias' => 'f2'])->select();
                $query2->columns([
                    'type' => "'envvars_standalone'",
                    'id' => "concat_ws('-', 'envvars_one', f2.c0_envvariable_id)",
                    'name' => 'f2.c0_envvariable_name',
                    'groups' => 'f2grp.groups',
                    'vault' => "concat_ws('-', 'vault', f2.c0_envvariable_c0_vault_id, f2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', f2.c0_envvariable_inserted_user_id, f2o.um_user_name)",
                    'created' => 'f2.c0_envvariable_inserted_timestamp',
                    'updated' => 'f2.c0_envvariable_updated_timestamp',
                    'icon' => "'fa-brands fa-font-awesome-flag'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-5000')", // a must
                    'root' => 0,
                    'reference' => 'f2.c0_envvariable_id',
                    'order2' => 11000,
                    'inactive' => 'f2.c0_envvariable_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'f2v', 'ON', [
                    ['AND', ['f2.c0_envvariable_c0_vault_id', '=', 'f2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'f2o', 'ON', [
                    ['AND', ['f2.c0_envvariable_inserted_user_id', '=', 'f2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\EnvironmentVariable\Groups::queryBuilderStatic(['alias' => 'f2g'])->select();
                    $query->columns([
                        'f2g.c0_envvargrp_c0_envvariable_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', f2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'f2n', 'ON', [
                        ['AND', ['f2g.c0_envvargrp_c0_group_id', '=', 'f2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['f2g.c0_envvargrp_c0_envvariable_id']);
                }, 'f2grp', 'ON', [
                    ['AND', ['f2.c0_envvariable_id', '=', 'f2grp.c0_envvargrp_c0_envvariable_id', true], false]
                ]);
                if ($type == 'envvars_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'envvars_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['f2.c0_envvariable_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'envvars_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // env variables one
        if ($type == 'envvars_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  EnvironmentVariables::queryBuilderStatic(['alias' => 'f3'])->select();
                $query2->columns([
                    'type' => "'envvars_one'",
                    'id' => "concat_ws('-', 'envvars_one', f3.c0_envvariable_id)",
                    'name' => 'f3.c0_envvariable_name',
                    'groups' => 'f3grp.groups',
                    'vault' => "concat_ws('-', 'vault', f3.c0_envvariable_c0_vault_id, f3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', f3.c0_envvariable_inserted_user_id, f3o.um_user_name)",
                    'created' => 'f3.c0_envvariable_inserted_timestamp',
                    'updated' => 'f3.c0_envvariable_updated_timestamp',
                    'icon' => "'fa-brands fa-font-awesome-flag'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'f3.c0_envvariable_id',
                    'order2' => 11000,
                    'inactive' => 'f3.c0_envvariable_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'f3v', 'ON', [
                    ['AND', ['f3.c0_envvariable_c0_vault_id', '=', 'f3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'f3o', 'ON', [
                    ['AND', ['f3.c0_envvariable_inserted_user_id', '=', 'f3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\EnvironmentVariable\Groups::queryBuilderStatic(['alias' => 'f3g'])->select();
                    $query->columns([
                        'f3g.c0_envvargrp_c0_envvariable_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', f3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'f3n', 'ON', [
                        ['AND', ['f3g.c0_envvargrp_c0_group_id', '=', 'f3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['f3g.c0_envvargrp_c0_envvariable_id']);
                }, 'f3grp', 'ON', [
                    ['AND', ['f3.c0_envvariable_id', '=', 'f3grp.c0_envvargrp_c0_envvariable_id', true], false]
                ]);
                if ($type == 'envvars_one' && !empty($only_parent)) {
                    $query2->where('AND', ['f3.c0_envvariable_id', '=', $only_parent]);
                }
                if ($type == 'envvars_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // key pairs in folders
        if ($type == 'password_folder_keypairs' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  KeyPairs::queryBuilderStatic(['alias' => 'h1'])->select();
                $query2->columns([
                    'type' => "'password_folder_keypairs'",
                    'id' => "concat_ws('-', 'keypairs_one', h1.c0_keypair_id, h1f.c0_keyprfldr_c0_folder_id)",
                    'name' => 'h1.c0_keypair_name',
                    'groups' => 'h1grp.groups',
                    'vault' => "concat_ws('-', 'vault', h1.c0_keypair_c0_vault_id, h1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', h1.c0_keypair_inserted_user_id, h1o.um_user_name)",
                    'created' => 'h1.c0_keypair_inserted_timestamp',
                    'updated' => 'h1.c0_keypair_updated_timestamp',
                    'icon' => "'fa-solid fa-wrench'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', h1f.c0_keyprfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'h1.c0_keypair_id',
                    'order2' => 11000,
                    'inactive' => 'h1.c0_keypair_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\KeyPair\Folders(), 'h1f', 'ON', [
                    ['AND', ['h1.c0_keypair_id', '=', 'h1f.c0_keyprfldr_c0_keypair_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'h1v', 'ON', [
                    ['AND', ['h1.c0_keypair_c0_vault_id', '=', 'h1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'h1o', 'ON', [
                    ['AND', ['h1.c0_keypair_inserted_user_id', '=', 'h1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\KeyPair\Groups::queryBuilderStatic(['alias' => 'h1g'])->select();
                    $query->columns([
                        'h1g.c0_keyprgrp_c0_keypair_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', h1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'h1n', 'ON', [
                        ['AND', ['h1g.c0_keyprgrp_c0_group_id', '=', 'h1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['h1g.c0_keyprgrp_c0_keypair_id']);
                }, 'h1grp', 'ON', [
                    ['AND', ['h1.c0_keypair_id', '=', 'h1grp.c0_keyprgrp_c0_keypair_id', true], false]
                ]);
                if ($type == 'password_folder_keypairs' && !empty($only_parent)) {
                    $query2->where('AND', ['h1f.c0_keyprfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_keypairs') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // key pairs standalone
        if ($type == 'keypairs_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  KeyPairs::queryBuilderStatic(['alias' => 'h2'])->select();
                $query2->columns([
                    'type' => "'keypairs_standalone'",
                    'id' => "concat_ws('-', 'keypairs_one', h2.c0_keypair_id)",
                    'name' => 'h2.c0_keypair_name',
                    'groups' => 'h2grp.groups',
                    'vault' => "concat_ws('-', 'vault', h2.c0_keypair_c0_vault_id, h2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', h2.c0_keypair_inserted_user_id, h2o.um_user_name)",
                    'created' => 'h2.c0_keypair_inserted_timestamp',
                    'updated' => 'h2.c0_keypair_updated_timestamp',
                    'icon' => "'fa-solid fa-wrench'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-6000')", // a must
                    'root' => 0,
                    'reference' => 'h2.c0_keypair_id',
                    'order2' => 11000,
                    'inactive' => 'h2.c0_keypair_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'h2v', 'ON', [
                    ['AND', ['h2.c0_keypair_c0_vault_id', '=', 'h2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'h2o', 'ON', [
                    ['AND', ['h2.c0_keypair_inserted_user_id', '=', 'h2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\KeyPair\Groups::queryBuilderStatic(['alias' => 'h2g'])->select();
                    $query->columns([
                        'h2g.c0_keyprgrp_c0_keypair_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', h2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'h2n', 'ON', [
                        ['AND', ['h2g.c0_keyprgrp_c0_group_id', '=', 'h2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['h2g.c0_keyprgrp_c0_keypair_id']);
                }, 'h2grp', 'ON', [
                    ['AND', ['h2.c0_keypair_id', '=', 'h2grp.c0_keyprgrp_c0_keypair_id', true], false]
                ]);
                if ($type == 'keypairs_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'keypairs_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['h2.c0_keypair_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'keypairs_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // key pairs one
        if ($type == 'keypairs_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  KeyPairs::queryBuilderStatic(['alias' => 'h3'])->select();
                $query2->columns([
                    'type' => "'keypairs_one'",
                    'id' => "concat_ws('-', 'keypairs_one', h3.c0_keypair_id)",
                    'name' => 'h3.c0_keypair_name',
                    'groups' => 'h3grp.groups',
                    'vault' => "concat_ws('-', 'vault', h3.c0_keypair_c0_vault_id, h3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', h3.c0_keypair_inserted_user_id, h3o.um_user_name)",
                    'created' => 'h3.c0_keypair_inserted_timestamp',
                    'updated' => 'h3.c0_keypair_updated_timestamp',
                    'icon' => "'fa-solid fa-wrench'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'h3.c0_keypair_id',
                    'order2' => 11000,
                    'inactive' => 'h3.c0_keypair_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'h3v', 'ON', [
                    ['AND', ['h3.c0_keypair_c0_vault_id', '=', 'h3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'h3o', 'ON', [
                    ['AND', ['h3.c0_keypair_inserted_user_id', '=', 'h3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\KeyPair\Groups::queryBuilderStatic(['alias' => 'h3g'])->select();
                    $query->columns([
                        'h3g.c0_keyprgrp_c0_keypair_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', h3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'h3n', 'ON', [
                        ['AND', ['h3g.c0_keyprgrp_c0_group_id', '=', 'h3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['h3g.c0_keyprgrp_c0_keypair_id']);
                }, 'h3grp', 'ON', [
                    ['AND', ['h3.c0_keypair_id', '=', 'h3grp.c0_keyprgrp_c0_keypair_id', true], false]
                ]);
                if ($type == 'keypairs_one' && !empty($only_parent)) {
                    $query2->where('AND', ['h3.c0_keypair_id', '=', $only_parent]);
                }
                if ($type == 'keypairs_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // secure notes in folders
        if ($type == 'password_folder_secure_notes' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  SecureNotes::queryBuilderStatic(['alias' => 'i1'])->select();
                $query2->columns([
                    'type' => "'password_folder_secure_notes'",
                    'id' => "concat_ws('-', 'secure_note_one', i1.c0_secnote_id, i1f.c0_secntfldr_c0_folder_id)",
                    'name' => 'i1.c0_secnote_name',
                    'groups' => 'i1grp.groups',
                    'vault' => "concat_ws('-', 'vault', i1.c0_secnote_c0_vault_id, i1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', i1.c0_secnote_inserted_user_id, i1o.um_user_name)",
                    'created' => 'i1.c0_secnote_inserted_timestamp',
                    'updated' => 'i1.c0_secnote_updated_timestamp',
                    'icon' => "'fa-solid fa-note-sticky'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', i1f.c0_secntfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'i1.c0_secnote_id',
                    'order2' => 11000,
                    'inactive' => 'i1.c0_secnote_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\SecureNote\Folders(), 'i1f', 'ON', [
                    ['AND', ['i1.c0_secnote_id', '=', 'i1f.c0_secntfldr_c0_secnote_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'i1v', 'ON', [
                    ['AND', ['i1.c0_secnote_c0_vault_id', '=', 'i1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'i1o', 'ON', [
                    ['AND', ['i1.c0_secnote_inserted_user_id', '=', 'i1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\SecureNote\Groups::queryBuilderStatic(['alias' => 'i1g'])->select();
                    $query->columns([
                        'i1g.c0_secntgrp_c0_secnote_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', i1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'i1n', 'ON', [
                        ['AND', ['i1g.c0_secntgrp_c0_group_id', '=', 'i1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['i1g.c0_secntgrp_c0_secnote_id']);
                }, 'i1grp', 'ON', [
                    ['AND', ['i1.c0_secnote_id', '=', 'i1grp.c0_secntgrp_c0_secnote_id', true], false]
                ]);
                if ($type == 'password_folder_secure_notes' && !empty($only_parent)) {
                    $query2->where('AND', ['i1f.c0_secntfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_secure_notes') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // secure notes standalone
        if ($type == 'secure_note_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  SecureNotes::queryBuilderStatic(['alias' => 'i2'])->select();
                $query2->columns([
                    'type' => "'secure_note_standalone'",
                    'id' => "concat_ws('-', 'secure_note_one', i2.c0_secnote_id)",
                    'name' => 'i2.c0_secnote_name',
                    'groups' => 'i2grp.groups',
                    'vault' => "concat_ws('-', 'vault', i2.c0_secnote_c0_vault_id, i2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', i2.c0_secnote_inserted_user_id, i2o.um_user_name)",
                    'created' => 'i2.c0_secnote_inserted_timestamp',
                    'updated' => 'i2.c0_secnote_updated_timestamp',
                    'icon' => "'fa-solid fa-note-sticky'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-9000')", // a must
                    'root' => 0,
                    'reference' => 'i2.c0_secnote_id',
                    'order2' => 11000,
                    'inactive' => 'i2.c0_secnote_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'i2v', 'ON', [
                    ['AND', ['i2.c0_secnote_c0_vault_id', '=', 'i2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'i2o', 'ON', [
                    ['AND', ['i2.c0_secnote_inserted_user_id', '=', 'i2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\SecureNote\Groups::queryBuilderStatic(['alias' => 'i2g'])->select();
                    $query->columns([
                        'i2g.c0_secntgrp_c0_secnote_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', i2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'i2n', 'ON', [
                        ['AND', ['i2g.c0_secntgrp_c0_group_id', '=', 'i2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['i2g.c0_secntgrp_c0_secnote_id']);
                }, 'i2grp', 'ON', [
                    ['AND', ['i2.c0_secnote_id', '=', 'i2grp.c0_secntgrp_c0_secnote_id', true], false]
                ]);
                if ($type == 'secure_note_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'secure_note_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['i2.c0_secnote_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'secure_note_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // secure note one
        if ($type == 'secure_note_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  SecureNotes::queryBuilderStatic(['alias' => 'i3'])->select();
                $query2->columns([
                    'type' => "'secure_note_one'",
                    'id' => "concat_ws('-', 'secure_note_one', i3.c0_secnote_id)",
                    'name' => 'i3.c0_secnote_name',
                    'groups' => 'i3grp.groups',
                    'vault' => "concat_ws('-', 'vault', i3.c0_secnote_c0_vault_id, i3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', i3.c0_secnote_inserted_user_id, i3o.um_user_name)",
                    'created' => 'i3.c0_secnote_inserted_timestamp',
                    'updated' => 'i3.c0_secnote_updated_timestamp',
                    'icon' => "'fa-solid fa-note-sticky'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'i3.c0_secnote_id',
                    'order2' => 11000,
                    'inactive' => 'i3.c0_secnote_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'i3v', 'ON', [
                    ['AND', ['i3.c0_secnote_c0_vault_id', '=', 'i3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'i3o', 'ON', [
                    ['AND', ['i3.c0_secnote_inserted_user_id', '=', 'i3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\SecureNote\Groups::queryBuilderStatic(['alias' => 'i3g'])->select();
                    $query->columns([
                        'i3g.c0_secntgrp_c0_secnote_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', i3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'i3n', 'ON', [
                        ['AND', ['i3g.c0_secntgrp_c0_group_id', '=', 'i3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['i3g.c0_secntgrp_c0_secnote_id']);
                }, 'i3grp', 'ON', [
                    ['AND', ['i3.c0_secnote_id', '=', 'i3grp.c0_secntgrp_c0_secnote_id', true], false]
                ]);
                if ($type == 'secure_note_one' && !empty($only_parent)) {
                    $query2->where('AND', ['i3.c0_secnote_id', '=', $only_parent]);
                }
                if ($type == 'secure_note_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // identity contacts in folders
        if ($type == 'password_folder_identity_contacts' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  IdentityContacts::queryBuilderStatic(['alias' => 'j1'])->select();
                $query2->columns([
                    'type' => "'password_folder_identity_contacts'",
                    'id' => "concat_ws('-', 'identity_contact_one', j1.c0_idencon_id, j1f.c0_idencnfldr_c0_folder_id)",
                    'name' => 'j1.c0_idencon_name',
                    'groups' => 'j1grp.groups',
                    'vault' => "concat_ws('-', 'vault', j1.c0_idencon_c0_vault_id, j1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', j1.c0_idencon_inserted_user_id, j1o.um_user_name)",
                    'created' => 'j1.c0_idencon_inserted_timestamp',
                    'updated' => 'j1.c0_idencon_updated_timestamp',
                    'icon' => "'fa-solid fa-users'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', j1f.c0_idencnfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'j1.c0_idencon_id',
                    'order2' => 11000,
                    'inactive' => 'j1.c0_idencon_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\IdentityContact\Folders(), 'j1f', 'ON', [
                    ['AND', ['j1.c0_idencon_id', '=', 'j1f.c0_idencnfldr_c0_idencon_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'j1v', 'ON', [
                    ['AND', ['j1.c0_idencon_c0_vault_id', '=', 'j1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'j1o', 'ON', [
                    ['AND', ['j1.c0_idencon_inserted_user_id', '=', 'j1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\IdentityContact\Groups::queryBuilderStatic(['alias' => 'j1g'])->select();
                    $query->columns([
                        'j1g.c0_idencngrp_c0_idencon_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', j1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'j1n', 'ON', [
                        ['AND', ['j1g.c0_idencngrp_c0_group_id', '=', 'j1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['j1g.c0_idencngrp_c0_idencon_id']);
                }, 'j1grp', 'ON', [
                    ['AND', ['j1.c0_idencon_id', '=', 'j1grp.c0_idencngrp_c0_idencon_id', true], false]
                ]);
                if ($type == 'password_folder_identity_contacts' && !empty($only_parent)) {
                    $query2->where('AND', ['j1f.c0_idencnfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_identity_contacts') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // identity contact standalone
        if ($type == 'identity_contact_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  IdentityContacts::queryBuilderStatic(['alias' => 'j2'])->select();
                $query2->columns([
                    'type' => "'identity_contact_standalone'",
                    'id' => "concat_ws('-', 'identity_contact_one', j2.c0_idencon_id)",
                    'name' => 'j2.c0_idencon_name',
                    'groups' => 'j2grp.groups',
                    'vault' => "concat_ws('-', 'vault', j2.c0_idencon_c0_vault_id, j2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', j2.c0_idencon_inserted_user_id, j2o.um_user_name)",
                    'created' => 'j2.c0_idencon_inserted_timestamp',
                    'updated' => 'j2.c0_idencon_updated_timestamp',
                    'icon' => "'fa-solid fa-users'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-4000')", // a must
                    'root' => 0,
                    'reference' => 'j2.c0_idencon_id',
                    'order2' => 11000,
                    'inactive' => 'j2.c0_idencon_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'j2v', 'ON', [
                    ['AND', ['j2.c0_idencon_c0_vault_id', '=', 'j2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'j2o', 'ON', [
                    ['AND', ['j2.c0_idencon_inserted_user_id', '=', 'j2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\IdentityContact\Groups::queryBuilderStatic(['alias' => 'j2g'])->select();
                    $query->columns([
                        'j2g.c0_idencngrp_c0_idencon_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', j2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'j2n', 'ON', [
                        ['AND', ['j2g.c0_idencngrp_c0_group_id', '=', 'j2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['j2g.c0_idencngrp_c0_idencon_id']);
                }, 'j2grp', 'ON', [
                    ['AND', ['j2.c0_idencon_id', '=', 'j2grp.c0_idencngrp_c0_idencon_id', true], false]
                ]);
                if ($type == 'identity_contact_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'identity_contact_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['j2.c0_idencon_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'identity_contact_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // identity contact one
        if ($type == 'identity_contact_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  IdentityContacts::queryBuilderStatic(['alias' => 'j3'])->select();
                $query2->columns([
                    'type' => "'identity_contact_one'",
                    'id' => "concat_ws('-', 'identity_contact_one', j3.c0_idencon_id)",
                    'name' => 'j3.c0_idencon_name',
                    'groups' => 'j3grp.groups',
                    'vault' => "concat_ws('-', 'vault', j3.c0_idencon_c0_vault_id, j3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', j3.c0_idencon_inserted_user_id, j3o.um_user_name)",
                    'created' => 'j3.c0_idencon_inserted_timestamp',
                    'updated' => 'j3.c0_idencon_updated_timestamp',
                    'icon' => "'fa-solid fa-users'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'j3.c0_idencon_id',
                    'order2' => 11000,
                    'inactive' => 'j3.c0_idencon_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'j3v', 'ON', [
                    ['AND', ['j3.c0_idencon_c0_vault_id', '=', 'j3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'j3o', 'ON', [
                    ['AND', ['j3.c0_idencon_inserted_user_id', '=', 'j3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\IdentityContact\Groups::queryBuilderStatic(['alias' => 'j3g'])->select();
                    $query->columns([
                        'j3g.c0_idencngrp_c0_idencon_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', j3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'j3n', 'ON', [
                        ['AND', ['j3g.c0_idencngrp_c0_group_id', '=', 'j3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['j3g.c0_idencngrp_c0_idencon_id']);
                }, 'j3grp', 'ON', [
                    ['AND', ['j3.c0_idencon_id', '=', 'j3grp.c0_idencngrp_c0_idencon_id', true], false]
                ]);
                if ($type == 'identity_contact_one' && !empty($only_parent)) {
                    $query2->where('AND', ['j3.c0_idencon_id', '=', $only_parent]);
                }
                if ($type == 'identity_contact_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // MFA in folders
        if ($type == 'password_folder_mfas' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  MFAs::queryBuilderStatic(['alias' => 'k1'])->select();
                $query2->columns([
                    'type' => "'password_folder_mfas'",
                    'id' => "concat_ws('-', 'mfa_one', k1.c0_mfa_id, k1f.c0_mfafldr_c0_folder_id)",
                    'name' => 'k1.c0_mfa_name',
                    'groups' => 'k1grp.groups',
                    'vault' => "concat_ws('-', 'vault', k1.c0_mfa_c0_vault_id, k1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', k1.c0_mfa_inserted_user_id, k1o.um_user_name)",
                    'created' => 'k1.c0_mfa_inserted_timestamp',
                    'updated' => 'k1.c0_mfa_updated_timestamp',
                    'icon' => "'fa-brands fa-fly'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', k1f.c0_mfafldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'k1.c0_mfa_id',
                    'order2' => 11000,
                    'inactive' => 'k1.c0_mfa_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\MFA\Folders(), 'k1f', 'ON', [
                    ['AND', ['k1.c0_mfa_id', '=', 'k1f.c0_mfafldr_c0_mfa_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'k1v', 'ON', [
                    ['AND', ['k1.c0_mfa_c0_vault_id', '=', 'k1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'k1o', 'ON', [
                    ['AND', ['k1.c0_mfa_inserted_user_id', '=', 'k1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\MFA\Groups::queryBuilderStatic(['alias' => 'k1g'])->select();
                    $query->columns([
                        'k1g.c0_mfagrp_c0_mfa_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', k1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'k1n', 'ON', [
                        ['AND', ['k1g.c0_mfagrp_c0_group_id', '=', 'k1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['k1g.c0_mfagrp_c0_mfa_id']);
                }, 'k1grp', 'ON', [
                    ['AND', ['k1.c0_mfa_id', '=', 'k1grp.c0_mfagrp_c0_mfa_id', true], false]
                ]);
                if ($type == 'password_folder_mfas' && !empty($only_parent)) {
                    $query2->where('AND', ['k1f.c0_mfafldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_mfas') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // MFA standalone
        if ($type == 'mfa_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  MFAs::queryBuilderStatic(['alias' => 'k2'])->select();
                $query2->columns([
                    'type' => "'mfa_standalone'",
                    'id' => "concat_ws('-', 'mfa_one', k2.c0_mfa_id)",
                    'name' => 'k2.c0_mfa_name',
                    'groups' => 'k2grp.groups',
                    'vault' => "concat_ws('-', 'vault', k2.c0_mfa_c0_vault_id, k2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', k2.c0_mfa_inserted_user_id, k2o.um_user_name)",
                    'created' => 'k2.c0_mfa_inserted_timestamp',
                    'updated' => 'k2.c0_mfa_updated_timestamp',
                    'icon' => "'fa-brands fa-fly'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-8000')", // a must
                    'root' => 0,
                    'reference' => 'k2.c0_mfa_id',
                    'order2' => 11000,
                    'inactive' => 'k2.c0_mfa_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'k2v', 'ON', [
                    ['AND', ['k2.c0_mfa_c0_vault_id', '=', 'k2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'k2o', 'ON', [
                    ['AND', ['k2.c0_mfa_inserted_user_id', '=', 'k2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\MFA\Groups::queryBuilderStatic(['alias' => 'k2g'])->select();
                    $query->columns([
                        'k2g.c0_mfagrp_c0_mfa_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', k2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'k2n', 'ON', [
                        ['AND', ['k2g.c0_mfagrp_c0_group_id', '=', 'k2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['k2g.c0_mfagrp_c0_mfa_id']);
                }, 'k2grp', 'ON', [
                    ['AND', ['k2.c0_mfa_id', '=', 'k2grp.c0_mfagrp_c0_mfa_id', true], false]
                ]);
                if ($type == 'mfa_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'mfa_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['k2.c0_mfa_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'mfa_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // MFA one
        if ($type == 'mfa_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  MFAs::queryBuilderStatic(['alias' => 'k3'])->select();
                $query2->columns([
                    'type' => "'mfa_one'",
                    'id' => "concat_ws('-', 'mfa_one', k3.c0_mfa_id)",
                    'name' => 'k3.c0_mfa_name',
                    'groups' => 'k3grp.groups',
                    'vault' => "concat_ws('-', 'vault', k3.c0_mfa_c0_vault_id, k3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', k3.c0_mfa_inserted_user_id, k3o.um_user_name)",
                    'created' => 'k3.c0_mfa_inserted_timestamp',
                    'updated' => 'k3.c0_mfa_updated_timestamp',
                    'icon' => "'fa-brands fa-fly'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'k3.c0_mfa_id',
                    'order2' => 11000,
                    'inactive' => 'k3.c0_mfa_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'k3v', 'ON', [
                    ['AND', ['k3.c0_mfa_c0_vault_id', '=', 'k3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'k3o', 'ON', [
                    ['AND', ['k3.c0_mfa_inserted_user_id', '=', 'k3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\MFA\Groups::queryBuilderStatic(['alias' => 'k3g'])->select();
                    $query->columns([
                        'k3g.c0_mfagrp_c0_mfa_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', k3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'k3n', 'ON', [
                        ['AND', ['k3g.c0_mfagrp_c0_group_id', '=', 'k3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['k3g.c0_mfagrp_c0_mfa_id']);
                }, 'k3grp', 'ON', [
                    ['AND', ['k3.c0_mfa_id', '=', 'k3grp.c0_mfagrp_c0_mfa_id', true], false]
                ]);
                if ($type == 'mfa_one' && !empty($only_parent)) {
                    $query2->where('AND', ['k3.c0_mfa_id', '=', $only_parent]);
                }
                if ($type == 'mfa_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // credit cards in folders
        if ($type == 'password_folder_ccs' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  CreditCards::queryBuilderStatic(['alias' => 'l1'])->select();
                $query2->columns([
                    'type' => "'password_folder_ccs'",
                    'id' => "concat_ws('-', 'cc_one', l1.c0_creditcard_id, l1f.c0_creditcdfldr_c0_folder_id)",
                    'name' => 'l1.c0_creditcard_name',
                    'groups' => 'l1grp.groups',
                    'vault' => "concat_ws('-', 'vault', l1.c0_creditcard_c0_vault_id, l1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', l1.c0_creditcard_inserted_user_id, l1o.um_user_name)",
                    'created' => 'l1.c0_creditcard_inserted_timestamp',
                    'updated' => 'l1.c0_creditcard_updated_timestamp',
                    'icon' => "'fa-regular fa-credit-card'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', l1f.c0_creditcdfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'l1.c0_creditcard_id',
                    'order2' => 11000,
                    'inactive' => 'l1.c0_creditcard_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\CreditCard\Folders(), 'l1f', 'ON', [
                    ['AND', ['l1.c0_creditcard_id', '=', 'l1f.c0_creditcdfldr_c0_creditcard_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'l1v', 'ON', [
                    ['AND', ['l1.c0_creditcard_c0_vault_id', '=', 'l1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'l1o', 'ON', [
                    ['AND', ['l1.c0_creditcard_inserted_user_id', '=', 'l1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\CreditCard\Groups::queryBuilderStatic(['alias' => 'l1g'])->select();
                    $query->columns([
                        'l1g.c0_creditcdgrp_c0_creditcard_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', l1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'l1n', 'ON', [
                        ['AND', ['l1g.c0_creditcdgrp_c0_group_id', '=', 'l1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['l1g.c0_creditcdgrp_c0_creditcard_id']);
                }, 'l1grp', 'ON', [
                    ['AND', ['l1.c0_creditcard_id', '=', 'l1grp.c0_creditcdgrp_c0_creditcard_id', true], false]
                ]);
                if ($type == 'password_folder_ccs' && !empty($only_parent)) {
                    $query2->where('AND', ['l1f.c0_creditcdfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_ccs') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // cc standalone
        if ($type == 'cc_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  CreditCards::queryBuilderStatic(['alias' => 'l2'])->select();
                $query2->columns([
                    'type' => "'cc_standalone'",
                    'id' => "concat_ws('-', 'cc_one', l2.c0_creditcard_id)",
                    'name' => 'l2.c0_creditcard_name',
                    'groups' => 'l2grp.groups',
                    'vault' => "concat_ws('-', 'vault', l2.c0_creditcard_c0_vault_id, l2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', l2.c0_creditcard_inserted_user_id, l2o.um_user_name)",
                    'created' => 'l2.c0_creditcard_inserted_timestamp',
                    'updated' => 'l2.c0_creditcard_updated_timestamp',
                    'icon' => "'fa-regular fa-credit-card'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-3000')", // a must
                    'root' => 0,
                    'reference' => 'l2.c0_creditcard_id',
                    'order2' => 11000,
                    'inactive' => 'l2.c0_creditcard_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'l2v', 'ON', [
                    ['AND', ['l2.c0_creditcard_c0_vault_id', '=', 'l2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'l2o', 'ON', [
                    ['AND', ['l2.c0_creditcard_inserted_user_id', '=', 'l2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\CreditCard\Groups::queryBuilderStatic(['alias' => 'l2g'])->select();
                    $query->columns([
                        'l2g.c0_creditcdgrp_c0_creditcard_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', l2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'l2n', 'ON', [
                        ['AND', ['l2g.c0_creditcdgrp_c0_group_id', '=', 'l2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['l2g.c0_creditcdgrp_c0_creditcard_id']);
                }, 'l2grp', 'ON', [
                    ['AND', ['l2.c0_creditcard_id', '=', 'l2grp.c0_creditcdgrp_c0_creditcard_id', true], false]
                ]);
                if ($type == 'cc_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'cc_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['l2.c0_creditcard_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'cc_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // cc one
        if ($type == 'cc_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  CreditCards::queryBuilderStatic(['alias' => 'l3'])->select();
                $query2->columns([
                    'type' => "'cc_one'",
                    'id' => "concat_ws('-', 'cc_one', l3.c0_creditcard_id)",
                    'name' => 'l3.c0_creditcard_name',
                    'groups' => 'l3grp.groups',
                    'vault' => "concat_ws('-', 'vault', l3.c0_creditcard_c0_vault_id, l3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', l3.c0_creditcard_inserted_user_id, l3o.um_user_name)",
                    'created' => 'l3.c0_creditcard_inserted_timestamp',
                    'updated' => 'l3.c0_creditcard_updated_timestamp',
                    'icon' => "'fa-regular fa-credit-card'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'l3.c0_creditcard_id',
                    'order2' => 11000,
                    'inactive' => 'l3.c0_creditcard_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'l3v', 'ON', [
                    ['AND', ['l3.c0_creditcard_c0_vault_id', '=', 'l3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'l3o', 'ON', [
                    ['AND', ['l3.c0_creditcard_inserted_user_id', '=', 'l3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\CreditCard\Groups::queryBuilderStatic(['alias' => 'l3g'])->select();
                    $query->columns([
                        'l3g.c0_creditcdgrp_c0_creditcard_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', l3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'l3n', 'ON', [
                        ['AND', ['l3g.c0_creditcdgrp_c0_group_id', '=', 'l3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['l3g.c0_creditcdgrp_c0_creditcard_id']);
                }, 'l3grp', 'ON', [
                    ['AND', ['l3.c0_creditcard_id', '=', 'l3grp.c0_creditcdgrp_c0_creditcard_id', true], false]
                ]);
                if ($type == 'cc_one' && !empty($only_parent)) {
                    $query2->where('AND', ['l3.c0_creditcard_id', '=', $only_parent]);
                }
                if ($type == 'cc_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // ef in folders
        if ($type == 'password_folder_efs' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  EncryptedFiles::queryBuilderStatic(['alias' => 'm1'])->select();
                $query2->columns([
                    'type' => "'password_folder_efs'",
                    'id' => "concat_ws('-', 'ef_one', m1.c0_encfile_id, m1f.c0_encfilfldr_c0_folder_id)",
                    'name' => 'm1.c0_encfile_name',
                    'groups' => 'm1grp.groups',
                    'vault' => "concat_ws('-', 'vault', m1.c0_encfile_c0_vault_id, m1v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', m1.c0_encfile_inserted_user_id, m1o.um_user_name)",
                    'created' => 'm1.c0_encfile_inserted_timestamp',
                    'updated' => 'm1.c0_encfile_updated_timestamp',
                    'icon' => "'fa-solid fa-file-download'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'password_folder_folder', m1f.c0_encfilfldr_c0_folder_id)", // a must
                    'root' => 0,
                    'reference' => 'm1.c0_encfile_id',
                    'order2' => 11000,
                    'inactive' => 'm1.c0_encfile_inactive',
                ]);
                $query2->join('INNER', new \Numbers\Credentials\Credentials\Model\EncryptedFile\Folders(), 'm1f', 'ON', [
                    ['AND', ['m1.c0_encfile_id', '=', 'm1f.c0_encfilfldr_c0_encfile_id', true], false],
                ]);
                $query2->join('INNER', new Vaults(), 'm1v', 'ON', [
                    ['AND', ['m1.c0_encfile_c0_vault_id', '=', 'm1v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'm1o', 'ON', [
                    ['AND', ['m1.c0_encfile_inserted_user_id', '=', 'm1o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\EncryptedFile\Groups::queryBuilderStatic(['alias' => 'm1g'])->select();
                    $query->columns([
                        'm1g.c0_encfilgrp_c0_encfile_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', m1n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'm1n', 'ON', [
                        ['AND', ['m1g.c0_encfilgrp_c0_group_id', '=', 'm1n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['m1g.c0_encfilgrp_c0_encfile_id']);
                }, 'm1grp', 'ON', [
                    ['AND', ['m1.c0_encfile_id', '=', 'm1grp.c0_encfilgrp_c0_encfile_id', true], false]
                ]);
                if ($type == 'password_folder_efs' && !empty($only_parent)) {
                    $query2->where('AND', ['m1f.c0_encfilfldr_c0_folder_id', '=', $only_parent]);
                }
                if ($type == 'password_folder_efs') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // ef standalone
        if ($type == 'ef_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  EncryptedFiles::queryBuilderStatic(['alias' => 'm2'])->select();
                $query2->columns([
                    'type' => "'ef_standalone'",
                    'id' => "concat_ws('-', 'ef_one', m2.c0_encfile_id)",
                    'name' => 'm2.c0_encfile_name',
                    'groups' => 'm2grp.groups',
                    'vault' => "concat_ws('-', 'vault', m2.c0_encfile_c0_vault_id, m2v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', m2.c0_encfile_inserted_user_id, m2o.um_user_name)",
                    'created' => 'm2.c0_encfile_inserted_timestamp',
                    'updated' => 'm2.c0_encfile_updated_timestamp',
                    'icon' => "'fa-solid fa-file-download'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-10000')", // a must
                    'root' => 0,
                    'reference' => 'm2.c0_encfile_id',
                    'order2' => 11000,
                    'inactive' => 'm2.c0_encfile_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'm2v', 'ON', [
                    ['AND', ['m2.c0_encfile_c0_vault_id', '=', 'm2v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'm2o', 'ON', [
                    ['AND', ['m2.c0_encfile_inserted_user_id', '=', 'm2o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\EncryptedFile\Groups::queryBuilderStatic(['alias' => 'm2g'])->select();
                    $query->columns([
                        'm2g.c0_encfilgrp_c0_encfile_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', m2n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'm2n', 'ON', [
                        ['AND', ['m2g.c0_encfilgrp_c0_group_id', '=', 'm2n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['m2g.c0_encfilgrp_c0_encfile_id']);
                }, 'm2grp', 'ON', [
                    ['AND', ['m2.c0_encfile_id', '=', 'm2grp.c0_encfilgrp_c0_encfile_id', true], false]
                ]);
                if ($type == 'ef_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'ef_standalone' && !empty($only_vault)) {
                    $query2->where('AND', ['m2.c0_encfile_c0_vault_id', '=', $only_vault]);
                }
                if ($type == 'ef_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // ef one
        if ($type == 'ef_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  EncryptedFiles::queryBuilderStatic(['alias' => 'm3'])->select();
                $query2->columns([
                    'type' => "'ef_one'",
                    'id' => "concat_ws('-', 'ef_one', m3.c0_encfile_id)",
                    'name' => 'm3.c0_encfile_name',
                    'groups' => 'm3grp.groups',
                    'vault' => "concat_ws('-', 'vault', m3.c0_encfile_c0_vault_id, m3v.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', m3.c0_encfile_inserted_user_id, m3o.um_user_name)",
                    'created' => 'm3.c0_encfile_inserted_timestamp',
                    'updated' => 'm3.c0_encfile_updated_timestamp',
                    'icon' => "'fa-solid fa-file-download'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => 'null', // a must
                    'root' => 0,
                    'reference' => 'm3.c0_encfile_id',
                    'order2' => 11000,
                    'inactive' => 'm3.c0_encfile_inactive',
                ]);
                $query2->join('INNER', new Vaults(), 'm3v', 'ON', [
                    ['AND', ['m3.c0_encfile_c0_vault_id', '=', 'm3v.c0_vault_id', true], false],
                ]);
                $query2->join('INNER', new Users(), 'm3o', 'ON', [
                    ['AND', ['m3.c0_encfile_inserted_user_id', '=', 'm3o.um_user_id', true], false],
                ]);
                $query2->join('LEFT', function (& $query) {
                    $query = \Numbers\Credentials\Credentials\Model\EncryptedFile\Groups::queryBuilderStatic(['alias' => 'm3g'])->select();
                    $query->columns([
                        'm3g.c0_encfilgrp_c0_encfile_id',
                        'groups' => $query->db_object->sqlHelper('string_agg', ['expression' => "concat_ws('::', m3n.c0_group_name)", 'delimiter' => ';;'])
                    ]);
                    $query->join('INNER', new Groups(), 'm3n', 'ON', [
                        ['AND', ['m3g.c0_encfilgrp_c0_group_id', '=', 'm3n.c0_group_id', true], false],
                    ]);
                    $query->groupby(['m3g.c0_encfilgrp_c0_encfile_id']);
                }, 'm3grp', 'ON', [
                    ['AND', ['m3.c0_encfile_id', '=', 'm3grp.c0_encfilgrp_c0_encfile_id', true], false]
                ]);
                if ($type == 'ef_one' && !empty($only_parent)) {
                    $query2->where('AND', ['m3.c0_encfile_id', '=', $only_parent]);
                }
                if ($type == 'ef_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // vaults standalone
        if ($type == 'vaults_standalone' || $type == 'all') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Vaults::queryBuilderStatic(['alias' => 'v2'])->select();
                $query2->columns([
                    'type' => "'vaults_standalone'",
                    'id' => "concat_ws('-', 'vaults_one', v2.c0_vault_id)",
                    'name' => 'v2.c0_vault_name',
                    'groups' => 'null',
                    'vault' => "concat_ws('-', 'vault', v2.c0_vault_id, v2.c0_vault_name)",
                    'owner' => "concat_ws('-', 'owner', v2.c0_vault_inserted_user_id, v2o.um_user_name)",
                    'created' => 'v2.c0_vault_inserted_timestamp',
                    'updated' => 'v2.c0_vault_updated_timestamp',
                    'icon' => "'fa-solid fa-file-download'",
                    'favicon' => 'null',
                    'avatar' => "null",
                    'parent' => "concat_ws('-', 'dir_type-20000')", // a must
                    'root' => 0,
                    'reference' => 'v2.c0_vault_id',
                    'order2' => 11000,
                    'inactive' => 'v2.c0_vault_inactive',
                ]);
                $query2->join('INNER', new Users(), 'v2o', 'ON', [
                    ['AND', ['v2.c0_vault_inserted_user_id', '=', 'v2o.um_user_id', true], false],
                ]);
                if ($type == 'vaults_standalone' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'vaults_standalone') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
        // vaults one
        if ($type == 'vaults_one') {
            $this->query->union('UNION ALL', function (& $query2) use ($parameters, $type, $only_parent, $only_vault) {
                $query2 =  Types::queryBuilderStatic(['alias' => 'v3'])->select();
                $query2->columns([
                    'type' => "'vaults_one'",
                    'id' => "concat_ws('-', 'dir_type', v3.c0_passlisttype_id, 'vaults_one', '{$only_parent}')",
                    'name' => 'v3.c0_passlisttype_name',
                    'groups' => 'null',
                    'vault' => 'null',
                    'owner' => 'null',
                    'created' => 'null',
                    'updated' => 'null',
                    'icon' => 'v3.c0_passlisttype_icon',
                    'favicon' => 'null',
                    'avatar' => 'null',
                    'parent' => "concat_ws('-', 'dir_type', v3.c0_passlisttype_parent_c0_passlisttype_id, 'vaults_one', '{$only_parent}')",
                    'root' => 'v3.c0_passlisttype_root',
                    'reference' => 'null',
                    'order2' => 10000,
                    'inactive' => 'v3.c0_passlisttype_inactive',
                ]);
                $query2->where('AND', ['v3.c0_passlisttype_parent_c0_passlisttype_id', '=', 1000]);
                $query2->where('AND', ['v3.c0_passlisttype_inactive', '=', 0]);
                if ($type == 'vaults_one' && !empty($only_parent)) {
                    // nothing
                }
                if ($type == 'vaults_one') {
                    $query2->orderby(['order2' => SORT_ASC, 'reference' => SORT_ASC]);
                }
            });
        }
    }

    public function process($data, $options = [])
    {
        $type = $options['parameters']['only_type'] ?? 'all';
        $unique_vaults = [];
        $unique_dir_types = [];
        // step 1 get all users
        foreach ($data as $k => $v) {
            // groups
            if (!empty($v['groups'])) {
                $data[$k]['groups'] = explode(';;', $v['groups']);
            }
            // edit url
            $data[$k]['edit_url'] = null;
            switch ($v['type']) {
                case 'password_folder_bookmark':
                case 'bookmark_standalone':
                case 'bookmark_one':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/Bookmarks/_Edit?c0_bookmark_id=' . $v['reference'];
                    break;
                case 'password_standalone':
                case 'password_folder_password':
                case 'password_one':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/Passwords/_Edit?c0_password_id=' . $v['reference'];
                    break;
                case 'password_folder_envvars':
                case 'envvars_standalone':
                case 'envvars_one':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/EnvironmentVariables/_Edit?c0_envvariable_id=' . $v['reference'];
                    break;
                case 'keypairs_one':
                case 'keypairs_standalone':
                case 'password_folder_keypairs':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/KeyPairs/_Edit?c0_keypair_id=' . $v['reference'];
                    break;
                case 'secure_note_one':
                case 'secure_note_standalone':
                case 'password_folder_secure_notes':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/SecureNotes/_Edit?c0_secnote_id=' . $v['reference'];
                    break;
                case 'identity_contact_one':
                case 'identity_contact_standalone':
                case 'password_folder_identity_contacts':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/IdentityContacts/_Edit?c0_idencon_id=' . $v['reference'];
                    break;
                case 'mfa_one':
                case 'mfa_standalone':
                case 'password_folder_mfas':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/MFAs/_Edit?c0_mfa_id=' . $v['reference'];
                    break;
                case 'cc_one':
                case 'cc_standalone':
                case 'password_folder_ccs':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/CreditCards/_Edit?c0_creditcard_id=' . $v['reference'];
                    break;
                case 'ef_one':
                case 'ef_standalone':
                case 'password_folder_efs':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/EncryptedFiles/_Edit?c0_encfile_id=' . $v['reference'];
                    break;
                    //case 'vaults_one':
                case 'vaults_standalone':
                    $data[$k]['edit_url'] = '/Numbers/Credentials/Credentials/Controller/Vaults/_Edit?c0_vault_id=' . $v['reference'];
                    break;
                default:
                    // nothing
            }
            // dir type
            if ($type == 'all' && $v['type'] == 'dir_type' && $v['parent'] == 'dir_type-1000') {
                $unique_dir_types[$v['id']] = $v;
            }
            // vault last
            if ($type == 'all' && !empty($v['vault']) && $v['type'] != 'vaults_one' && $v['type'] != 'vaults_standalone' && !str_starts_with($v['type'], 'password_folder')) {
                $vault = explode('-', $v['vault'], 3);
                // first preset parent
                $parent = unserialize(serialize($data[$v['parent']]));
                $parent['id'] .= '-' . 'vaults_one' . '-' . $vault[1];
                $parent['parent'] = 'vaults_one' . '-' . $vault[1];
                if (!isset($unique_vaults[$parent['id']])) {
                    // preset all types
                    foreach ($unique_dir_types as $k2 => $v2) {
                        $dir_type = $v2;
                        $dir_type['id'] .= '-' . 'vaults_one' . '-' . $vault[1];
                        $dir_type['parent'] = 'vaults_one' . '-' . $vault[1];
                        $unique_vaults[$dir_type['id']] = $dir_type;
                    }
                }
                // preset actual item
                $item = $v;
                $item['id'] .= '-' . 'vaults_one' . '-' . $vault[1];
                $item['parent'] = $parent['id'];
                $unique_vaults[$item['id']] = $item;
            }
        }
        $data = array_merge($data, $unique_vaults);
        return $data;
    }

    /**
    * @see $this->options()
    */
    public function optionsGroupedConverted($options = [])
    {
        $result = $this->options($options);
        foreach ($result as $k => $v) {
            if (str_starts_with($v['icon'] . '', 'avatar_')) {
                $temp = explode('_', $v['icon']);
                $result[$k]['__avatar_rendered'] = Colors::renderAvatar($v['name'], $temp[1], $temp[2] == 'small');
            } elseif (!empty($v['avatar'])) {
                $temp = explode('_', $v['avatar']);
                $result[$k]['__avatar_rendered'] = Colors::renderAvatar($v['name'], $temp[1], $temp[2] == 'small');
            }
        }
        return Tree::convertByParent($result, 'parent');
    }
}
