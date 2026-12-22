<?php
require_once "../../Controller/AdminNoticeController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Notice Management</title>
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
                <a href="AdminDashboard.php">Dashboard</a>
                <a href="AdminEmployeeDirectory.php">Employee Directory</a>
                <a href="AdminTasks.php">Task Assignments</a>
                <a href="AdminNotices.php" class="active">Notice Management</a>
                <a href="AdminProfile.php">My Profile &amp; Security</a>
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
                <div class="page-header"><h1>Notice Management</h1></div>

                <?php if($Message != "") { ?>
                    <p role="status"><?php echo adminEscape($Message); ?></p>
                <?php } ?>


                <form method="post" action="AdminNotices.php">
                    <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="notice_id" value="<?php echo (int)$NoticeID; ?>">
                    <fieldset>
                        <legend><?php echo $NoticeID > 0 ? "Edit Notice" : "Publish New Notice"; ?></legend>
                        <table class="form-table">
                            <tr>
                                <td><label for="title">Notice Title:</label></td>
                                <td>
                                    <input type="text" id="title" name="title" maxlength="150" value="<?php echo adminEscape($Title); ?>">
                                    <span class="nameError"><?php echo adminEscape($TitleError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="description">Notice Description:</label></td>
                                <td>
                                    <textarea id="description" name="description"><?php echo adminEscape($Description); ?></textarea>
                                    <span class="nameError"><?php echo adminEscape($DescriptionError); ?></span>
                                </td>
                            </tr>
                        </table>
                        <div class="form-buttons">
                            <input type="submit" value="<?php echo $NoticeID > 0 ? "Save Changes" : "Publish Notice"; ?>">
                            <?php if($NoticeID > 0) { ?>
                                <a href="AdminNotices.php" class="btn-primary">Cancel Edit</a>
                            <?php } else { ?>
                                <input type="reset" value="Reset">
                            <?php } ?>
                        </div>
                    </fieldset>
                </form>

                <div class="table-card">
                    <div class="table-toolbar"><strong>Published Notices</strong></div>
                    <table class="data-table">
                        <tr><th>Title and Description</th><th>Publisher</th><th>Published On</th><th>Actions</th></tr>
                        <?php if(empty($NoticeList)) { ?>
                            <tr><td colspan="4">No notices have been published.</td></tr>
                        <?php } ?>
                        <?php foreach($NoticeList as $Notice) { ?>
                            <tr>
                                <td>
                                    <strong><?php echo adminEscape($Notice["title"]); ?></strong>
                                    <p><?php echo nl2br(adminEscape($Notice["description"])); ?></p>
                                </td>
                                <td><?php echo adminEscape($Notice["publisher"]); ?><br><?php echo adminEscape($Notice["publisher_role"]); ?></td>
                                <td><?php echo adminEscape($Notice["created_at"]); ?></td>
                                <td>
                                    <?php if($Notice["admin_id"] !== null && (int)$Notice["admin_id"] == $AdminID) { ?>
                                        <a href="AdminNotices.php?edit=<?php echo (int)$Notice["notice_id"]; ?>" class="btn-primary btn-sm">Edit</a>
                                        <form method="post" action="AdminNotices.php" onsubmit="return confirm('Delete this notice?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="notice_id" value="<?php echo (int)$Notice["notice_id"]; ?>">
                                            <input type="submit" value="Delete" class="btn-sm">
                                        </form>
                                    <?php } else { ?>
                                        Read Only
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
