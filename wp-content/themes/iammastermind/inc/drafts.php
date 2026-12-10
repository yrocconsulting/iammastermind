<?php
/**
 * Draft mode for the new content (2026-11-25 direction update), and the
 * Member Login button.
 *
 * Until "Publish new sections" is ticked (Settings > I AM Mastermind, or
 * define( 'IAM_DRAFTS_LIVE', '1' )), visitors don't see the new pages, the
 * home/About additions or the menu items pointing to them. Logged-in editors
 * always see everything, so drafts can be reviewed on the live site.
 *
 * The Member Login button is hidden until a membership portal URL is set.
 *
 * @package iammastermind
 */

defined( 'ABSPATH' ) || exit;

/** Can the current visitor see draft content? */
function iam_drafts_visible() {
	return (bool) iam_opt( 'drafts_live' ) || current_user_can( 'edit_pages' );
}

/** Slugs of draft pages (page-<slug>.php templates). */
function iam_draft_page_slugs() {
	return array_values( array_diff( array_keys( iam_native_pages() ), iam_public_native_slugs() ) );
}

// Draft pages are "not found" for visitors.
add_action( 'wp', function () {
	if ( iam_drafts_visible() || ! is_page() ) {
		return;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( in_array( $slug, iam_draft_page_slugs(), true ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
} );

// Keep draft pages out of the XML sitemap while hidden.
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'page' === $post_type && ! iam_opt( 'drafts_live' ) ) {
		$ids = array();
		foreach ( iam_draft_page_slugs() as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) {
				$ids[] = $p->ID;
			}
		}
		$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $ids );
	}
	return $args;
}, 10, 2 );

// Remove draft items from the menu.
add_filter( 'iam_nav_items', function ( $items ) {
	if ( iam_drafts_visible() ) {
		return $items;
	}
	$out = array();
	foreach ( $items as $it ) {
		if ( ! empty( $it['draft'] ) ) {
			continue;
		}
		if ( ! empty( $it['links'] ) ) {
			$it['links'] = array_values( array_filter( $it['links'], function ( $l ) {
				return empty( $l['draft'] );
			} ) );
		}
		$out[] = $it;
	}
	return $out;
} );

// Remove draft sections from original pages.
add_filter( 'iam_snapshot_patches', function ( $patches ) {
	if ( iam_drafts_visible() ) {
		return $patches;
	}
	foreach ( $patches as $key => $list ) {
		$patches[ $key ] = array_values( array_filter( $list, function ( $p ) {
			return empty( $p['draft'] );
		} ) );
	}
	return $patches;
} );

/** Strip the Member Login buttons from header HTML while no portal is configured. */
function iam_maybe_hide_member_login( $html ) {
	if ( iam_opt( 'member_portal_url' ) || false === strpos( $html, 'href="/login"' ) ) {
		return $html;
	}
	return preg_replace( '#<a href="/login"[^>]*>\s*[^<]*\s*</a>#', '', $html );
}
