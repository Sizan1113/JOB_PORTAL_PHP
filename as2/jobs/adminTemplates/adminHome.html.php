<?php
/**
 * adminTemplates/adminHome.html.php
 *
 * Expects: $activeJobs, $archivedJobs, $categoryCount, $newEnquiries, $totalClients
 */
?>
<h1>Dashboard</h1>

<div class="stat-grid">
    <div class="stat-card"><span class="stat-num"><?= (int) $activeJobs ?></span><span class="stat-label">Active Jobs</span></div>
    <div class="stat-card"><span class="stat-num"><?= (int) $archivedJobs ?></span><span class="stat-label">Archived Jobs</span></div>
    <div class="stat-card"><span class="stat-num"><?= (int) $categoryCount ?></span><span class="stat-label">Categories</span></div>
    <div class="stat-card alert-card"><span class="stat-num"><?= (int) $newEnquiries ?></span><span class="stat-label">New Enquiries</span></div>
    <div class="stat-card"><span class="stat-num"><?= (int) $totalClients ?></span><span class="stat-label">Clients</span></div>
</div>

<div class="admin-quick-links">
    <a href="/admin/index.php?page=jobForm" class="btn btn-primary">+ Add Job</a>
    <a href="/admin/index.php?page=enquiries" class="btn btn-secondary">View Enquiries</a>
    <a href="/admin/index.php?page=clients" class="btn btn-secondary">View Clients</a>
</div>
