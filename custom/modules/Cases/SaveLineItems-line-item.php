<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SaveLineItems {
    function saveNumbers($bean, $event, $arguments) {
        // Form se multiple numbers uthao
        if (isset($_POST['contact_no']) && is_array($_POST['contact_no'])) {
            $numbers = array_filter($_POST['contact_no']); 
            
            if (!empty($numbers)) {
                $formatted_list = implode(", ", $numbers);
                
                // ✅ Yahan '_c' lagana zaroori hai custom field ke liye
                $bean->contact_numbers_list_c = $formatted_list;
                
                $GLOBALS['log']->fatal("TASK 22 SUCCESS: Data saved in field: " . $formatted_list);
            }
        }
    }
}