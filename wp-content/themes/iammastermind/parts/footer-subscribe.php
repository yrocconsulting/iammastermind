<?php
/**
 * "Subscribe for updates" — site-wide signup at the top of the footer.
 * Posts to /api/contact as type "subscribe": stored in WordPress and sent to GHL
 * (tags: form-subscribe, subscriber, lang-en|es). Variant: 'site' or 'retreat'.
 *
 * @package iammastermind
 */

defined( 'ABSPATH' ) || exit;

$iam_retreat = isset( $iam_variant ) && 'retreat' === $iam_variant;
$iam_box     = $iam_retreat
	? 'tw:border-white/10 tw:bg-white/5'
	: 'tw:border-slate-200 tw:dark:border-white/5 tw:bg-white tw:dark:bg-[#0A101F]';
$iam_title   = $iam_retreat ? 'tw:text-[#F4F0EC]' : 'tw:text-slate-900 tw:dark:text-white';
$iam_text    = $iam_retreat ? 'tw:text-[#F4F0EC]/70' : 'tw:text-slate-500 tw:dark:text-slate-400';
$iam_accent  = $iam_retreat ? 'tw:text-[#C0875E]' : 'tw:text-[#BBA87A]';
$iam_input   = $iam_retreat
	? 'tw:bg-[#0d0c0b] tw:border-white/15 tw:text-[#F4F0EC] tw:placeholder:text-[#F4F0EC]/40 tw:focus:border-[#C0875E]'
	: 'tw:bg-slate-50 tw:dark:bg-[#020617] tw:border-slate-200 tw:dark:border-white/10 tw:text-slate-900 tw:dark:text-white tw:placeholder:text-slate-400 tw:focus:border-[#BBA87A]';
$iam_button  = $iam_retreat
	? 'tw:bg-[#C0875E] tw:text-[#0d0c0b]'
	: 'tw:bg-[#020617] tw:text-white tw:dark:bg-white tw:dark:text-[#020617]';
?>
<div id="subscribe" class="tw:relative tw:z-10 tw:mb-12 tw:rounded-3xl tw:border <?php echo esc_attr( $iam_box ); ?> tw:p-6 tw:md:p-8 tw:text-left">
	<form class="iam-lead-form tw:grid tw:grid-cols-1 tw:lg:grid-cols-[1fr_auto] tw:gap-6 tw:items-center" data-success="<?php echo esc_attr( iam_t( "You're subscribed. Watch your inbox for updates.", 'Te suscribiste. Revisa tu correo para recibir novedades.' ) ); ?>" data-error="<?php echo esc_attr( iam_t( 'Something went wrong. Please try again.', 'Ocurrió un error. Inténtalo de nuevo.' ) ); ?>" novalidate>
		<input type="hidden" name="type" value="subscribe">
		<input type="hidden" name="source" value="Subscribe for updates">
		<input type="hidden" name="lang" value="<?php echo esc_attr( iam_lang() ); ?>">
		<input type="text" name="website" tabindex="-1" autocomplete="off" class="tw:hidden" aria-hidden="true">
		<div>
			<p class="tw:text-[10px] tw:font-black tw:uppercase tw:tracking-[0.25em] <?php echo esc_attr( $iam_accent ); ?> tw:mb-2"><?php echo esc_html( iam_t( 'Stay in the loop', 'Mantente al día' ) ); ?></p>
			<h3 class="tw:text-xl tw:md:text-2xl tw:font-black tw:uppercase tw:tracking-tighter <?php echo esc_attr( $iam_title ); ?>"><?php echo esc_html( iam_t( 'Subscribe for updates', 'Suscríbete para recibir novedades' ) ); ?></h3>
			<p class="tw:mt-1 tw:text-sm <?php echo esc_attr( $iam_text ); ?>"><?php echo esc_html( iam_t( 'New programs, retreat dates, events and longevity news. Unsubscribe anytime.', 'Nuevos programas, fechas de retiros, eventos y novedades de longevidad. Cancela cuando quieras.' ) ); ?></p>
		</div>
		<div class="tw:flex tw:flex-col tw:sm:flex-row tw:gap-3 tw:w-full tw:lg:w-auto">
			<label class="tw:sr-only" for="iam-sub-name"><?php echo esc_html( iam_t( 'First name', 'Nombre' ) ); ?></label>
			<input id="iam-sub-name" type="text" name="name" autocomplete="given-name" placeholder="<?php echo esc_attr( iam_t( 'First name', 'Nombre' ) ); ?>" class="tw:w-full tw:sm:w-40 tw:px-5 tw:py-3.5 tw:rounded-full tw:border tw:focus:outline-none <?php echo esc_attr( $iam_input ); ?>">
			<label class="tw:sr-only" for="iam-sub-email"><?php echo esc_html( iam_t( 'Email', 'Correo electrónico' ) ); ?></label>
			<input id="iam-sub-email" type="email" name="email" required autocomplete="email" placeholder="<?php echo esc_attr( iam_t( 'your@email.com', 'tu@correo.com' ) ); ?>" class="tw:w-full tw:sm:w-64 tw:px-5 tw:py-3.5 tw:rounded-full tw:border tw:focus:outline-none <?php echo esc_attr( $iam_input ); ?>">
			<button type="submit" class="tw:shrink-0 tw:font-black tw:px-7 tw:py-3.5 tw:rounded-full tw:uppercase tw:tracking-tighter tw:text-sm tw:hover:scale-105 tw:transition-transform tw:disabled:opacity-60 <?php echo esc_attr( $iam_button ); ?>"><?php echo esc_html( iam_t( 'Subscribe', 'Suscribirme' ) ); ?></button>
		</div>
		<p class="iam-form-msg tw:lg:col-span-2 tw:text-sm tw:font-bold tw:empty:hidden" role="status" aria-live="polite"></p>
	</form>
</div>
<?php
iam_lead_form_script();
