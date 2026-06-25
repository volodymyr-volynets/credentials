<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Alias;

class Vaults extends \Numbers\Credentials\Credentials\Model\Vaults
{
    public $alias_model = true;
    public $options_map = [
        'c0_vault_name' => 'name',
    ];
    public $options_active = [];
}
