<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class SaveMobileLineItems {

    function saveNumbers($bean, $event, $arguments) {

        if (!empty($_POST['mobile_no']) && is_array($_POST['mobile_no'])) {

            $numbers = array_filter($_POST['mobile_no']);

            if (!empty($numbers)) {

                $formatted = implode(", ", $numbers);

                // Description me add karega
                $bean->description .= "\n--- Mobile Numbers ---\n" . $formatted;

                // 🔥 Total count log
                $GLOBALS['log']->fatal("KUSHAL MODULE: Total Numbers Received: " . count($numbers));

                // 🔥 Har number ka alag log
                foreach ($numbers as $key => $number) {

                    $GLOBALS['log']->fatal("KUSHAL MODULE: Saving/Updating Number [" . ($key+1) . "]: " . $number);
                }

            } else {
                $GLOBALS['log']->fatal("KUSHAL MODULE: Array received but empty after filtering.");
            }

        } else {
            $GLOBALS['log']->fatal("KUSHAL MODULE: No mobile_no found in POST.");
        }
    }
}