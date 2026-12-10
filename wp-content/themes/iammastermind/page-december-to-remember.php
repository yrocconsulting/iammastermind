<?php
/**
 * A December to Remember — register for a month of Club Society classes and
 * get the Zoom link. Logic in inc/december.php.
 *
 * @package iammastermind
 */

get_header();
$iam_open = iam_dtr_open();
$iam_cls  = iam_dtr_classes();
?>
<main class="tw:bg-white tw:dark:bg-[#020617] selection:bg-[#BBA87A] selection:text-white">
	<?php
	iam_hero( array(
		'badge'   => iam_t( 'December 2026', 'Diciembre 2026' ),
		'eyebrow' => iam_t( 'The art of prompting reality & manifestation 2027', 'El arte de programar la realidad y la manifestación 2027' ),
		'title'   => iam_t( 'A December', 'Un Diciembre' ),
		'accent'  => iam_t( 'to Remember', 'para Recordar' ),
		'text'    => iam_t( 'Start 2027 already moving. Join Abraham Carranza and Club Society live on Zoom every weekday morning for the whole month of December.', 'Empieza 2027 ya en movimiento. Únete a Abraham Carranza y a Club Society en vivo por Zoom cada mañana de lunes a viernes durante todo diciembre.' ),
		'actions' => $iam_open ? array( array( iam_t( 'Get my access', 'Obtener mi acceso' ), '#register', true ) ) : array(),
	) );
	?>

	<section class="tw:py-20 tw:md:py-28">
		<div class="tw:max-w-5xl tw:mx-auto tw:px-4 tw:md:px-8">
			<?php iam_heading( iam_t( 'Monday to Friday', 'Lunes a viernes' ), iam_t( 'Two classes,', 'Dos clases,' ), iam_t( 'every morning', 'cada mañana' ), iam_t( 'Choose the class in your language. Same link every day, all month long. Times are Central Time (Texas).', 'Elige la clase en tu idioma. El mismo enlace cada día, todo el mes. Horario del centro (Texas).' ) ); ?>
			<div class="tw:grid tw:grid-cols-1 tw:md:grid-cols-2 tw:gap-6">
				<?php
				iam_card( 'calendar', $iam_cls['en'][2] . ' · ' . iam_t( 'English', 'Inglés' ), iam_t( 'Club Society in English. Mindset, manifestation and the habits that make 2027 your year.', 'Club Society en inglés. Mentalidad, manifestación y los hábitos que harán de 2027 tu año.' ) );
				iam_card( 'sparkles', $iam_cls['es'][3] . ' · ' . iam_t( 'Spanish', 'Español' ), iam_t( 'Club Society en Español. The same work, in Spanish, right after the English class.', 'Club Society en español. El mismo trabajo, en español, justo después de la clase en inglés.' ) );
				?>
			</div>
		</div>
	</section>

	<section id="register" class="tw:scroll-mt-32 tw:py-20 tw:md:py-28 tw:bg-slate-50 tw:dark:bg-[#030712] tw:border-t tw:border-slate-200 tw:dark:border-white/5">
		<div class="tw:max-w-3xl tw:mx-auto tw:px-4 tw:md:px-8">
			<?php if ( ! $iam_open ) : ?>
				<?php iam_heading( iam_t( 'Registration closed', 'Registro cerrado' ), iam_t( 'This event', 'Este evento' ), iam_t( 'has ended', 'ha terminado' ), iam_t( 'Thank you to everyone who joined us in December. Subscribe at the bottom of the page to hear about the next one.', 'Gracias a todos los que nos acompañaron en diciembre. Suscríbete al final de la página para enterarte del próximo.' ) ); ?>
			<?php else : ?>
				<div id="dtr-form">
					<?php
					iam_heading( iam_t( 'Free access', 'Acceso gratuito' ), iam_t( 'Claim your', 'Obtén tu' ), iam_t( 'Zoom link', 'enlace de Zoom' ), iam_t( 'Tell us where to reach you and what you want 2027 to bring. Your link appears right away and we email it to you too.', 'Dinos cómo contactarte y qué quieres lograr en 2027. Tu enlace aparece al instante y también te lo enviamos por correo.' ) );
					iam_lead_form( array(
						'type'    => IAM_DTR_TYPE,
						'source'  => 'A December to Remember',
						'submit'  => iam_t( 'Get my Zoom link', 'Obtener mi enlace de Zoom' ),
						'success' => iam_t( "You're in!", '¡Ya estás dentro!' ),
						'fields'  => array(
							array( 'name', iam_t( 'Full name', 'Nombre completo' ), 'text', true ),
							array( 'email', iam_t( 'Email', 'Correo electrónico' ), 'email', true ),
							array( 'phone', iam_t( 'Phone number', 'Teléfono' ), 'tel', true ),
							array(
								'class',
								iam_t( 'Your class', 'Tu clase' ),
								'select',
								true,
								array(
									'en' => $iam_cls['en'][2] . ' — ' . iam_t( 'Club Society English', 'Club Society en inglés' ),
									'es' => $iam_cls['es'][3] . ' — ' . iam_t( 'Club Society Spanish', 'Club Society en español' ),
								),
								true,
								iam_lang(),
							),
							array( 'goal', iam_t( 'Your #1 goal for 2027', 'Tu meta #1 para 2027' ), 'textarea', true ),
							array( 'consent', iam_t( 'I agree to receive emails and text messages from I AM Mastermind about these classes and future events. Message and data rates may apply. Reply STOP to opt out at any time.', 'Acepto recibir correos y mensajes de texto de I AM Mastermind sobre estas clases y futuros eventos. Pueden aplicar tarifas de mensajes y datos. Responde STOP para cancelar en cualquier momento.' ), 'checkbox', true ),
						),
					) );
					?>
				</div>

				<div id="dtr-access" class="tw:hidden tw:text-center" tabindex="-1">
					<p class="tw:text-[#BBA87A] tw:font-black tw:text-xs tw:uppercase tw:tracking-[0.3em] tw:mb-4"><?php echo esc_html( iam_t( "You're in", 'Ya estás dentro' ) ); ?></p>
					<h2 class="tw:text-4xl tw:md:text-5xl tw:font-black tw:uppercase tw:tracking-tighter tw:text-[#020617] tw:dark:text-white tw:mb-6"><?php echo esc_html( iam_t( 'See you in class', 'Nos vemos en clase' ) ); ?></h2>
					<p class="tw:text-lg tw:text-slate-600 tw:dark:text-slate-300 tw:mb-2"><strong data-dtr="class"></strong></p>
					<p class="tw:text-slate-500 tw:dark:text-slate-400 tw:mb-10"><?php echo esc_html( iam_t( 'Monday to Friday at', 'De lunes a viernes a las' ) ); ?> <span data-dtr="time"></span> <?php echo esc_html( iam_t( 'Central Time, all December.', 'hora del centro, todo diciembre.' ) ); ?></p>
					<a data-dtr="link" href="#" target="_blank" rel="noopener" class="tw:inline-flex tw:justify-center tw:items-center tw:gap-2 tw:bg-[#BBA87A] tw:text-[#020617] tw:font-black tw:px-10 tw:py-5 tw:rounded-full tw:uppercase tw:tracking-tighter tw:hover:scale-105 tw:transition-transform"><?php echo esc_html( iam_t( 'Join on Zoom', 'Entrar a Zoom' ) ); ?> &rarr;</a>
					<p class="tw:mt-8 tw:text-sm tw:text-slate-500 tw:dark:text-slate-400"><?php echo esc_html( iam_t( 'We also emailed you this link. Bookmark this page or save the email: the link is the same every day.', 'También te enviamos este enlace por correo. Guarda esta página o el correo: el enlace es el mismo todos los días.' ) ); ?></p>
					<p data-dtr="pending" class="tw:hidden tw:text-lg tw:text-slate-600 tw:dark:text-slate-300"><?php echo esc_html( iam_t( "We've received your registration. Our team will send you the Zoom link by email shortly.", 'Recibimos tu registro. Nuestro equipo te enviará el enlace de Zoom por correo en breve.' ) ); ?></p>
				</div>
				<script>
				document.addEventListener('iam-submitted', function (e) {
					var a = e.detail && e.detail.access, box = document.getElementById('dtr-access');
					document.getElementById('dtr-form').classList.add('tw:hidden');
					box.classList.remove('tw:hidden');
					if (a && a.url) {
						box.querySelector('[data-dtr=class]').textContent = a['class'];
						box.querySelector('[data-dtr=time]').textContent = a.time;
						box.querySelector('[data-dtr=link]').href = a.url;
					} else {
						Array.prototype.forEach.call(box.querySelectorAll('[data-dtr]:not([data-dtr=pending]), a, h2 ~ p'), function (el) { el.classList.add('tw:hidden'); });
						box.querySelector('[data-dtr=pending]').classList.remove('tw:hidden');
					}
					box.scrollIntoView({ behavior: 'smooth', block: 'center' }); box.focus({ preventScroll: true });
				});
				</script>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
