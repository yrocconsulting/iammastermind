<?php
/**
 * Self-hosted media.
 *
 * The original site served every image and video from Cloudinary accounts
 * owned by the previous team; those files were deleted. This layer swaps
 * each Cloudinary URL in the rendered HTML for a file uploaded to this
 * site's Media Library with the same name, so restoring media is just
 * "upload the files". Matching ignores case, punctuation, Cloudinary's
 * random 6-character suffix (Hero_Mastermind_Home_iufgpb.mp4 matches
 * hero-mastermind-home.mp4) and WordPress's -scaled / -1 suffixes.
 *
 * Tools > Site Media lists every file the site uses and which are missing.
 *
 * @package iammastermind
 */

defined( 'ABSPATH' ) || exit;

const IAM_CLD_PATTERN = '#https?:\\\\?/\\\\?/res\.cloudinary\.com(?:\\\\?/[^\s"\'()<>\\\\]*)+#';

/** Normalised match key for a file name or URL: "<name>.<img|vid|svg>". */
function iam_media_key( $name, $strip_cloudinary = false ) {
	$name = strtolower( rawurldecode( basename( strtok( $name, '?' ) ) ) );
	$ext  = '';
	if ( preg_match( '/\.([a-z0-9]{2,4})$/', $name, $m ) ) {
		$ext  = $m[1];
		$name = substr( $name, 0, -strlen( $m[0] ) );
	}
	if ( $strip_cloudinary ) {
		$name = preg_replace( '/_[a-z0-9]{6}$/', '', $name );
	} else {
		$name = preg_replace( '/-(scaled|\d{1,2})$/', '', $name );
	}
	$name = preg_replace( '/[^a-z0-9]+/', '', $name );
	if ( in_array( $ext, array( 'mp4', 'webm', 'mov', 'm4v' ), true ) ) {
		$type = 'vid';
	} elseif ( 'svg' === $ext ) {
		$type = 'svg';
	} else {
		$type = 'img'; // jpg/png/webp, and Cloudinary URLs with no extension.
	}
	return $name . '.' . $type;
}

/** Media Library files keyed by match key. Cached; rebuilt when media changes. */
function iam_media_map() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = get_option( 'iam_media_map' );
	if ( is_array( $map ) ) {
		$map += iam_media_theme_map();
		return $map;
	}
	$map  = array();
	$also = array(); // Same files keyed without a Cloudinary-style suffix.
	$ids = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC' ) );
	foreach ( $ids as $id ) {
		$file = get_attached_file( $id );
		$url  = wp_get_attachment_url( $id );
		if ( $file && $url ) {
			$map[ iam_media_key( $file ) ] = $url; // Newest upload wins.
			$also[ iam_media_key( preg_replace( '/-(scaled|\d{1,2})(\.[a-z0-9]+)$/i', '$2', $file ), true ) ] = $url;
		}
	}
	$map += $also;
	update_option( 'iam_media_map', $map, true );
	$map += iam_media_theme_map();
	return $map;
}

/**
 * Stand-in photos shipped with the theme (assets/media/restored/<original name>.jpg),
 * recovered from the previous WooCommerce site. Media Library uploads take priority.
 */
function iam_media_theme_map() {
	$map = array();
	foreach ( (array) glob( IAM_THEME_DIR . '/assets/media/restored/*.{jpg,png,webp}', GLOB_BRACE ) as $file ) {
		$map[ iam_media_key( $file, true ) ] = IAM_THEME_URI . '/assets/media/restored/' . rawurlencode( basename( $file ) );
	}
	return $map;
}

function iam_media_flush() {
	delete_option( 'iam_media_map' );
}
add_action( 'add_attachment', 'iam_media_flush' );
add_action( 'edit_attachment', 'iam_media_flush' );
add_action( 'delete_attachment', 'iam_media_flush' );

