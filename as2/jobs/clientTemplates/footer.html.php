<?php
/**
 * clientTemplates/footer.html.php
 */
$copyrightYear = $copyrightYear ?? date('Y');
?>
</main>
<footer class="admin-footer">
    <p>&copy; <?= e((string) $copyrightYear) ?> Jo's Jobs Client Portal</p>
</footer>
</body>
</html>
