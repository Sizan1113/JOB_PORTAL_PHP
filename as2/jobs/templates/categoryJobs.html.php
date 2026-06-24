<?php
/**
 * templates/categoryJobs.html.php
 *
 * Shared template used by it.php, hr.php, sales.php, and category.php.
 * One template, reused for every category page, so a layout change
 * only ever needs to happen in one place.
 *
 * Expects: $categoryLabel (string), $jobs (Job[]), $titleSearch,
 *          $locationSearch, $currentPage, $totalPages, $totalResults
 */
use JosJobs\Job;
?>

<h1><?= e($categoryLabel) ?> Jobs</h1>

<form class="search-form" method="get" action="">
    <input type="text" name="title" placeholder="Job title..." value="<?= e($titleSearch) ?>">
    <input type="text" name="location" placeholder="Location..." value="<?= e($locationSearch) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="<?= e($_SERVER['PHP_SELF']) ?><?= isset($_GET['id']) ? '?id=' . (int) $_GET['id'] : '' ?>" class="btn btn-secondary">Reset</a>
</form>

<p class="results-count"><?= $totalResults ?> job<?= $totalResults !== 1 ? 's' : '' ?> found</p>

<?php if ($jobs): ?>
<ul class="job-list">
    <?php /** @var Job $job */ foreach ($jobs as $job): ?>
    <li class="job-card">
        <a href="/job-detail.php?id=<?= $job->id ?>">
            <span class="job-title"><?= e($job->title) ?></span>
        </a>
        <span class="job-meta">
            <?= e($job->location) ?>
            <?php if ($job->salary): ?> &bull; <?= e($job->salary) ?><?php endif; ?>
        </span>
        <span class="closing">Closes: <?= e(formatDate($job->closingDate)) ?></span>
    </li>
    <?php endforeach; ?>
</ul>

<?php if ($totalPages > 1): ?>
<nav class="pagination">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?<?= buildQueryString(['p' => $p]) ?>"
       class="<?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>

<?php else: ?>
<p>No <?= e($categoryLabel) ?> jobs match your search right now.</p>
<?php endif; ?>
