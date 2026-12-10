<?php
/**
 * SEO and AI-search layer (see docs/AI-SEARCH-PLAN.md).
 *
 * Follows the entity model in yrocconsulting/ai-search-optimization-framework:
 * make I AM Mastermind and Abraham Carranza easy to identify, disambiguate and
 * trust, with one consistent structured-data graph and crawlable EN/ES pages.
 *
 *  - Language: every page has a crawlable Spanish URL (?lang=es) with hreflang
 *    alternates; Spanish pages keep ?lang=es on internal links.
 *  - Canonical URLs (no trailing slash for original pages), 301 for slash variants.
 *  - Open Graph / Twitter tags.
 *  - JSON-LD @graph: Organization, Person (founder), WebSite, WebPage,
 *    BreadcrumbList, FAQPage.
 *  - XML sitemap of every public page in both languages; no user/taxonomy lists.
 *  - robots.txt welcoming search and AI crawlers; /llms.txt summary for LLMs.
 *
 * @package iammastermind
 */

defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ facts */

/** The entity facts, in one place. Keep them identical everywhere the business appears. */
function iam_entity() {
	$home = untrailingslashit( home_url() );
	return apply_filters( 'iam_entity', array(
		'name'        => 'I AM Mastermind',
		'alt_names'   => array( 'IAM Mastermind', 'I Am Mastermind', '(IAM) Mastermind', 'The Institute of the Mind', 'El Instituto de la Mente' ),
		'slogan'      => array( 'Master Your Reality', 'Domina Tu Realidad' ),
		'description' => array(
			'I AM Mastermind is a bilingual (English and Spanish) institute for personal and business development founded by Abraham Carranza. It combines coaching programs, mastermind groups and transformational retreats in the Peruvian Amazon with applied neuroscience through its Alexandria Research & Development Center.',
			'I AM Mastermind es un instituto bilingüe (inglés y español) de desarrollo personal y empresarial fundado por Abraham Carranza. Combina programas de coaching, grupos mastermind y retiros transformacionales en la Amazonía peruana con neurociencia aplicada a través de su Centro Alexandria de Investigación y Desarrollo.',
		),
		'logo'        => 'https://res.cloudinary.com/dqaq65lmd/image/upload/v1776878847/LOGO-I-AM-MASTERMIND_rtkn2p.png',
		'share_image' => 'https://res.cloudinary.com/dqaq65lmd/image/upload/c_fill,w_1200,h_630,g_auto,f_jpg,q_auto/v1778614069/cover_video_coach_mastermind_xn5o2f.jpg',
		'email'       => 'support@iammastermind.com',
		'phone'       => '+1-432-231-7313',
		'street'      => '13029 Quaker Ave.',
		'city'        => 'Lubbock',
		'region'      => 'TX',
		'country'     => 'US',
		'hours'       => array( 'days' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), 'opens' => '08:00', 'closes' => '17:00' ),
		'area_served' => array( 'United States', 'Latin America', 'Spain' ),
		'sameAs'      => array(
			'https://www.instagram.com/iammastermindofficial/',
			'https://www.facebook.com/iammastermindofficial/',
			'https://www.youtube.com/channel/UC2EhxonlGELaMn9D753BLog',
			'https://twitter.com/MastermindIAM',
		),
		'knows_about' => array( 'Personal development', 'Business coaching', 'Executive coaching', 'Mastermind groups', 'Mindset coaching', 'Success principles', 'Applied neuroscience', 'Neurofeedback', 'QEEG brain mapping', 'Biohacking', 'Longevity', 'Transformational retreats', 'Regenerative leadership', 'Desarrollo personal', 'Coaching de negocios', 'Neurociencia aplicada' ),
		'twitter'     => '@MastermindIAM',
		'founder'     => array(
			'name'        => 'Abraham Carranza',
			'job'         => array( 'Founder & CEO, I AM Mastermind', 'Fundador y CEO, I AM Mastermind' ),
			'description' => array( 'Entrepreneur, business coach, speaker and investor; founder of I AM Mastermind and the Alexandria Research & Development Center.', 'Emprendedor, coach de negocios, conferencista e inversionista; fundador de I AM Mastermind y del Centro Alexandria de Investigación y Desarrollo.' ),
			'image'       => 'https://res.cloudinary.com/dqaq65lmd/image/upload/f_auto,q_auto/v1778710466/mastermind_coach_abraham_carranza_event_rng2ap.jpg',
			'url'         => iam_opt( 'drafts_live' ) ? $home . '/abraham-carranza/' : $home . '/about#meet-the-coach',
		),
	) );
}

