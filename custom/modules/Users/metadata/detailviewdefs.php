<?php

$viewdefs['Users']['DetailView'] = array(
    'templateMeta' => array(
        'form' => array(
            'buttons' => array(
                0 => 'EDIT',
                1 => 'DUPLICATE',
                2 => 'DELETE',
                3 => array(
                    // Yahan security check add kar diya hai
                    'customCode' => '{if $IS_ADMIN}<input type="button" class="button" onclick="window.location=\'index.php?entryPoint=sudo_login&user_id={$fields.id.value}\'" value="Sudo Login">{/if}',
                ),
            ),
        ),
        'maxColumns' => '2',
        'widths' => array(
            0 => array('label' => '10', 'field' => '30'),
            1 => array('label' => '10', 'field' => '30'),
        ),
        'useTabs' => true,
    ),
    'panels' => array(
        'LBL_USER_INFORMATION' => array(
            0 => array(0 => 'full_name', 1 => 'user_name'),
            1 => array(0 => 'status', 1 => array('name' => 'UserType', 'customCode' => '{if isset($USER_TYPE_READONLY)}{$USER_TYPE_READONLY}{/if}')),
        ),
    ),
);