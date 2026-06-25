<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Data;

use Object\Import;

class PasswordListing extends Import
{
    public $data = [
        'modules' => [
            'options' => [
                'pk' => ['c0_passlisttype_id'],
                'model' => '\Numbers\Credentials\Credentials\Model\PasswordListing\Types',
                'method' => 'save'
            ],
            'data' => [
                [
                    'c0_passlisttype_id' => 1000,
                    'c0_passlisttype_name' => 'All Items',
                    'c0_passlisttype_icon' => 'fa-solid fa-sitemap',
                    'c0_passlisttype_order' => 1000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => null,
                    'c0_passlisttype_root' => 1,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 2000,
                    'c0_passlisttype_name' => 'Logins / Passwords',
                    'c0_passlisttype_icon' => 'fa-solid fa-asterisk',
                    'c0_passlisttype_order' => 2000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 2100,
                    'c0_passlisttype_name' => 'Passkeys',
                    'c0_passlisttype_icon' => 'fa-regular fa-dot-circle',
                    'c0_passlisttype_order' => 2100,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 1,
                ],
                [
                    'c0_passlisttype_id' => 3000,
                    'c0_passlisttype_name' => 'Credit Cards',
                    'c0_passlisttype_icon' => 'fa-regular fa-credit-card',
                    'c0_passlisttype_order' => 3000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 4000,
                    'c0_passlisttype_name' => 'Identity / Contacts',
                    'c0_passlisttype_icon' => 'fa-solid fa-users',
                    'c0_passlisttype_order' => 4000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 5000,
                    'c0_passlisttype_name' => 'Environment Variables',
                    'c0_passlisttype_icon' => 'fa-brands fa-font-awesome-flag',
                    'c0_passlisttype_order' => 5000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 6000,
                    'c0_passlisttype_name' => 'Key Pairs / SSH Keys',
                    'c0_passlisttype_icon' => 'fa-solid fa-wrench',
                    'c0_passlisttype_order' => 6000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 7000,
                    'c0_passlisttype_name' => 'Bookmarks / Favorites',
                    'c0_passlisttype_icon' => 'fa-regular fa-bookmark',
                    'c0_passlisttype_order' => 7000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 8000,
                    'c0_passlisttype_name' => 'Multi-Factor Auth.',
                    'c0_passlisttype_icon' => 'fa-brands fa-fly',
                    'c0_passlisttype_order' => 8000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 9000,
                    'c0_passlisttype_name' => 'Secure Notes',
                    'c0_passlisttype_icon' => 'fa-solid fa-note-sticky',
                    'c0_passlisttype_order' => 9000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 10_000,
                    'c0_passlisttype_name' => 'Encrypted Files',
                    'c0_passlisttype_icon' => 'fa-solid fa-file-download',
                    'c0_passlisttype_order' => 10_000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => 1000,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 20_000,
                    'c0_passlisttype_name' => 'All Vaults',
                    'c0_passlisttype_icon' => 'fa-solid fa-lock',
                    'c0_passlisttype_order' => 20_000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => null,
                    'c0_passlisttype_root' => 1,
                    'c0_passlisttype_inactive' => 0
                ],
                [
                    'c0_passlisttype_id' => 32_000,
                    'c0_passlisttype_name' => 'Folders',
                    'c0_passlisttype_icon' => 'fa-regular fa-folder',
                    'c0_passlisttype_order' => 32_000,
                    'c0_passlisttype_parent_c0_passlisttype_id' => null,
                    'c0_passlisttype_root' => 0,
                    'c0_passlisttype_inactive' => 0
                ],
            ]
        ],
    ];
}
