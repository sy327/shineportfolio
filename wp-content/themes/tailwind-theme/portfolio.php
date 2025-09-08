<?php
/* Template Name: Portfolioo Page */
get_header();
?>

<div id="portfolio-container">
    <?php
    $portfolio_file = get_template_directory() . '/next-build/portfolio.html';
    $fixed_file = get_template_directory() . '/next-build/portfolio-fixed.html';
    $fixed_url  = get_template_directory_uri() . '/next-build/portfolio-fixed.html';

    if (file_exists($portfolio_file)) {
        $html = file_get_contents($portfolio_file);

        // Fix _next asset paths and favicon to avoid data URL limitation
        $fixed_html = str_replace(
            ['"/_next/', '"/favicon.ico'],
            ['"' . get_template_directory_uri() . '/next-build/_next/', '"' . get_template_directory_uri() . '/next-build/favicon.ico'],
            $html
        );

        // Save the fixed HTML file
        file_put_contents($fixed_file, $fixed_html);

        // Output iframe
        echo '<iframe src="' . esc_url($fixed_url) . '" id="portfolio-iframe" style="width:100%; height:1000px; border:none;"></iframe>';

    } else {
        echo '<p>⚠ Portfolio page not found. Please build your Next.js project first.</p>';
    }
    ?>
</div>

<!-- Auto-adjust iframe height -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const iframe = document.getElementById('portfolio-iframe');
    iframe.onload = function() {
        try {
            const doc = iframe.contentDocument || iframe.contentWindow.document;
            iframe.style.height = doc.body.scrollHeight + "px";

            // Observe content changes to dynamically adjust height
            const observer = new MutationObserver(() => {
                iframe.style.height = doc.body.scrollHeight + "px";
            });
            observer.observe(doc.body, { childList: true, subtree: true });
        } catch(e) {
            console.warn("Cannot access iframe content for height adjustment:", e);
        }
    };
});
</script>

<?php get_footer(); ?>
