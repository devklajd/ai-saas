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
$lang      = $city ? $city['lang'] : 'en';
$city_in   = $city ? road_aid_city_in( $city ) : '';
$ui        = road_aid_city_ui( $lang );
$catalog   = road_aid_city_service_catalog( $lang );
$versions  = ( $city && function_exists( 'road_aid_city_translation_group' ) ) ? road_aid_city_translation_group( $city['source'] ) : array();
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
						<?php if ( count( $versions ) > 1 ) : ?>
							<?php $language_names = road_aid_city_language_names(); ?>
							<p class="city-langs"><span><?php echo esc_html( $ui['languages_label'] ); ?></span>
								<?php foreach ( $versions as $version_lang => $version_slug ) : ?>
									<?php if ( $version_lang === $lang ) : ?>
										<b lang="<?php echo esc_attr( $version_lang ); ?>"><?php echo esc_html( $language_names[ $version_lang ] ); ?></b>
									<?php else : ?>
										<a href="<?php echo esc_url( $page_url( $version_slug ) ); ?>" hreflang="<?php echo esc_attr( $version_lang ); ?>" lang="<?php echo esc_attr( $version_lang ); ?>"><?php echo esc_html( $language_names[ $version_lang ] ); ?></a>
									<?php endif; ?>
								<?php endforeach; ?>
							</p>
						<?php endif; ?>
					</div>
					<aside class="card pad city-cta-card" aria-label="<?php echo esc_attr( $ui['call_aria'] ); ?>">
						<span class="note"><?php echo esc_html( sprintf( $ui['cta_note'], $city_in ) ); ?></span>
						<a class="city-cta-phone" href="<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $phone ); ?></a>
						<a class="btn primary" href="<?php echo esc_attr( $phone_tel ); ?>"><span><?php echo esc_html( $ui['call_now'] ); ?></span></a>
						<a class="btn" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener"><span><?php echo esc_html( $ui['whatsapp'] ); ?></span></a>
					</aside>
				</header>

				<section class="card pad city-block" aria-labelledby="city-intro-title">
					<h2 id="city-intro-title"><?php echo esc_html( sprintf( $ui['intro_title'], $city_in ) ); ?></h2>
					<?php foreach ( $city['intro'] as $paragraph ) : ?>
						<p><?php echo esc_html( $paragraph ); ?></p>
					<?php endforeach; ?>
				</section>

				<section class="city-block" aria-labelledby="city-services-title">
					<div class="section-title">
						<div>
							<h2 id="city-services-title"><?php echo esc_html( sprintf( $ui['services_title'], $city_in ) ); ?></h2>
							<p><?php echo esc_html( $ui['services_sub'] ); ?></p>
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
					<h2 id="city-replacement-title"><?php echo esc_html( $ui['replacement_title'] ); ?></h2>
					<p><?php echo esc_html( sprintf( $ui['replacement_text'], $city_in ) ); ?></p>
					<p><a href="<?php echo esc_url( home_url( '/#replacement-car' ) ); ?>"><?php echo esc_html( $ui['replacement_link'] ); ?></a></p>
				</section>

				<section class="card pad city-block city-faq" aria-labelledby="city-faq-title">
					<h2 id="city-faq-title"><?php echo esc_html( sprintf( $ui['faq_title'], $city_in ) ); ?></h2>
					<?php foreach ( $city['faq'] as $item ) : ?>
						<details>
							<summary><?php echo esc_html( $item['q'] ); ?></summary>
							<p><?php echo esc_html( $item['a'] ); ?></p>
						</details>
					<?php endforeach; ?>
				</section>

				<section class="card pad city-block" aria-labelledby="city-nearby-title">
					<h2 id="city-nearby-title"><?php echo esc_html( $ui['nearby_title'] ); ?></h2>
					<?php if ( ! empty( $city['nearby_text'] ) ) : ?>
						<p><?php echo esc_html( sprintf( $ui['nearby_text'], implode( ', ', $city['nearby_text'] ) ) ); ?></p>
					<?php endif; ?>
					<div class="city-links">
						<?php
						$all_cities = road_aid_city_landings();
						foreach ( $city['nearby'] as $nearby_slug ) :
							if ( ! isset( $all_cities[ $nearby_slug ] ) ) {
								continue;
							}
							?>
							<?php
							$nearby_group = 'en' === $lang ? array() : road_aid_city_translation_group( $nearby_slug );
							if ( isset( $nearby_group[ $lang ] ) ) {
								$nearby_data  = road_aid_get_city_translation( $nearby_group[ $lang ] );
								$nearby_url   = $page_url( $nearby_group[ $lang ] );
								$nearby_label = $nearby_data['h1'];
							} else {
								$nearby_url   = $page_url( $nearby_slug );
								$nearby_label = 'en' === $lang ? $all_cities[ $nearby_slug ]['h1'] : sprintf( $ui['city_link'], $all_cities[ $nearby_slug ]['short'] );
							}
							?>
							<a href="<?php echo esc_url( $nearby_url ); ?>"><?php echo esc_html( $nearby_label ); ?></a>
						<?php endforeach; ?>
						<a href="<?php echo esc_url( $page_url( road_aid_service_areas_slug_for_lang( $lang ) ) ); ?>"><?php echo esc_html( $ui['all_areas'] ); ?></a>
						<a href="<?php echo esc_url( $page_url( 'assistance' ) ); ?>"><?php echo esc_html( $ui['get_assistance'] ); ?></a>
						<a href="<?php echo esc_url( $page_url( 'services' ) ); ?>"><?php echo esc_html( $ui['all_services'] ); ?></a>
						<a href="<?php echo esc_url( $page_url( 'coverage' ) ); ?>"><?php echo esc_html( $ui['coverage'] ); ?></a>
					</div>
				</section>

				<section class="card pad city-final" aria-label="<?php echo esc_attr( $ui['call_aria'] ); ?>">
					<h2><?php echo esc_html( sprintf( $ui['final_title'], $city_in ) ); ?></h2>
					<a class="btn primary btn-lg" href="<?php echo esc_attr( $phone_tel ); ?>"><span><?php echo esc_html( sprintf( $ui['call_label'], $phone ) ); ?></span></a>
				</section>
			</div>
		</article>
		<?php
	}
	?>
</main>

<?php
get_footer();