/** Replace Cloudinary URLs that have a local copy. */
function iam_localize_media( $html ) {
	$html = iam_favicons( $html );
	if ( false === strpos( $html, 'res.cloudinary.com' ) ) {
		return $html;
	}
	$map  = iam_media_map();
	$html = preg_replace_callback(
		IAM_CLD_PATTERN,
		function ( $m ) use ( $map ) {
			$url = str_replace( '\\/', '/', $m[0] );
			$key = iam_media_key( $url, true );
			if ( ! isset( $map[ $key ] ) ) {
				return $m[0];
			}
			$local = $map[ $key ];
			return ( $url !== $m[0] ) ? str_replace( '/', '\\/', $local ) : $local;
		},
		$html
	);
	return iam_media_fallbacks( $html );
}

/** One favicon set on every page (the copied pages had none, or a dead one). */
function iam_favicons( $html ) {
	$pos = stripos( $html, '</head>' );
	if ( false === $pos ) {
		return $html;
	}
	$base  = IAM_THEME_URI . '/assets/media/';
	$links = '<link rel="icon" href="' . esc_url( $base . 'favicon.ico' ) . '" sizes="48x48">'
		. '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $base . 'favicon-32.png' ) . '">'
		. '<link rel="apple-touch-icon" href="' . esc_url( $base . 'apple-touch-icon.png' ) . '">'
		. '<meta name="theme-color" content="#0b0b0d">';
	$head = preg_replace( '#<link\b[^>]*rel=["\'](?:shortcut )?(?:icon|apple-touch-icon)["\'][^>]*>\s*#i', '', substr( $html, 0, $pos ) );
	$head = preg_replace( '#<meta\b[^>]*name=["\']theme-color["\'][^>]*>\s*#i', '', $head );
	return $head . $links . "\n" . substr( $html, $pos );
}

