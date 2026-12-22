<?php
if(!isset($Admin, $AdminToken, $PageTitle, $ActivePage))
{
    http_response_code(403);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - <?php echo adminEscape($PageTitle); ?></title>
    <link rel="stylesheet" href="../Design/admin.css">
</head>
<body>
    <div class="admin-shell">
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <img src="../Images/ems-logo.jpg" alt="EMSync" class="sidebar-logo">
                <div class="sidebar-title"><h2>EMSync</h2></div>
            </div>

            <div class="sidebar-menu">
                <a href="AdminDashboard.php" <?php if($ActivePage == "dashboard") echo 'class="active"'; ?>>Dashboard</a>
                <a href="AdminEmployeeDirectory.php" <?php if($ActivePage == "employees") echo 'class="active"'; ?>>Employee Directory</a>
                <a href="AdminTasks.php" <?php if($ActivePage == "tasks") echo 'class="active"'; ?>>Task Assignments</a>
                <a href="AdminNotices.php" <?php if($ActivePage == "notices") echo 'class="active"'; ?>>Notice Management</a>
                <a href="AdminProfile.php" <?php if($ActivePage == "profile") echo 'class="active"'; ?>>My Profile &amp; Security</a>
            </div>

            <div class="sidebar-footer">EMSync &copy; 2026</div>
        </div>

        <div class="admin-main">
            <div class="admin-topbar">
                <div class="topbar-user">
                    <img src="../Images/admin.png" alt="Admin">
                    <strong><?php echo adminEscape($Admin["FullName"]); ?> (Admin)</strong>
                </div>
                <div class="topbar-actions">
                    <form method="post" action="../../Controller/AdminLogoutController.php">
                        <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                        <input type="submit" value="Sign Out" class="logout-btn">
                    </form>
                </div>
            </div>

            <div class="page-content">
                <div class="page-header"><h1><?php echo adminEscape($PageTitle); ?></h1></div>

                <?php if($Message != "") { ?>
                    <p role="status"><?php echo adminEscape($Message); ?></p>
                <?php } ?>

