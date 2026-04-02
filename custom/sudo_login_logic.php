<?php
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

global $current_user;

// 1. Check karo ki login karne wala ADMIN hai ya nahi
if (!$current_user->is_admin) {
    // 📝 Log: Unauthorized attempt
    $GLOBALS['log']->fatal("SUDO ALERT: Unauthorized attempt by '" . $current_user->user_name . "' to use Sudo Login.");
    die("Bhai, sirf Admin hi Sudo Login kar sakta hai!");
}

// 2. Target User ID lo (URL se milegi)
$target_user_id = $_REQUEST['user_id'];

if (!empty($target_user_id)) {
    // 3. Target User ka data load karo
    $user = BeanFactory::getBean('Users', $target_user_id);

    if (!empty($user->id)) {
        // --- 📝 CUSTOM LOGGING START ---
        $admin_name = $current_user->user_name;
        $target_name = $user->user_name;
        
        // Hum FATAL use kar rahe hain taaki log file mein pakka dikhe
        $GLOBALS['log']->fatal("SUDO ACTION: Admin '$admin_name' (ID: {$current_user->id}) successfully logged into User '$target_name' (ID: $target_user_id)");
        // --- 📝 CUSTOM LOGGING END ---

        // 4. Session Swap Logic
        $_SESSION['authenticated_user_id'] = $user->id;
        $_SESSION['unique_key'] = $GLOBALS['sugar_config']['unique_key'];
        
        echo "<div style='font-family: Arial; text-align: center; margin-top: 50px;'>";
        echo "<h2>🚀 Sudo Login Successful</h2>";
        echo "<p>Admin <b>$admin_name</b> is now acting as <b>$target_name</b></p>";
        echo "</div>";
        echo "<script>window.location.href='index.php';</script>";
    } else {
        $GLOBALS['log']->fatal("SUDO ERROR: Admin '$current_user->user_name' tried to login but Target ID $target_user_id not found.");
        echo "User nahi mila!";
    }
} else {
    echo "URL mein user_id missing hai!";
}