// /favicon.ico (browsers and Google ask for it directly): serve ours, not WordPress's.
add_action( 'do_faviconico', function () {
	header( 'Content-Type: image/x-icon' );
	header( 'Cache-Control: public, max-age=604800' );
	readfile( IAM_THEME_DIR . '/assets/media/favicon.ico' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}, 1 );

// Wordpress admin and login screens too.
foreach ( array( 'admin_head', 'login_head' ) as $iam_hook ) {
	add_action( $iam_hook, function () {
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( IAM_THEME_URI . '/assets/media/favicon-32.png' ) . '">' . "\n";
	} );
}

/** Missing hero media that gets the brand image (hero-iam.jpg) instead of the plain gradient. */
const IAM_HERO_STANDIN = '#Hero_Mastermind_Home|hero_section_mastermind_aboutus|mastermind_programs_coaching|events_mastermind_hero_section#i';

/** Cloudinary accounts whose files were deleted. */
const IAM_DEAD_MEDIA = '#^https?://res\.cloudinary\.com/(dqaq65lmd|dkvltwyfh|dafgrwsfc)/#';

function iam_media_dead( $url ) {
	return (bool) preg_match( IAM_DEAD_MEDIA, html_entity_decode( (string) $url ) );
}

/**
 * Stand-ins for files that are still missing, so pages don't show broken
 * images: a text wordmark for the logo, a dark gradient for photos and
 * video posters, and no source for videos (their scripts keep working).
 * Each disappears on its own once the real file is uploaded.
 */
function iam_media_fallbacks( $html ) {
	if ( false === strpos( $html, 'res.cloudinary.com' ) ) {
		return $html;
	}
	$fallback = IAM_THEME_URI . '/assets/media/fallback.svg';
	$hero     = IAM_THEME_URI . '/assets/media/hero-iam.jpg';

	// CSS background images (e.g. the Events hero).
	$html = preg_replace_callback(
		'#url\(\s*([\'"]?)(https?://res\.cloudinary\.com/[^\'")\s]+)\1\s*\)#i',
		function ( $m ) use ( $fallback, $hero ) {
			if ( ! iam_media_dead( $m[2] ) ) {
				return $m[0];
			}
			return "url('" . esc_url( preg_match( IAM_HERO_STANDIN, $m[2] ) ? $hero : $fallback ) . "')";
		},
		$html
	);

	// Images (the logo becomes a text wordmark).
	$html = preg_replace_callback(
		'#<img\b[^>]*>#i',
		function ( $m ) use ( $fallback ) {
			$tag = $m[0];
			if ( ! preg_match( '#\ssrc="([^"]+)"#', $tag, $src ) || ! iam_media_dead( $src[1] ) ) {
				return $tag;
			}
			$emblem = esc_url( IAM_THEME_URI . '/assets/media/logo-emblem.png' );
			$is_logo = preg_match( '#\salt="([^"]*)"#', $tag, $alt ) && preg_match( '/\blogo\b/i', $alt[1] );
			if ( $is_logo && false === stripos( $src[1], 'LOGO-I-AM-MASTERMIND' ) ) {
				// Retreat brand mark: the laurel emblem, keeping the original sizing and filters.
				return preg_replace( '#\ssrc="[^"]+"#', ' src="' . $emblem . '"', $tag );
			}
			if ( $is_logo || false !== stripos( $src[1], 'LOGO-I-AM-MASTERMIND' ) ) {
				// Main logo: laurel emblem + "I AM MASTERMIND" wordmark, both following the original's color filters.
				preg_match( '#\sclass="([^"]*)"#', $tag, $cls );
				$cls  = isset( $cls[1] ) ? $cls[1] : '';
				$fx   = trim( preg_replace( '/\s+/', ' ', preg_replace( '/(^|\s)([a-z]+:)?(h-\d+|w-auto|object-contain|drop-shadow-xl)(?=\s|$)/', '$1', $cls ) ) );
				$img  = '<img src="' . $emblem . '" alt="" aria-hidden="true" width="30" height="30" class="' . esc_attr( $fx ) . '" style="height:30px;width:30px;object-fit:contain">';
				$word = '<span class="' . esc_attr( $fx ) . '" style="font-weight:800;letter-spacing:.18em;font-size:14px;line-height:1;white-space:nowrap;color:#bba87a">I AM MASTERMIND</span>';
				return '<span role="img" aria-label="I AM Mastermind" style="display:inline-flex;align-items:center;gap:10px">' . $img . $word . '</span>';
			}
			$tag = preg_replace( '#\ssrcset="[^"]*"#', '', $tag );
			return preg_replace( '#\ssrc="[^"]+"#', ' src="' . esc_url( $fallback ) . '"', $tag );
		},
		$html
	);

	// Social share images.
	$html = preg_replace_callback(
		'#<meta\b[^>]*(?:property|name)="(?:og:image|twitter:image)(?::secure_url)?"[^>]*>#i',
		function ( $m ) {
			return preg_match( '#content="([^"]+)"#', $m[0], $c ) && iam_media_dead( $c[1] )
				? str_replace( $c[1], esc_url( IAM_THEME_URI . '/assets/media/og-image.jpg' ), $m[0] )
				: $m[0];
		},
		$html
	);

	// Videos: drop missing sources, give them a poster.
	$html = preg_replace_callback(
		'#<video\b[^>]*>.*?</video>#is',
		function ( $m ) use ( $fallback, $hero ) {
			$block = preg_replace_callback(
				'#<source\b[^>]*>#i',
				function ( $s ) {
					return preg_match( '#src="([^"]+)"#', $s[0], $u ) && iam_media_dead( $u[1] ) ? '' : $s[0];
				},
				$m[0]
			);
			$open = substr( $block, 0, strpos( $block, '>' ) + 1 );
			$new  = $open;
			if ( preg_match( '#\ssrc="([^"]+)"#', $new, $u ) && iam_media_dead( $u[1] ) ) {
				$new = str_replace( $u[0], '', $new );
			}
			$missing = ( $block !== $m[0] || $open !== $new ) && ! preg_match( '#\ssrc="#', $new ) && ! preg_match( '#<source\b#i', $block );
			$poster  = $fallback;
			if ( $missing && preg_match( IAM_HERO_STANDIN, $m[0] ) ) {
				$poster = $hero; // Brand image for the main heroes.
			}
			if ( preg_match( '#\sposter="([^"]+)"#', $new, $p ) ) {
				if ( iam_media_dead( $p[1] ) ) {
					$new = str_replace( $p[0], ' poster="' . esc_url( $poster ) . '"', $new );
				}
			} elseif ( $missing ) {
				$new = preg_replace( '#^<video\b#i', '<video poster="' . esc_url( $poster ) . '"', $new );
			}
			if ( $missing && $poster === $fallback ) {
				$new = preg_replace( '#(class="[^"]*?)(?<![:\w-])opacity-\d+#', '$1', $new ); // Full-strength backdrop so text stays readable.
			}
			if ( $missing ) {
				$new = preg_replace( '#\s(autoplay|preload="[^"]*")#i', '', $new );
			}
			return $new . substr( $block, strlen( $open ) );
		},
		$html
	);
	return $html;
}

add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}
	ob_start( 'iam_localize_media' );
}, -1 );

