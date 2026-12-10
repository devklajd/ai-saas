<?php
/**
 * Template Name: Service Areas
 * Hub page listing every city service landing page.
 *
 * @package RoadAidEurope
 */

get_header();

$phone     = road_aid_city_phone_display();
$phone_tel = 'tel:' . preg_replace( '/[^\d+]/', '', road_aid_get_emergency_phone() );
$hub       = road_aid_current_service_areas_page();
$hub       = $hub ? $hub : road_aid_get_service_areas_page( road_aid_service_areas_slug() );
$lang      = $hub['lang'];
$ui        = road_aid_city_ui( $lang );
$landings  = road_aid_city_landings();
$groups    = array(
	array( 'tirana', 'tirana-airport', 'durres', 'elbasan', 'fier', 'berat' ),
	array( 'vlora', 'himara', 'saranda', 'ksamil' ),
	array( 'shkoder', 'lezhe', 'theth', 'kukes' ),
	array( 'gjirokaster', 'permet', 'korce', 'pogradec' ),
);
$grouped = array();
foreach ( $groups as $index => $keys ) {
	$label = $hub['groups'][ $index ];
	foreach ( $keys as $key ) {
		$slug = 'roadside-assistance-' . $key;
		if ( ! isset( $landings[ $slug ] ) ) {
			continue;
		}
		$version = road_aid_city_translation_group( $slug );
		$data    = isset( $version[ $lang ] ) && 'en' !== $lang ? road_aid_get_city_translation( $version[ $lang ] ) : $landings[ $slug ];
		$link    = road_aid_city_link_for_lang( $slug, $lang );
		$grouped[ $label ][] = array(
			'url'   => $link['url'],
			'title' => $link['label'],
			'lead'  => $data['lead'],
			'short' => $data['short'],
		);
		unset( $landings[ $slug ] );
	}
}
$versions = road_aid_service_areas_group();
$coverage_page = get_page_by_path( 'coverage' );
$coverage_url  = $coverage_page ? get_permalink( $coverage_page ) : home_url( '/coverage/' );
?>

<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'section city-landing' ); ?>>
			<div class="container">
				<?php road_aid_breadcrumbs(); ?>

				<header class="city-hero">
					<div class="card pad">
						<p class="city-eyebrow"><?php echo esc_html( $hub['eyebrow'] ); ?></p>
						<h1 class="h1"><?php echo esc_html( $hub['title'] ); ?></h1>
						<p class="lead"><?php echo esc_html( $hub['lead'] ); ?></p>
						<?php $language_names = road_aid_city_language_names(); ?>
						<p class="city-langs"><span><?php echo esc_html( $ui['languages_label'] ); ?></span>
							<?php foreach ( $versions as $version_lang => $version_slug ) : ?>
								<?php if ( $version_lang === $lang ) : ?>
									<b lang="<?php echo esc_attr( $version_lang ); ?>"><?php echo esc_html( $language_names[ $version_lang ] ); ?></b>
								<?php else : ?>
									<a href="<?php echo esc_url( road_aid_city_landing_url( $version_slug ) ); ?>" hreflang="<?php echo esc_attr( $version_lang ); ?>" lang="<?php echo esc_attr( $version_lang ); ?>"><?php echo esc_html( $language_names[ $version_lang ] ); ?></a>
								<?php endif; ?>
							<?php endforeach; ?>
						</p>
					</div>
					<aside class="card pad city-cta-card" aria-label="<?php echo esc_attr( $ui['call_aria'] ); ?>">
						<span class="note"><?php echo esc_html( $hub['cta_note'] ); ?></span>
						<a class="city-cta-phone" href="<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $phone ); ?></a>
						<a class="btn primary" href="<?php echo esc_attr( $phone_tel ); ?>"><span><?php echo esc_html( $ui['call_now'] ); ?></span></a>
					</aside>
				</header>

				<section class="city-block" aria-labelledby="areas-title">
					<div class="section-title">
						<div>
							<h2 id="areas-title"><?php echo esc_html( $hub['areas_title'] ); ?></h2>
							<p><?php echo esc_html( $hub['areas_sub'] ); ?></p>
						</div>
					</div>
					<?php foreach ( $grouped as $group_label => $group_cities ) : ?>
						<h3 class="area-group-title"><?php echo esc_html( $group_label ); ?></h3>
						<div class="area-grid">
							<?php foreach ( $group_cities as $card ) : ?>
								<a class="card pad area-card" href="<?php echo esc_url( $card['url'] ); ?>">
									<b><?php echo esc_html( $card['title'] ); ?></b>
									<span><?php echo esc_html( $card['lead'] ); ?></span>
									<em><?php echo esc_html( sprintf( $hub['view'], $card['short'] ) ); ?></em>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</section>

				<section class="card pad city-block" aria-labelledby="areas-more-title">
					<h2 id="areas-more-title"><?php echo esc_html( $hub['more_title'] ); ?></h2>
					<p><?php echo esc_html( $hub['more_text'] ); ?></p>
					<p><a href="<?php echo esc_url( $coverage_url ); ?>"><?php echo esc_html( $hub['coverage'] ); ?></a></p>
				</section>

				<?php if ( get_the_content() ) : ?>
					<section class="card pad city-block">
						<div class="entry-content"><?php the_content(); ?></div>
					</section>
				<?php endif; ?>

				<section class="card pad city-final" aria-label="<?php echo esc_attr( $ui['call_aria'] ); ?>">
					<h2><?php echo esc_html( $hub['final_title'] ); ?></h2>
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
