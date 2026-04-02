<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SaveNumbers {
    function saveNumbers($bean, $event, $arguments) {
        // $_REQUEST se array uthao
        if (!empty($_POST['contact_no'])) {
            $numbers = $_POST['contact_no'];
            
            // Khali entries hatao aur comma se join karo
            $filtered_numbers = array_filter($numbers);
            $formatted = implode(", ", $filtered_numbers);

            // Database field mein save karo
            $bean->contact_numbers_list_c = $formatted;

            // Debugging ke liye log file mein likho
            $GLOBALS['log']->fatal("TASK 22 SUCCESS: Saved Numbers -> " . $formatted);
        }
    }
}