/** Every Cloudinary file the theme references: key => [ file name, url, places used ]. */
function iam_media_required() {
	$out = array();
	$it  = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( IAM_THEME_DIR, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $it as $f ) {
		if ( ! preg_match( '/\.(html|php|json)$/', $f->getFilename() ) || false !== strpos( $f->getPathname(), '/tools/' ) ) {
			continue;
		}
		$src = file_get_contents( $f->getPathname() ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( false === strpos( $src, 'res.cloudinary.com' ) || ! preg_match_all( IAM_CLD_PATTERN, $src, $mm ) ) {
			continue;
		}
		foreach ( $mm[0] as $u ) {
			$u    = str_replace( '\\/', '/', $u );
			$name = basename( strtok( $u, '?' ) );
			if ( '' === $name || false !== strpos( $name, ',' ) ) {
				continue; // Bare transformation prefix, not a file.
			}
			$key = iam_media_key( $u, true );
			if ( ! isset( $out[ $key ] ) ) {
				$out[ $key ] = array( 'name' => $name, 'url' => $u, 'uses' => array() );
			}
			$where = str_replace( IAM_THEME_DIR . '/', '', $f->getPathname() );
			$where = preg_replace( '#^snapshots/(en|es)/|\.(head|main|tail)\.html$#', '', $where );
			$out[ $key ]['uses'][ 'index' === $where ? 'home' : $where ] = true;
		}
	}
	ksort( $out );
	return $out;
}

add_action( 'admin_menu', function () {
	add_management_page( 'Site Media', 'Site Media', 'upload_files', 'iam-media', 'iam_media_page' );
} );

function iam_media_page() {
	$map   = iam_media_map();
	$req   = iam_media_required();
	$found = count( array_intersect_key( $req, $map ) );
	echo '<div class="wrap"><h1>Site Media</h1>';
	echo '<p>The site\'s images and videos used to come from the previous team\'s Cloudinary account, and those files have been deleted. Upload each file below to <a href="' . esc_url( admin_url( 'media-new.php' ) ) . '">Media &rarr; Add New</a> and the site uses it right away. File names only need to roughly match (case, spaces, dashes and the short random code at the end don\'t matter).</p>';
	printf( '<p><strong>%d of %d restored.</strong></p>', (int) $found, count( $req ) );
	echo '<table class="widefat striped"><thead><tr><th>Status</th><th>File</th><th>Used on</th></tr></thead><tbody>';
	foreach ( $req as $key => $r ) {
		$ok = isset( $map[ $key ] );
		printf(
			'<tr><td>%s</td><td><code>%s</code></td><td>%s</td></tr>',
			$ok ? '<span style="color:#008a20">&#10003; restored</span>' : '<span style="color:#b32d2e">missing</span>',
			esc_html( $r['name'] ),
			esc_html( implode( ', ', array_slice( array_keys( $r['uses'] ), 0, 6 ) ) . ( count( $r['uses'] ) > 6 ? ', …' : '' ) )
		);
	}
	echo '</tbody></table></div>';
}