/* ---------------------------------------------------------- page context */

/** Snapshot keys that only repeat another page (canonical points there instead). */
function iam_duplicate_keys() {
	return array(
		'blog/de-ingreso-anual-a-ingreso-mensual'       => 'blog',
		'blog/el-poder-de-la-armonia-en-los-negocios'   => 'blog',
		'blog/trabajar-sobre-tu-empresa-no-en-tu-empresa' => 'blog',
	);
}

/** Placeholder pages from the original build ("Sales page coming soon"): not indexed. */
function iam_thin_keys() {
	return array( 'programs/business-matrix-6266', 'programs/escalando-en-la-vida-3308', 'programs/mastery-lifestyle-3337', 'programs/matriz-de-negocios-269', 'programs/scaling-for-life-4150' );
}

/**
 * Better search titles/descriptions where the original build's were missing,
 * generic or in the wrong language. [title_en, title_es, desc_en, desc_es]
 * (empty string = keep the original). Facts only from the site's own pages.
 */
function iam_meta_overrides() {
	return array(
		'programs/scaling-for-life'  => array(
			'Scaling For Life: Daily Mastermind for Entrepreneurs | I AM Mastermind',
			'Escalando en la Vida: Mastermind Diario para Emprendedores | I AM Mastermind',
			'A daily live mastermind: one hour every weekday morning with driven entrepreneurs to think bigger, act with clarity and build momentum in life and business. Led by Abraham Carranza.',
			'Un mastermind diario en vivo: una hora cada mañana de lunes a viernes con emprendedores decididos para pensar en grande, actuar con claridad y crecer en la vida y los negocios. Dirigido por Abraham Carranza.',
		),
		'programs/business-matrix'   => array(
			'Business Matrix: Business Coaching Program for Entrepreneurs | I AM Mastermind',
			'Business Matrix (Matriz de Negocios): Programa de Coaching Empresarial | I AM Mastermind',
			'Business Matrix is a strategic growth program for entrepreneurs: weekly coaching, a proven success framework and a mastermind community to build structure, clarity and momentum in your business.',
			'Matriz de Negocios es un programa estratégico de crecimiento para emprendedores: coaching semanal, un marco de éxito comprobado y una comunidad mastermind para construir estructura, claridad y movimiento en tu negocio.',
		),
		'programs/mastery-lifestyle' => array(
			'Mastery Lifestyle: Personal Mastery Coaching Program | I AM Mastermind',
			'Mastery Lifestyle: Programa de Coaching de Maestría Personal | I AM Mastermind',
			'Mastery Lifestyle is a coaching program for living with intention, alignment and personal power: mastery over how you think, lead and live, guided by Abraham Carranza.',
			'Mastery Lifestyle es un programa de coaching para vivir con intención, alineación y poder personal: maestría sobre cómo piensas, lideras y vives, guiado por Abraham Carranza.',
		),
		'challenge'                  => array(
			'',
			'',
			'The 72-Hour Challenge: the exact habits and execution system to build your path to a six-figure income, from I AM Mastermind.',
			'',
		),
	);
}

/** Absolute URL for a snapshot key in a language. */
function iam_key_url( $key, $lang = 'en' ) {
	$url = 'index' === $key ? home_url( '/' ) : home_url( '/' . $key );
	return 'es' === $lang ? add_query_arg( 'lang', 'es', $url ) : $url;
}

/** <title> and description of a snapshot page (parsed from its head file). */
function iam_snapshot_meta( $key, $lang ) {
	static $cache = array();
	if ( isset( $cache[ "$lang/$key" ] ) ) {
		return $cache[ "$lang/$key" ];
	}
	$head  = (string) @file_get_contents( IAM_THEME_DIR . "/snapshots/{$lang}/{$key}.head.html" ); // phpcs:ignore
	$title = preg_match( '#<title>(.*?)</title>#s', $head, $m ) ? trim( html_entity_decode( $m[1], ENT_QUOTES ) ) : '';
	$desc  = preg_match( '#<meta name="description" content="([^"]*)"#', $head, $m ) ? html_entity_decode( $m[1], ENT_QUOTES ) : '';
	$ov    = iam_meta_overrides()[ $key ] ?? null;
	if ( $ov ) {
		$i     = 'es' === $lang ? 1 : 0;
		$title = $ov[ $i ] ?: $title;
		$desc  = $ov[ $i + 2 ] ?: $desc;
	}
	return $cache[ "$lang/$key" ] = array(
		'title'  => $title,
		'short'  => trim( preg_replace( '#\s*\|\s*(I AM Mastermind|I AM Retreats|The I AM Retreat)\s*$#i', '', $title ) ),
		'desc'   => $desc,
		'has_og' => false !== strpos( $head, 'og:title' ),
		'blog'   => false !== strpos( $head, '"BlogPosting"' ),
	);
}

