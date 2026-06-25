<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Model\Collection;

use Object\Collection;

class Templates extends Collection
{
    public $data = [
        'name' => 'C0 Templates',
        'model' => '\Numbers\Credentials\Credentials\Model\Templates',
        'pk' => ['c0_template_tenant_id', 'c0_template_id'],
        'details' => [
            '\Numbers\Credentials\Credentials\Model\Template\Details' => [
                'name' => 'C0 Template Details',
                'pk' => ['c0_templdet_tenant_id', 'c0_templdet_c0_template_id', 'c0_templdet_id'],
                'type' => '1M',
                'map' => ['c0_template_tenant_id' => 'c0_templdet_tenant_id', 'c0_template_id' => 'c0_templdet_c0_template_id']
            ]
        ]
    ];
}
