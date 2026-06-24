<?php
/**
 * templates/footer.html.php
 *
 * Fixes Jo's requirement #1 (hardcoded "© 2017"). The current year is
 * computed once and passed in as a plain variable rather than the
 * template calling date() with hardcoded formatting logic, keeping
 * even trivial logic out of the view layer.
 */
$copyrightYear = $copyrightYear ?? date('Y');
?>
</main>
<footer>
    <div class="footer-inner">
        <p>&copy; <?= e((string) $copyrightYear) ?> Jo's Jobs. All rights reserved.</p>
        <nav>
            <a href="/index.php">Home</a> |
            <a href="/it.php">IT</a> |
            <a href="/hr.php">HR</a> |
            <a href="/sales.php">Sales</a> |
            <a href="/about.html">Careers Advice</a> |
            <a href="/contact.php">Contact</a> |
            <a href="/admin/index.php?page=login">Staff Login</a>
        </nav>
    </div>
</footer>
</body>
</html>
