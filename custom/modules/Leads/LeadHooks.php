<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

// Mailer class ko load karne ka sahi tarika
require_once('include/SugarPHPMailer.php');

class LeadHooks {

    // 1. BEFORE SAVE: Description update karne ke liye
    function beforeSaveMethod($bean, $event, $arguments) {
        $bean->description = "Updated before saving at " . date('Y-m-d H:i:s');
    }

    // 2. AFTER SAVE: Yahan Mail aur Logging dono honge
    function afterSaveMethod($bean, $event, $arguments) {
        
        // Log hamesha chalega
        $GLOBALS['log']->fatal("Lead Hook Triggered for: " . $bean->name);

        // --- TASK: CREATE PAR MAIL BHEJNA ---
        // Agar fetched_row khali hai, iska matlab naya record create hua hai
        if (empty($bean->fetched_row['id'])) {
            
            $GLOBALS['log']->fatal("Condition Met: New Lead Created. Sending Mail...");

            try {
                $mail = new SugarPHPMailer();
                $mail->setMailerForSystem();

                $mail->From = 'kushal.kamble1806@gmail.com'; 
                $mail->FromName = "CRM Welcome Team";
                $mail->Subject = "Welcome to Our CRM!";
                
                // Mail Content
                $mail->Body = "Hi " . $bean->first_name . ",\n\nThank you for registering. Your Lead ID is: " . $bean->id;

                // Email check karke add karo
                if (!empty($bean->email1)) {
                    $mail->addAddress($bean->email1);
                } else {
                    $mail->addAddress('kushal.kamble1806@gmail.com'); // Fallback
                }

                if (!$mail->send()) {
                    $GLOBALS['log']->fatal("Mail Error: " . $mail->ErrorInfo);
                } else {
                    $GLOBALS['log']->fatal("Welcome Mail Sent Successfully!");
                }
            } catch (Exception $e) {
                $GLOBALS['log']->fatal("Mailer Exception: " . $e->getMessage());
            }
        }

        // --- TASK: CONVERTED PAR NOTIFICATION ---
        if (!empty($bean->fetched_row['status']) 
            && $bean->fetched_row['status'] != 'Converted' 
            && $bean->status == 'Converted') {
            
            $GLOBALS['log']->fatal("Lead Status changed to Converted: " . $bean->name);
            // Yahan tum apna converted wala mail logic bhi daal sakte ho
        }
    }

    // 3. PROCESS RECORD: List view mein star dikhane ke liye
    function processRecordMethod($bean, $event, $arguments) {
        if (!empty($bean->name) && strpos($bean->name, '⭐') === false) {
            $bean->name = "⭐ " . $bean->name;
        }
    }

    // 4. RELATIONSHIP HOOKS
    function afterRelAdd($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Relationship Added to Lead ID: " . $bean->id);
    }

    function afterRelDelete($bean, $event, $arguments) {
        $GLOBALS['log']->fatal("Relationship Removed from Lead ID: " . $bean->id);
    }
}