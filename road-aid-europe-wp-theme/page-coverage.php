<?php
/**
 * Template Name: Coverage Page
 * The template for displaying the coverage page with map
 *
 * @package RoadAidEurope
 */

get_header();
?>

<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		?>
		<style id="road-aid-coverage-inline-css">
		#coverage.section--coverage {
			padding-top: 28px;
			padding-bottom: 52px;
		}
		#coverage .coverage-page-title {
			margin-bottom: 22px;
		}
		#coverage .coverage-intro {
			max-width: 820px;
			margin: 0 auto 28px;
		}
		#coverage .coverage-intro-text {
			margin: 0 0 14px;
			font-size: 15px;
			line-height: 1.65;
			color: var(--muted, rgba(255, 255, 255, 0.78));
		}
		#coverage .coverage-intro-text--last {
			margin-bottom: 0;
		}
		#coverage .coverage-map-card {
			max-width: 1100px;
			margin: 0 auto 28px;
			padding: clamp(20px, 4vw, 32px);
			border-radius: var(--radius2, 26px);
			border: 1px solid var(--line, rgba(255, 255, 255, 0.12));
			background: var(--card-bg, linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04)));
			box-shadow: var(--shadow, 0 20px 60px rgba(0,0,0,.25)), 0 0 0 1px rgba(255,255,255,0.04) inset;
		}
		#coverage .coverage-map-split {
			display: grid;
			grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
			gap: clamp(24px, 4vw, 40px);
			align-items: center;
		}
		#coverage .coverage-map-eyebrow {
			margin: 0 0 6px;
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			color: var(--brand, #D32F2F);
		}
		#coverage .coverage-map-heading {
			margin: 0 0 10px;
			font-family: var(--font-heading, "RBNo 3.1", sans-serif);
			font-size: clamp(1.25rem, 2.5vw, 1.5rem);
			font-weight: 700;
			color: var(--text, #fff);
			letter-spacing: -0.02em;
		}
		#coverage .coverage-map-lead {
			margin: 0 0 18px;
			font-size: 13px;
			line-height: 1.55;
			color: var(--muted, rgba(255, 255, 255, 0.75));
			max-width: 48ch;
		}
		#coverage .coverage-city-list {
			display: grid;
			grid-template-columns: 1fr;
			gap: 10px;
		}
		@media (min-width: 640px) {
			#coverage .coverage-city-list {
				grid-template-columns: 1fr 1fr;
				column-gap: 20px;
			}
		}
		#coverage .coverage-city-list li {
			font-size: 13px;
			line-height: 1.45;
			break-inside: avoid;
		}
		#coverage .coverage-map-split-map {
			display: flex;
			flex-direction: column;
			align-items: center;
			text-align: center;
		}
		#coverage .coverage-map-frame {
			width: 100%;
			max-width: 360px;
			padding: 20px 18px 16px;
			border-radius: var(--radius2, 26px);
			background:
				radial-gradient(ellipse 80% 70% at 50% 40%, rgba(255, 255, 255, 0.09) 0%, transparent 55%),
				linear-gradient(160deg, rgba(14, 42, 71, 0.55) 0%, rgba(10, 25, 45, 0.92) 100%);
			border: 1px solid rgba(255, 255, 255, 0.12);
			box-shadow:
				0 12px 40px rgba(0, 0, 0, 0.35),
				inset 0 1px 0 rgba(255, 255, 255, 0.08);
		}
		#coverage .coverage-map-frame .albania-map-wrapper {
			margin: 0;
			padding: 0;
			max-width: none;
			border: none;
			background: transparent;
			box-shadow: none;
		}
		#coverage .coverage-map-frame .albania-map-svg {
			width: 100%;
			height: auto;
			display: block;
			filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.25));
		}
		#coverage .coverage-map-frame .albania-map-svg #points,
		#coverage .coverage-map-frame .albania-map-svg #label_points {
			display: none;
		}
		#coverage .coverage-map-frame .albania-map-svg path {
			fill: #ffffff;
			fill-opacity: 0.96;
			stroke: rgba(255, 255, 255, 0.22);
			stroke-width: 0.55;
			cursor: pointer;
			transition: fill 0.2s ease, fill-opacity 0.2s ease, stroke 0.2s ease;
		}
		#coverage .coverage-map-frame .albania-map-svg path:hover {
			fill: rgba(255, 255, 255, 1);
			fill-opacity: 1;
			stroke: var(--brand, #D32F2F);
			stroke-width: 1.1;
		}
		#coverage .coverage-map-frame .albania-map-svg .map-dot.country-dot {
			fill: var(--brand, #D32F2F);
			stroke: #fff;
			stroke-width: 1.5;
			cursor: pointer;
			filter: drop-shadow(0 0 4px var(--brand, #D32F2F));
			animation: road-aid-coverage-map-dot-pulse 2s ease-in-out infinite;
		}
		#coverage .coverage-map-frame .albania-map-svg .map-dot.country-dot:hover {
			filter: drop-shadow(0 0 8px var(--brand, #D32F2F)) drop-shadow(0 0 14px rgba(211, 47, 47, 0.55));
		}
		@keyframes road-aid-coverage-map-dot-pulse {
			0%, 100% { opacity: 0.88; }
			50% { opacity: 1; }
		}
		#coverage .coverage-outro {
			max-width: 820px;
			margin: 0 auto;
		}
		#coverage .coverage-outro-text {
			margin: 0 0 14px;
			font-size: 15px;
			line-height: 1.65;
			color: var(--muted, rgba(255, 255, 255, 0.78));
		}
		#coverage .coverage-outro-cta {
			margin: 0;
			font-size: 17px;
			line-height: 1.5;
			color: var(--text, #fff);
		}
		@media (max-width: 900px) {
			#coverage .coverage-map-split {
				grid-template-columns: 1fr;
				align-items: start;
			}
			#coverage .coverage-map-split-map {
				align-items: stretch;
			}
			#coverage .coverage-map-frame {
				max-width: 300px;
				margin: 0 auto;
			}
			#coverage .coverage-city-list {
				grid-template-columns: 1fr;
			}
		}
		</style>
		<section id="coverage" class="section section--coverage">
			<div class="container">
				<?php if ( function_exists( 'road_aid_breadcrumbs' ) ) { road_aid_breadcrumbs(); } ?>
				<div class="section-title coverage-page-title">
					<div>
						<h1 class="h1"><?php the_title(); ?></h1>
						<p class="lead"><?php esc_html_e( '24/7 Roadside Assistance & Tow Truck Coverage Across Albania', 'road-aid-europe' ); ?></p>
					</div>
				</div>

				<div class="card pad coverage-intro">
					<p class="coverage-intro-text">
						<?php esc_html_e( 'ROAD AID Europe provides fast and reliable roadside assistance and tow truck services across Albania, covering all major cities and key travel routes. Our professional team is available 24/7 to deliver immediate support wherever you are.', 'road-aid-europe' ); ?>
					</p>
					<p class="coverage-intro-text coverage-intro-text--last">
						<?php printf( wp_kses( __( 'We operate in major locations including <strong>Tirana, Durres, Vlora, Shkoder, Fier, Elbasan, Berat, Korce, Saranda, Ksamil, Gjirokaster, Kukes and Lezhe</strong>, ensuring quick response times and efficient service nationwide.', 'road-aid-europe' ), array( 'strong' => array() ) ) ); ?>
					</p>
				</div>

				<div class="coverage-map-card card">
					<div class="coverage-map-split">
						<div class="coverage-map-split-text">
							<p class="coverage-map-eyebrow"><?php esc_html_e( 'Service areas', 'road-aid-europe' ); ?></p>
							<h2 class="coverage-map-heading"><?php esc_html_e( 'Coverage by city', 'road-aid-europe' ); ?></h2>
							<p class="coverage-map-lead"><?php esc_html_e( 'Tow truck and roadside help everywhere below — tap the map to explore counties.', 'road-aid-europe' ); ?></p>
							<ul class="check-list coverage-city-list">
								<?php
								$cities       = array( 'Shkoder', 'Tirana', 'Durres', 'Fier', 'Elbasan', 'Kukes', 'Berat', 'Vlora', 'Saranda', 'Ksamil', 'Gjirokaster', 'Korce', 'Lezhe', 'Himara', 'Pogradec', 'Permet', 'Theth' );
								$city_landing = function_exists( 'road_aid_city_landing_slugs_by_name' ) ? road_aid_city_landing_slugs_by_name() : array();
								foreach ( $cities as $city ) :
									$label = sprintf( esc_html__( 'Roadside Assistance & Tow Truck %s', 'road-aid-europe' ), esc_html( $city ) );
									?>
									<li>
										<?php if ( isset( $city_landing[ $city ] ) ) : ?>
											<a href="<?php echo esc_url( road_aid_city_landing_url( $city_landing[ $city ] ) ); ?>"><?php echo $label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></a>
										<?php else : ?>
											<?php echo $label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
							<?php if ( function_exists( 'road_aid_service_areas_slug' ) ) : ?>
								<p class="coverage-map-lead" style="margin-top:14px;"><a href="<?php echo esc_url( road_aid_city_landing_url( road_aid_service_areas_slug_for_lang( road_aid_get_current_lang() ) ) ); ?>"><?php esc_html_e( 'Browse all service areas', 'road-aid-europe' ); ?> →</a></p>
							<?php endif; ?>
						</div>
						<div class="coverage-map-split-map">
							<div class="coverage-map-frame" aria-hidden="false">
								<?php echo do_shortcode( '[road_aid_albania_map]' ); ?>
							</div>
						</div>
					</div>
				</div>

				<div class="card pad coverage-outro">
					<p class="coverage-outro-text">
						<?php printf( wp_kses( __( 'Whether you need <strong>tow truck service, car towing, tire change, fuel delivery, battery jump start, or car lockout assistance</strong>, our network is ready to assist you anytime and anywhere.', 'road-aid-europe' ), array( 'strong' => array() ) ) ); ?>
					</p>
					<p class="coverage-outro-text">
						<?php printf( wp_kses( __( 'Our extensive coverage allows us to support <strong>local drivers, tourists, rental companies, and business fleets</strong>, providing dependable roadside assistance on highways, city roads, and remote areas.', 'road-aid-europe' ), array( 'strong' => array() ) ) ); ?>
					</p>
					<p class="coverage-outro-cta">
						<strong><?php esc_html_e( 'Wherever you are in Albania, ROAD AID Europe is ready to help.', 'road-aid-europe' ); ?></strong>
					</p>
				</div>
			</div>
		</section>
		<?php
	}
	?>
</main>

<?php
get_footer();
