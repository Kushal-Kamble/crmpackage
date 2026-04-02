<?php
$hook_version = 1;
$hook_array = Array();

$hook_array['before_save'][] = Array(
    1,
    'Before Save Hook',
    'custom/modules/Leads/LeadHooks.php',
    'LeadHooks',
    'beforeSaveMethod'
);

$hook_array['after_save'][] = Array(
    1,
    'After Save Hook',
    'custom/modules/Leads/LeadHooks.php',
    'LeadHooks',
    'afterSaveMethod'
);

$hook_array['process_record'][] = Array(
    1,
    'Process Record Hook',
    'custom/modules/Leads/LeadHooks.php',
    'LeadHooks',
    'processRecordMethod'
);

$hook_array['after_relationship_add'][] = Array(
    1,
    'After Relationship Add',
    'custom/modules/Leads/LeadHooks.php',
    'LeadHooks',
    'afterRelAdd'
);

$hook_array['after_relationship_delete'][] = Array(
    1,
    'After Relationship Delete',
    'custom/modules/Leads/LeadHooks.php',
    'LeadHooks',
    'afterRelDelete'
);