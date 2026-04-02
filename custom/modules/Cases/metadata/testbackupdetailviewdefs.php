<?php
$viewdefs['Cases']['DetailView'] = array(
    'templateMeta' => array(
        'maxColumns' => '2',
        'widths' => array(
            0 => array('label' => '10', 'field' => '30'),
            1 => array('label' => '10', 'field' => '30'),
        ),
        'useTabs' => false,
    ),
    'panels' => array(
        'LBL_CASE_INFORMATION' => array(
            0 => array(
                0 => array('name' => 'case_number', 'label' => 'LBL_CASE_NUMBER'),
                1 => 'priority',
            ),
            1 => array(
                0 => 'status',
                1 => 'account_name',
            ),
            2 => array(
                0 => 'name',
            ),
            // 🚀 TASK 22: Yahan aayega multiple contact numbers ka data
            3 => array(
                0 => array(
                    'name' => 'contact_numbers_list_c',
                    'label' => 'Additional Contact Numbers',
                ),
            ),
            4 => array(
                0 => 'description',
            ),
        ),
    ),
);