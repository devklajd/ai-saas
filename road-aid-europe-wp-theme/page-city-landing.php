<?php
/**
 * Template Name: City Service Landing
 * Location landing page for /roadside-assistance-{location}/ URLs.
 *
 * @package RoadAidEurope
 */

get_header();

$city      = function_exists( 'road_aid_get_city_landing' ) ? road_aid_get_city_landing() : null;
$phone     = road_aid_city_phone_display();
$phone_tel = 'tel:' . preg_replace( '/[^\d+]/', '', road_aid_get_emergency_phone() );
$whatsapp  = 'https://wa.me/' . preg_replace( '/\D/', '', road_aid_get_whatsapp_phone() );
$catalog   = road_aid_city_service_catalog();
$page_url  = static function ( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
};
?>

<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();

		if ( ! $city ) {
			?>
			<article class="section">
				<div class="container">
					<?php road_aid_breadcrumbs(); ?>
					<h1 class="h1"><?php the_title(); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
				</div>
			</article>
			<?php
			continue;
		}
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'section city-landing' ); ?>>
			<div class="container">
				<?php road_aid_breadcrumbs(); ?>

				<header class="city-hero">
					<div class="card pad">
						<p class="city-eyebrow"><?php echo esc_html( $city['region'] ); ?></p>
						<h1 class="h1"><?php echo esc_html( $city['h1'] ); ?></h1>
						<p class="lead"><?php echo esc_html( $city['lead'] ); ?></p>
					</div>
					<aside class="card pad city-cta-card" aria-label="Call for roadside help">
						<span class="note">24/7 roadside help in <?php echo esc_html( $city['short'] ); ?></span>
						<a class="city-cta-phone" href="<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $phone ); ?></a>
						<a class="btn primary" href="<?php echo esc_attr( $phone_tel ); ?>"><span>Call Now</span></a>
						<a class="btn" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener"><span>WhatsApp us your location</span></a>
					</aside>
				</header>

				<section class="card pad city-block" aria-labelledby="city-intro-title">
					<h2 id="city-intro-title">24/7 breakdown help in <?php echo esc_html( $city['short'] ); ?></h2>
					<?php foreach ( $city['intro'] as $paragraph ) : ?>
						<p><?php echo esc_html( $paragraph ); ?></p>
					<?php endforeach; ?>
				</section>

				<section class="city-block" aria-labelledby="city-services-title">
					<div class="section-title">
						<div>
							<h2 id="city-services-title">Roadside services in <?php echo esc_html( $city['short'] ); ?></h2>
							<p>Every call is handled by our 24/7 dispatch team, who send the nearest available partner to you.</p>
						</div>
					</div>
					<div class="city-services">
						<?php foreach ( $city['focus'] as $key ) : ?>
							<?php if ( isset( $catalog[ $key ] ) ) : ?>
								<div class="card city-service">
									<b><?php echo esc_html( $catalog[ $key ]['name'] ); ?></b>
									<span><?php echo esc_html( $catalog[ $key ]['desc'] ); ?></span>
								</div>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</section>

				<div class="grid-2 city-block">
					<section class="card pad" aria-labelledby="city-local-title">
						<h2 id="city-local-title"><?php echo esc_html( $city['local_title'] ); ?></h2>
						<ul class="check-list">
							<?php foreach ( $city['local'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
					<section class="card pad" aria-labelledby="city-scenarios-title">
						<h2 id="city-scenarios-title"><?php echo esc_html( $city['scenarios_title'] ); ?></h2>
						<ul class="check-list">
							<?php foreach ( $city['scenarios'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				</div>

				<?php if ( ! empty( $city['extra'] ) ) : ?>
					<section class="card pad city-block" aria-labelledby="city-extra-title">
						<h2 id="city-extra-title"><?php echo esc_html( $city['extra']['title'] ); ?></h2>
						<p><?php echo esc_html( $city['extra']['text'] ); ?></p>
						<p><a href="<?php echo esc_url( $city['extra']['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $city['extra']['label'] ); ?></a></p>
					</section>
				<?php endif; ?>

				<section class="card pad city-block" aria-labelledby="city-replacement-title">
					<h2 id="city-replacement-title">Need a car while yours is repaired?</h2>
					<p>If your car has to stay in a workshop in or near <?php echo esc_html( $city['short'] ); ?>, we can arrange a replacement car so your trip or working day can continue. Availability depends on the season and the type of vehicle you need.</p>
					<p><a href="<?php echo esc_url( home_url( '/#replacement-car' ) ); ?>">Learn about our replacement car service</a></p>
				</section>

				<section class="card pad city-block city-faq" aria-labelledby="city-faq-title">
					<h2 id="city-faq-title">Roadside assistance in <?php echo esc_html( $city['short'] ); ?>: FAQ</h2>
					<?php foreach ( $city['faq'] as $item ) : ?>
						<details>
							<summary><?php echo esc_html( $item['q'] ); ?></summary>
							<p><?php echo esc_html( $item['a'] ); ?></p>
						</details>
					<?php endforeach; ?>
				</section>

				<section class="card pad city-block" aria-labelledby="city-nearby-title">
					<h2 id="city-nearby-title">Nearby areas and more help</h2>
					<?php if ( ! empty( $city['nearby_text'] ) ) : ?>
						<p>We also dispatch help to <?php echo esc_html( implode( ', ', $city['nearby_text'] ) ); ?> and the roads in between.</p>
					<?php endif; ?>
					<div class="city-links">
						<?php
						$all_cities = road_aid_city_landings();
						foreach ( $city['nearby'] as $nearby_slug ) :
							if ( ! isset( $all_cities[ $nearby_slug ] ) ) {
								continue;
							}
							?>
							<a href="<?php echo esc_url( $page_url( $nearby_slug ) ); ?>"><?php echo esc_html( $all_cities[ $nearby_slug ]['h1'] ); ?></a>
						<?php endforeach; ?>
						<a href="<?php echo esc_url( $page_url( road_aid_service_areas_slug() ) ); ?>">All service areas</a>
						<a href="<?php echo esc_url( $page_url( 'assistance' ) ); ?>">Get Assistance</a>
						<a href="<?php echo esc_url( $page_url( 'services' ) ); ?>">All Services</a>
						<a href="<?php echo esc_url( $page_url( 'coverage' ) ); ?>">Coverage across Albania</a>
					</div>
				</section>

				<section class="card pad city-final" aria-label="Call Road Aid Europe">
					<h2>Broken down in <?php echo esc_html( $city['short'] ); ?>? Call us now.</h2>
					<a class="btn primary btn-lg" href="<?php echo esc_attr( $phone_tel ); ?>"><span>Call <?php echo esc_html( $phone ); ?></span></a>
				</section>
			</div>
		</article>
		<?php
	}
	?>
</main>

<?php
get_footer();
