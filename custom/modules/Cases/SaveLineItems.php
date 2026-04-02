<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SaveLineItems {
    function saveNumbers($bean, $event, $arguments) {
        // 🔍 Check if numbers are coming from the form
        if (!empty($_POST['contact_no']) && is_array($_POST['contact_no'])) {
            
            $numbers = array_filter($_POST['contact_no']); // Khali entries remove karega
            
            if (!empty($numbers)) {
                $formatted_list = implode(", ", $numbers);
                
                // 📝 Description update
                $bean->description .= "\n--- Custom Contact Numbers ---\n" . $formatted_list;
                
                // 📝 Log: Ab ye FATAL log pakka dikhega
                $GLOBALS['log']->fatal("TASK 22: Found " . count($numbers) . " numbers. Saving: " . $formatted_list);
            }
        } else {
            $GLOBALS['log']->fatal("TASK 22: No contact_no found in POST request.");
        }
    }
}