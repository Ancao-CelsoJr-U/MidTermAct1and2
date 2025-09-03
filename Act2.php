<?php
// Activity 2: User Dashboard with Conditionals

echo "=== Task 1: Profile & Dynamic Messages (Ternaries) ===\n";

// Task 1 Variables
$username = "jane_doe";
$role = "member"; // try: administrator, moderator, member, guest
$isActive = true;
$isPremium = true;
$lastLoginDaysAgo = 1;

// Welcome message using ternary (admin vs normal user)
echo ($role === "administrator") ? "Welcome, Admin!\n" : "Welcome, $username!\n";

// Login message using ternary
echo ($lastLoginDaysAgo <= 1) ? "You logged in recently.\n\n" : "It's been $lastLoginDaysAgo days since your last login.\n\n";


echo "=== Task 2: Feature Access (If / Else If / Else) ===\n";

// Check if account is active first
if (!$isActive) {
    echo "❌ Your account is inactive. Please contact support.\n\n";
} else {
    // Role-based access
    if ($role === "administrator") {
        echo "✅ Full system access granted.\n\n";
    } elseif ($role === "moderator") {
        echo "✅ Access to Forum Management and Reports.\n";
        if ($isPremium) {
            echo "⭐ Premium tools enabled for moderator.\n\n";
        } else {
            echo "Upgrade to premium for extra tools.\n\n";
        }
    } elseif ($role === "member") {
        echo "✅ Access to Forum Posts and Profile Editor.\n";
        if ($isPremium) {
            echo "⭐ Premium content library unlocked!\n\n";
        } else {
            echo "Upgrade to premium to unlock exclusive content.\n\n";
        }
    } else {
        echo "👤 Guest access: Please register or login for more features.\n\n";
    }
}


echo "=== Task 3: Notification Preferences (Switch) ===\n";

// Notification preference
$notificationPreference = "email"; 
// try changing: email, sms, both, none, something else

switch ($notificationPreference) {
    case "email":
        echo "✉️ Email notifications are enabled.\n";
        break;
    case "sms":
        echo "📱 SMS notifications are enabled.\n";
        break;
    case "both":
        echo "🔔 Email + SMS notifications are enabled.\n";
        break;
    case "none":
        echo "🔕 Notifications are turned off.\n";
        break;
    default:
        echo "⚠️ Invalid notification preference selected.\n";
        break;
}
?>