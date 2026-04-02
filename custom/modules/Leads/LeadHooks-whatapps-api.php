<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

// Mailer class ko load karne ka sahi tarika
require_once('include/SugarPHPMailer.php');


function afterSaveMethod($bean, $event, $arguments) {

    $GLOBALS['log']->fatal("Lead Hook Triggered for: " . $bean->name);

    // 👉 Sirf new lead par run
    if (empty($bean->fetched_row['id'])) {

        // =========================
        // ✅ EMAIL (Already working)
        // =========================
        try {
            $mail = new SugarPHPMailer();
            $mail->setMailerForSystem();

            $mail->From = 'kushal.kamble1806@gmail.com';
            $mail->FromName = "CRM Welcome Team";
            $mail->Subject = "Welcome to Our CRM!";

            $mail->Body = "Hi " . $bean->first_name . ", Welcome!";

            if (!empty($bean->email1)) {
                $mail->addAddress($bean->email1);
            }

            $mail->send();

        } catch (Exception $e) {
            $GLOBALS['log']->fatal("Mailer Error: " . $e->getMessage());
        }

        // =========================
        // ✅ WHATSAPP API
        // =========================

        if (!empty($bean->phone_mobile)) {

            // Number format: 91XXXXXXXXXX
            $phone = "91" . preg_replace('/[^0-9]/', '', $bean->phone_mobile);

            $message = "Hi " . $bean->first_name . ", Welcome to our CRM!";

            $message = urlencode($message);

            $apikey = "YOUR_API_KEY"; // 👈 CallMeBot ka API key

            $url = "https://api.callmebot.com/whatsapp.php?phone=$phone&text=$message&apikey=$apikey";

            // CURL call
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $GLOBALS['log']->fatal("WhatsApp CURL Error: " . curl_error($ch));
            } else {
                $GLOBALS['log']->fatal("WhatsApp Message Sent: " . $response);
            }

            curl_close($ch);
        }
    }
}