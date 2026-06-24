<?php
/**
 * clientTemplates/accessDenied.html.php
 *
 * Shown when a client tries to view/edit a job they did not post
 * (Jo's requirement #8.3 - access control enforcement).
 */
?>
<div class="alert alert-error">
    <p>You do not have permission to access this job. You can only view or edit jobs that your own account has posted.</p>
</div>
<a href="/client/index.php?page=dashboard" class="btn btn-primary">Back to Dashboard</a>
