<?php
/**
 * loadTemplate.php
 *
 * The single function responsible for rendering a template fragment.
 * Every controller builds a plain $output array describing what the
 * page needs to display, then calls loadTemplate() with the fragment
 * path and that array. The fragment itself never queries the database
 * or talks to any Controller/class directly - it only ever reads the
 * variables handed to it here. This is what keeps presentation and
 * business logic cleanly separated throughout the project.
 */

declare(strict_types=1);

/**
 * Render a template fragment, optionally wrapped in a header/footer
 * layout.
 *
 * @param string $templateFile Absolute path to the fragment to render
 * @param array<string, mixed> $output Data made available to the template
 * @param string|null $headerFile Absolute path to a header fragment (optional)
 * @param string|null $footerFile Absolute path to a footer fragment (optional)
 */
function loadTemplate(
    string $templateFile,
    array $output = [],
    ?string $headerFile = null,
    ?string $footerFile = null
): void {
    // Every key of $output becomes a local variable inside the
    // included files, e.g. $output['jobs'] becomes $jobs.
    extract($output, EXTR_SKIP);

    if ($headerFile !== null) {
        require $headerFile;
    }

    require $templateFile;

    if ($footerFile !== null) {
        require $footerFile;
    }
}
