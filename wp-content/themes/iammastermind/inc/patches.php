<?php
/**
 * Additions to snapshot pages, inserted at render time.
 *
 * The snapshots stay exact copies of the original site (and can be re-synced);
 * new sections live in parts/*.php and are slotted in at anchor points here.
 * If an anchor is not found (e.g. after a re-sync changed the markup), the
 * addition is skipped and an HTML comment marks it, so nothing breaks.
 *
 * @package iammastermind
 */

defined( 'ABSPATH' ) || exit;

/** Render a template part to a string. $vars become local variables (prefixed iam_). */
function iam_part( $name, $vars = array() ) {
	foreach ( $vars as $k => $v ) {
		${'iam_' . $k} = $v;
	}
	ob_start();
	include IAM_THEME_DIR . '/parts/' . $name . '.php';
	return ob_get_clean();
}

/**
 * A layout's footer with the site-wide "Subscribe for updates" signup at the top.
 * Falls back to the plain footer if the anchor is missing.
 */
function iam_layout_footer( $layout, $lang ) {
	$html    = iam_file( "layouts/{$layout}/{$lang}.footer.html" );
	$anchors = array(
		'site'    => '<div class="max-w-7xl mx-auto px-4 md:px-8">',
		'retreat' => '<div class="relative z-10 max-w-7xl mx-auto px-8 md:px-12">',
	);
	if ( empty( $anchors[ $layout ] ) || ! apply_filters( 'iam_show_subscribe', true, $layout ) ) {
		return $html;
	}
	$pos = strpos( $html, $anchors[ $layout ] );
	if ( false === $pos ) {
		return $html . "\n<!-- iam subscribe skipped: anchor not found -->";
	}
	$pos += strlen( $anchors[ $layout ] );
	return substr( $html, 0, $pos ) . iam_part( 'footer-subscribe', array( 'variant' => $layout ) ) . substr( $html, $pos );
}

/**
 * Insert points per snapshot key. Each patch:
 *   'before' => exact substring to insert before (first occurrence), or
 *   'after_div' => [ container start substring, div start substring (nth match) ]:
 *                  insert after the end of that <div> element.
 */
function iam_snapshot_patches() {
	return apply_filters( 'iam_snapshot_patches', array(
		'index' => array(
			array( 'part' => 'home-doors', 'draft' => true, 'before' => '<section class="py-32 relative bg-[#020617] overflow-hidden">' ),
			array( 'part' => 'home-longevity', 'draft' => true, 'after_div' => array( '<section id="programs"', '<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">' ) ),
		),
		'about' => array(
			// After "Our Story", before the Mastermind Principle quote.
			array( 'part' => 'about-evolution', 'draft' => true, 'before' => '<section class="py-32 md:py-40 relative bg-[#020617] overflow-hidden">' ),
		),
	) );
}

/** End offset of the <div> element starting at $start (balanced div counting). */
function iam_div_end( $html, $start ) {
	$depth = 0;
	if ( ! preg_match_all( '#<(/?)div\b#', $html, $m, PREG_OFFSET_CAPTURE, $start ) ) {
		return false;
	}
	foreach ( $m[1] as $i => $slash ) {
		$depth += '' === $slash[0] ? 1 : -1;
		if ( 0 === $depth ) {
			return strpos( $html, '>', $m[0][ $i ][1] ) + 1;
		}
	}
	return false;
}

/** Apply this page's patches to its <main> HTML. */
function iam_apply_patches( $key, $html ) {
	$all = iam_snapshot_patches();
	if ( empty( $all[ $key ] ) ) {
		return $html;
	}
	foreach ( $all[ $key ] as $p ) {
		$pos = false;
		if ( isset( $p['before'] ) ) {
			$pos = strpos( $html, $p['before'] );
		} elseif ( isset( $p['after_div'] ) ) {
			$c = strpos( $html, $p['after_div'][0] );
			$d = false === $c ? false : strpos( $html, $p['after_div'][1], $c );
			$pos = false === $d ? false : iam_div_end( $html, $d );
		}
		if ( false === $pos ) {
			$html .= "\n<!-- iam patch '{$p['part']}' skipped: anchor not found -->";
			continue;
		}
		$html = substr( $html, 0, $pos ) . iam_part( $p['part'] ) . substr( $html, $pos );
	}
	return $html;
}
