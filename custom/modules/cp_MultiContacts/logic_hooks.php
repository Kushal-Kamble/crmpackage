<?php
$hook_version = 1;
$hook_array = array();

$hook_array['before_save'][] = array(
    1,
    'Save Multiple Contact Numbers',
    'custom/modules/cp_MultiContacts/SaveNumbers.php',
    'SaveNumbers',
    'saveNumbers'
);