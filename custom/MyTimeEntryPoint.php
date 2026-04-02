<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

// ✅ India ka Timezone set kiya
date_default_timezone_set('Asia/Kolkata');

$date = new DateTime();

// 'r' format RFC 2822 hota hai, agar simple chahiye toh 'd-m-Y H:i:s' use kar sakte ho
echo "<h2>Bhai, abhi India mein time ye ho raha hai:</h2>";
echo "<h3>" . $date->format('d-m-Y h:i:s') . "</h3>";
echo "<h3>" . $date->format('D-M-Y h:i:s') . "</h3>";


// http://localhost/suitecrm/index.php?entryPoint=MyTimeEntryPoint