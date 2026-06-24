<?php
/**
 * templates/contact.html.php
 *
 * Expects: $errors (string[]), $success (bool)
 */
use JosJobs\Csrf;
?>

<h1>Contact Us</h1>

<?php if ($success): ?>
<div class="alert alert-success">
    <strong>Thank you!</strong> Your enquiry has been received. We will be in touch shortly.
</div>
<?php else: ?>

<?php if ($errors): ?>
<div class="alert alert-error">
    <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="post" action="/contact.php" class="form-standard">
    <?= Csrf::field() ?>

    <div class="form-group">
        <label for="first_name">First Name <span class="req">*</span></label>
        <input type="text" id="first_name" name="first_name" value="<?= e(old('first_name')) ?>" required>
    </div>

    <div class="form-group">
        <label for="surname">Surname <span class="req">*</span></label>
        <input type="text" id="surname" name="surname" value="<?= e(old('surname')) ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email Address <span class="req">*</span></label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required>
    </div>

    <div class="form-group">
        <label for="telephone">Telephone</label>
        <input type="tel" id="telephone" name="telephone" value="<?= e(old('telephone')) ?>">
    </div>

    <div class="form-group">
        <label for="enquiry">Enquiry <span class="req">*</span></label>
        <textarea id="enquiry" name="enquiry" rows="6" required><?= e(old('enquiry')) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Send Enquiry</button>
</form>
<?php endif; ?>
