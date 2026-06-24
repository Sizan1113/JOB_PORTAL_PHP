<?php
/**
 * adminTemplates/footer.html.php
 */
$copyrightYear = $copyrightYear ?? date('Y');
?>
</main>
<footer class="admin-footer">
    <p>&copy; <?= e((string) $copyrightYear) ?> Jo's Jobs Admin Panel</p>
</footer>
</body>
</html>
