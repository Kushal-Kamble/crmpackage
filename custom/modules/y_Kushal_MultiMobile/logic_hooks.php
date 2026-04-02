<?php
$hook_version = 1;
$hook_array = array();

$hook_array['before_save'][] = array(
    1,
    'Save Mobile Numbers',
    'custom/modules/y_Kushal_MultiMobile/SaveMobileLineItems.php',
    'SaveMobileLineItems',
    'saveNumbers'
);