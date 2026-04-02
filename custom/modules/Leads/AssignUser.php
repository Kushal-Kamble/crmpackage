<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class AssignUser {
    function assign_based_on_role($bean, $event, $arguments) {
        // Logging start
        $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: Hook started for Lead: " . $bean->name);

        // Sirf naye records ke liye chalega
        if (!empty($bean->fetched_row['id'])) {
            $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: Existing record, skipping assignment.");
            return;
        }

        global $db;

        // Condition based on Lead Source
        if ($bean->lead_source == "Web Site") {
            $roleName = "Junior Sales";
        } elseif ($bean->lead_source == "Campaign") {
            $roleName = "Senior Sales";
        } else {
            $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: No matching Lead Source found: " . $bean->lead_source);
            return;
        }

        $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: Target Role is " . $roleName);

        // Database se users fetch karne ki query
        $query = "SELECT users.id, users.user_name FROM users 
                  INNER JOIN acl_roles_users aru ON users.id = aru.user_id 
                  INNER JOIN acl_roles ar ON aru.role_id = ar.id 
                  WHERE ar.name = '".$db->quote($roleName)."' 
                  AND users.deleted = 0 AND users.status = 'Active'";

        $result = $db->query($query);
        $users = array();
        while ($row = $db->fetchByAssoc($result)) {
            $users[] = $row['id'];
            $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: Found eligible user: " . $row['user_name']);
        }

        // Randomly assign user from the list
        if (!empty($users)) {
            $randomUser = $users[array_rand($users)];
            $bean->assigned_user_id = $randomUser;
            $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: Successfully assigned User ID: " . $randomUser);
        } else {
            $GLOBALS['log']->fatal("ASSIGNMENT LOGIC: No active users found for role " . $roleName);
        }
    }
}