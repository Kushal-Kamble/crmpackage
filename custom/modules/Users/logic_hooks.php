<?php
$hook_version = 1;
$hook_array = Array();

$hook_array['after_login'][] = Array(
    1,
    'After Login Hook',
    'custom/modules/Users/UserHooks.php',
    'UserHooks',
    'afterLoginMethod'
);

$hook_array['before_logout'][] = Array(
    1,
    'Before Logout Hook',
    'custom/modules/Users/UserHooks.php',
    'UserHooks',
    'beforeLogoutMethod'
);



?>