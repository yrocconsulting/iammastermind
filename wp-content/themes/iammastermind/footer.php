<?php
/**
 * Footer for WordPress-native pages.
 *
 * @package iammastermind
 */

echo '</div>'; // closes <div class="flex-1"> opened by the layout header.
echo iam_layout_footer( 'site', iam_lang() ); // phpcs:ignore WordPress.Security.EscapeOutput -- trusted theme file
wp_footer();
?>
</body></html>
