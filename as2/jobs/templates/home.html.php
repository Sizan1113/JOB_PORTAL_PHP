<?php
/**
 * templates/home.html.php
 *
 * Expects: $latestJobs (Job[]), $closingSoon (Job[])
 * No database logic - both arrays were built by public/index.php.
 */
use JosJobs\Job;
?>

<section class="hero">
    <h1>Find Your Perfect Job</h1>
    <p>Browse hundreds of opportunities across all sectors.</p>
    <a href="/it.php" class="btn btn-primary">Browse Jobs</a>
</section>

<div class="home-grid">

    <section class="home-section">
        <h2>Latest Jobs</h2>
        <?php if ($latestJobs): ?>
        <ul class="job-list">
            <?php /** @var Job $job */ foreach ($latestJobs as $job): ?>
            <li class="job-card">
                <a href="/job-detail.php?id=<?= $job->id ?>">
                    <span class="job-title"><?= e($job->title) ?></span>
                </a>
                <span class="job-meta"><?= e($job->location) ?> &bull; <?= e((string) $job->categoryName) ?></span>
                <span class="closing">Closes: <?= e(formatDate($job->closingDate)) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>No jobs currently available. Check back soon.</p>
        <?php endif; ?>
    </section>

    <section class="home-section closing-soon">
        <h2>&#9200; Jobs Closing Soon</h2>
        <?php if ($closingSoon): ?>
        <ul class="job-list">
            <?php /** @var Job $job */ foreach ($closingSoon as $job): ?>
            <li class="job-card urgent">
                <a href="/job-detail.php?id=<?= $job->id ?>">
                    <span class="job-title"><?= e($job->title) ?></span>
                </a>
                <span class="job-meta"><?= e($job->location) ?></span>
                <span class="closing urgent-date">Closes: <?= e(formatDate($job->closingDate)) ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>No jobs closing soon.</p>
        <?php endif; ?>
    </section>

</div>
