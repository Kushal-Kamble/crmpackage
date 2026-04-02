<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

require_once 'include/entryPoint.php';

echo "<h2>BEAN CRUD OPERATION STARTED</h2>";

// ==========================
// 1️⃣ CREATE
// ==========================

$lead = BeanFactory::newBean('Leads');

$lead->first_name = "Bean";
$lead->last_name  = "Test";
$lead->phone_mobile = "7777777777";
$lead->email1 = "bean@test.com";

$lead->save();

$lead_id = $lead->id;

echo "CREATE SUCCESS - ID: " . $lead_id . "<br>";

// ==========================
// 2️⃣ READ
// ==========================

$readLead = BeanFactory::getBean('Leads', $lead_id);

echo "READ SUCCESS - Name: " . $readLead->first_name . " " . $readLead->last_name . "<br>";

// ==========================
// 3️⃣ UPDATE
// ==========================

$readLead->phone_mobile = "9999999999";
$readLead->save();

echo "UPDATE SUCCESS - New Phone: " . $readLead->phone_mobile . "<br>";

// ==========================
// 4️⃣ DELETE (Soft Delete)
// ==========================

$readLead->mark_deleted($lead_id);

echo "DELETE SUCCESS (Soft Deleted)<br>";

echo "<h3>BEAN CRUD COMPLETED</h3>";