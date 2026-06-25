<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Credentials\Credentials\Controller;

use Object\Controller\Permission;

class PasswordDirectory extends Permission
{
    public function actionEdit()
    {
        // auto open all items
        $all_items = \Request::input('numbers_tree_id_directory_listing_tree_table_item_id_dir_type-1000');
        if ($all_items == null) {
            $_POST['numbers_tree_id_directory_listing_tree_table_item_id_dir_type-1000'] = 1;
        }
        // form
        $form = new \Numbers\Credentials\Credentials\Form\PasswordDirectory([
            'input' => \Request::input()
        ]);
        echo $form->render();
    }
}