/** Everything the head tags need about the current request. */
function iam_seo_context() {
	static $ctx = null;
	if ( null !== $ctx ) {
		return $ctx;
	}
	$lang = iam_lang();
	$key  = function_exists( 'iam_snapshot_key_for_request' ) ? iam_snapshot_key_for_request() : null;
	if ( $key && ! iam_wp_overrides_snapshot() ) {
		$canon_key = iam_duplicate_keys()[ $key ] ?? $key;
		$meta      = iam_snapshot_meta( $key, $lang );
		return $ctx = array(
			'key'     => $key,
			'lang'    => $lang,
			'url_en'  => iam_key_url( $canon_key, 'en' ),
			'url_es'  => iam_key_url( $canon_key, 'es' ),
			'title'   => $meta['title'],
			'short'   => $meta['short'] ?: get_bloginfo( 'name' ),
			'desc'    => $meta['desc'],
			'type'    => $meta['blog'] ? 'article' : 'website',
			'skip_og' => $meta['has_og'],
			'crumbs'  => iam_snapshot_breadcrumbs( $key, $lang ),
		);
	}
	if ( is_singular() ) {
		$url = get_permalink();
		$ctx = array(
			'key'     => null,
			'lang'    => $lang,
			'url_en'  => $url,
			'url_es'  => add_query_arg( 'lang', 'es', $url ),
			'title'   => wp_get_document_title(),
			'short'   => wp_strip_all_tags( function_exists( 'iam_current_native_page' ) && iam_current_native_page() ? iam_l( iam_current_native_page()[0] ) : get_the_title() ),
			'desc'    => function_exists( 'iam_meta_description' ) ? iam_meta_description() : '',
			'type'    => is_single() ? 'article' : 'website',
			'skip_og' => false,
			'crumbs'  => array(),
		);
		$ctx['crumbs'] = array( array( iam_t( 'Home', 'Inicio' ), home_url( '/' ) ), array( $ctx['short'], $url ) );
		return $ctx;
	}
	return $ctx = array();
}

/** Home > Section > Page, using each page's own title. */
function iam_snapshot_breadcrumbs( $key, $lang ) {
	$crumbs = array( array( 'es' === $lang ? 'Inicio' : 'Home', iam_key_url( 'index', $lang ) ) );
	if ( 'index' === $key ) {
		return $crumbs;
	}
	$manifest = iam_snapshot_manifest();
	$parts    = explode( '/', $key );
	$path     = '';
	foreach ( $parts as $p ) {
		$path = ltrim( $path . '/' . $p, '/' );
		if ( isset( $manifest[ $path ] ) ) {
			$crumbs[] = array( iam_snapshot_meta( $path, $lang )['short'] ?: ucfirst( $p ), iam_key_url( $path, $lang ) );
		}
	}
	return $crumbs;
}

/* -------------------------------------------------------------- language */

// Spanish pages: keep visitors (and crawlers) in Spanish by carrying ?lang=es on internal links.
add_action( 'template_redirect', function () {
	if ( is_admin() || is_feed() || 'es' !== iam_lang() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) { // phpcs:ignore
		return;
	}
	ob_start( 'iam_spanish_links' );
}, 0 );

/** Add lang=es to internal page links in rendered HTML. */
function iam_spanish_links( $html ) {
	$host = preg_quote( untrailingslashit( home_url() ), '#' );
	return preg_replace_callback(
		'#(<a\s[^>]*?href=")((?:' . $host . ')?/(?!/)[^"]*)(")#i',
		function ( $m ) {
			$url = $m[2];
			if ( preg_match( '#/(wp-|api/|feed)|\.(?:xml|txt|pdf|jpe?g|png|webp|svg|css|js|mp4)(?:[?\#]|$)|[?&]lang=#i', $url ) ) {
				return $m[0];
			}
			$frag = '';
			if ( false !== ( $p = strpos( $url, '#' ) ) ) {
				$frag = substr( $url, $p );
				$url  = substr( $url, 0, $p );
			}
			return $m[1] . $url . ( false === strpos( $url, '?' ) ? '?' : '&amp;' ) . 'lang=es' . $frag . $m[3];
		},
		$html
	);
}

/* --------------------------------------------------- canonical redirects */

// Original pages live without a trailing slash: 301 /about/ -> /about (keeps the query).
add_action( 'template_redirect', function () {
	$path = iam_request_path();
	$uri  = $_SERVER['REQUEST_URI'] ?? ''; // phpcs:ignore
	if ( '' === $path || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) { // phpcs:ignore
		return;
	}
	$raw = (string) wp_parse_url( $uri, PHP_URL_PATH );
	if ( '/' !== substr( $raw, -1 ) || ! isset( iam_snapshot_manifest()[ $path ] ) ) {
		return;
	}
	$q = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	wp_safe_redirect( home_url( '/' . $path ) . ( $q ? '?' . $q : '' ), 301 );
	exit;
}, 0 );

// Author archives would only expose admin usernames.
add_action( 'template_redirect', function () {
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );

/* ---------------------------------------------------------------- <head> */

remove_action( 'wp_head', 'rel_canonical' );

add_filter( 'wp_robots', function ( $robots ) {
	$key = function_exists( 'iam_snapshot_key_for_request' ) ? iam_snapshot_key_for_request() : null;
	if ( is_404() || is_search() || ( $key && in_array( $key, iam_thin_keys(), true ) ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );

/**
 * Clean a snapshot <head>: drop the original build's thin Organization block, fix
 * its dev-server URLs, and apply title/description overrides.
 */
function iam_seo_clean_head( $head, $key = '', $lang = 'en' ) {
	$head = preg_replace( '#<script type="application/ld\+json">\{"@context":"https://schema\.org","@type":"Organization".*?</script>#s', '', $head );
	$head = str_replace( 'http://localhost:4321', untrailingslashit( home_url() ), $head );
	if ( $key && isset( iam_meta_overrides()[ $key ] ) ) {
		$m    = iam_snapshot_meta( $key, $lang );
		$head = preg_replace( '#<title>.*?</title>#s', '<title>' . esc_html( $m['title'] ) . '</title>', $head, 1 );
		$head = preg_replace( '#<meta name="description" content="[^"]*"#', '<meta name="description" content="' . esc_attr( $m['desc'] ) . '"', $head, 1 );
	}
	return $head;
}

add_action( 'wp_head', function () {
	$c = iam_seo_context();
	if ( ! $c ) {
		return;
	}
	$e     = iam_entity();
	$self  = 'es' === $c['lang'] ? $c['url_es'] : $c['url_en'];
	$out   = array();
	$out[] = '<link rel="canonical" href="' . esc_url( $self ) . '">';
	$out[] = '<link rel="alternate" hreflang="en" href="' . esc_url( $c['url_en'] ) . '">';
	$out[] = '<link rel="alternate" hreflang="es" href="' . esc_url( $c['url_es'] ) . '">';
	$out[] = '<link rel="alternate" hreflang="x-default" href="' . esc_url( $c['url_en'] ) . '">';
	if ( empty( $c['skip_og'] ) ) {
		$og = array(
			'og:site_name'        => $e['name'],
			'og:type'             => $c['type'],
			'og:title'            => $c['short'],
			'og:description'      => $c['desc'] ?: iam_l( $e['description'] ),
			'og:url'              => $self,
			'og:image'            => $e['share_image'],
			'og:locale'           => 'es' === $c['lang'] ? 'es_LA' : 'en_US',
			'og:locale:alternate' => 'es' === $c['lang'] ? 'en_US' : 'es_LA',
		);
		foreach ( $og as $k => $v ) {
			$out[] = '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">';
		}
	}
	$out[] = '<meta name="twitter:card" content="summary_large_image">';
	$out[] = '<meta name="twitter:site" content="' . esc_attr( $e['twitter'] ) . '">';
	$out[] = '<script type="application/ld+json">' . wp_json_encode( iam_schema_graph( $c ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	echo implode( "\n", $out ) . "\n"; // phpcs:ignore -- escaped above
}, 2 );

/** One connected JSON-LD graph for the page. */
function iam_schema_graph( $c ) {
	$e     = iam_entity();
	$home  = home_url( '/' );
	$org   = $home . '#organization';
	$pers  = $home . '#abraham-carranza';
	$site  = $home . '#website';
	$lang  = 'es' === $c['lang'] ? 'es' : 'en';
	$self  = 'es' === $lang ? $c['url_es'] : $c['url_en'];
	$same  = array_values( array_filter( array_map( 'trim', preg_split( '/\s+/', (string) iam_opt( 'abraham_profiles' ) ) ) ) );
	$graph = array(
		array(
			'@type'         => array( 'Organization', 'ProfessionalService' ),
			'@id'           => $org,
			'name'          => $e['name'],
			'alternateName' => $e['alt_names'],
			'url'           => $home,
			'logo'          => array( '@type' => 'ImageObject', 'url' => $e['logo'] ),
			'image'         => $e['share_image'],
			'description'   => iam_l( $e['description'] ),
			'slogan'        => iam_l( $e['slogan'] ),
			'email'         => $e['email'],
			'telephone'     => $e['phone'],
			'address'       => array( '@type' => 'PostalAddress', 'streetAddress' => $e['street'], 'addressLocality' => $e['city'], 'addressRegion' => $e['region'], 'addressCountry' => $e['country'] ),
			'openingHoursSpecification' => array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $e['hours']['days'], 'opens' => $e['hours']['opens'], 'closes' => $e['hours']['closes'] ),
			'priceRange'    => '$$$',
			'areaServed'    => $e['area_served'],
			'knowsLanguage' => array( 'en', 'es' ),
			'knowsAbout'    => $e['knows_about'],
			'founder'       => array( '@id' => $pers ),
			'sameAs'        => $e['sameAs'],
			'contactPoint'  => array( '@type' => 'ContactPoint', 'contactType' => 'customer support', 'email' => $e['email'], 'telephone' => $e['phone'], 'availableLanguage' => array( 'English', 'Spanish' ) ),
		),
		array_filter( array(
			'@type'         => 'Person',
			'@id'           => $pers,
			'name'          => $e['founder']['name'],
			'jobTitle'      => iam_l( $e['founder']['job'] ),
			'description'   => iam_l( $e['founder']['description'] ),
			'image'         => $e['founder']['image'],
			'url'           => $e['founder']['url'],
			'worksFor'      => array( '@id' => $org ),
			'knowsLanguage' => array( 'en', 'es' ),
			'knowsAbout'    => array( 'Business coaching', 'Personal development', 'Applied neuroscience', 'Leadership', 'Longevity' ),
			'sameAs'        => $same ?: null,
		) ),
		array(
			'@type'      => 'WebSite',
			'@id'        => $site,
			'url'        => $home,
			'name'       => $e['name'],
			'inLanguage' => array( 'en', 'es' ),
			'publisher'  => array( '@id' => $org ),
		),
		array(
			'@type'       => 'WebPage',
			'@id'         => $self . '#webpage',
			'url'         => $self,
			'name'        => $c['title'] ?: $c['short'],
			'description' => $c['desc'],
			'inLanguage'  => $lang,
			'isPartOf'    => array( '@id' => $site ),
			'about'       => array( '@id' => $org ),
			'breadcrumb'  => array( '@id' => $self . '#breadcrumb' ),
		),
	);
	$items = array();
	foreach ( $c['crumbs'] as $i => $cr ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $cr[0], 'item' => $cr[1] );
	}
	$graph[] = array( '@type' => 'BreadcrumbList', '@id' => $self . '#breadcrumb', 'itemListElement' => $items );

	if ( ! empty( $c['key'] ) ) {
		$faq = IAM_THEME_DIR . "/snapshots/{$lang}/{$c['key']}.faq.json";
		if ( is_readable( $faq ) ) {
			$qa = json_decode( (string) file_get_contents( $faq ), true ); // phpcs:ignore
			if ( $qa ) {
				$graph[] = array(
					'@type'      => 'FAQPage',
					'@id'        => $self . '#faq',
					'inLanguage' => $lang,
					'mainEntity' => array_map( function ( $p ) {
						return array( '@type' => 'Question', 'name' => $p['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $p['a'] ) );
					}, $qa ),
				);
			}
		}
	}
	return array( '@context' => 'https://schema.org', '@graph' => apply_filters( 'iam_schema_graph', $graph, $c ) );
}

/* --------------------------------------------------------------- sitemap */

/** Public pages for the sitemap and llms.txt: [key|url, en title, en desc]. */
function iam_public_pages() {
	$pages = array();
	foreach ( array_keys( iam_snapshot_manifest() ) as $key ) {
		if ( isset( iam_duplicate_keys()[ $key ] ) || in_array( $key, iam_thin_keys(), true ) ) {
			continue;
		}
		$pages[] = array( 'key' => $key, 'en' => iam_key_url( $key, 'en' ), 'es' => iam_key_url( $key, 'es' ) );
	}
	if ( iam_opt( 'drafts_live' ) ) {
		foreach ( array_diff( array_keys( iam_native_pages() ), iam_public_native_slugs() ) as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) {
				$u       = get_permalink( $p );
				$pages[] = array( 'key' => null, 'slug' => $slug, 'en' => $u, 'es' => add_query_arg( 'lang', 'es', $u ) );
			}
		}
	}
	return $pages;
}

add_action( 'init', function () {
	if ( ! class_exists( 'WP_Sitemaps_Provider' ) ) {
		return;
	}
	/** Sitemap of every public page in English and Spanish. */
	class IAM_Sitemap_Provider extends WP_Sitemaps_Provider {
		public function __construct() {
			$this->name        = 'iam';
			$this->object_type = 'iam';
		}
		public function get_url_list( $page_num, $object_subtype = '' ) {
			$urls = array();
			foreach ( iam_public_pages() as $p ) {
				$urls[] = array( 'loc' => $p['en'] );
				$urls[] = array( 'loc' => $p['es'] );
			}
			return $urls;
		}
		public function get_max_num_pages( $object_subtype = '' ) {
			return 1;
		}
	}
	wp_register_sitemap_provider( 'iam', new IAM_Sitemap_Provider() );
}, 20 );

// The custom provider lists pages; drop WordPress' own pages, users and taxonomy lists.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['page'] );
	return $types;
} );

/* ------------------------------------------------------ robots / llms.txt */

add_filter( 'robots_txt', function ( $txt, $public ) {
	if ( ! $public ) {
		return $txt;
	}
	$bots = array( 'Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot', 'Applebot-Extended', 'DuckAssistBot', 'meta-externalagent' );
	$add  = "\n# Search engines and AI assistants are welcome.\n";
	foreach ( $bots as $b ) {
		$add .= "User-agent: {$b}\nAllow: /\nDisallow: /wp-admin/\nDisallow: /api/\n\n";
	}
	$add .= "# Plain-language summary for AI systems: " . home_url( '/llms.txt' ) . "\n";
	return $txt . $add;
}, 10, 2 );

add_action( 'parse_request', function () {
	if ( 'llms.txt' !== iam_request_path() ) {
		return;
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo iam_llms_txt(); // phpcs:ignore -- plain text
	exit;
}, 0 );

/** /llms.txt — who we are and where the key pages are, in plain Markdown. */
function iam_llms_txt() {
	$e   = iam_entity();
	$out = "# {$e['name']}\n\n> " . $e['description'][0] . "\n\n";
	$out .= "- Also known as: " . implode( ', ', $e['alt_names'] ) . "\n";
	$out .= "- Founder: {$e['founder']['name']} ({$e['founder']['job'][0]})\n";
	$out .= "- Languages: English and Spanish (every page is available in Spanish by adding ?lang=es)\n";
	$out .= "- Headquarters: {$e['street']}, {$e['city']}, {$e['region']}, United States (Mon-Fri 8 AM-5 PM Central); programs online for the United States and Latin America; retreats in the Peruvian Amazon\n";
	$out .= "- Contact: {$e['email']}, {$e['phone']}\n";
	$out .= "- Official profiles: " . implode( ', ', $e['sameAs'] ) . "\n\n";
	$groups = array(
		'Programs'  => '#^(programs|inner-circle|challenge)#',
		'Retreats and events' => '#^(retreats|events)#',
		'About'     => '#^(about|contact|index)$#',
		'Journal'   => '#^blog/#',
		'Research and longevity' => '#^(longevity|alexandria|abraham|speaker)#',
	);
	foreach ( $groups as $label => $rx ) {
		$lines = array();
		foreach ( iam_public_pages() as $p ) {
			$id = $p['key'] ?? $p['slug'];
			if ( ! preg_match( $rx, $id ) ) {
				continue;
			}
			if ( $p['key'] ) {
				$m = iam_snapshot_meta( $p['key'], 'en' );
				$t = $m['short'] ?: $id;
				$d = $m['desc'];
			} else {
				$n = iam_native_pages()[ $id ];
				$t = $n[0][0];
				$d = $n[1][0];
			}
			$lines[] = "- [{$t}]({$p['en']})" . ( $d ? ": {$d}" : '' );
		}
		if ( $lines ) {
			$out .= "## {$label}\n\n" . implode( "\n", $lines ) . "\n\n";
		}
	}
	return apply_filters( 'iam_llms_txt', $out );
}
