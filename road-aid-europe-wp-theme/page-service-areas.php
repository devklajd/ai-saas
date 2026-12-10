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
$landings  = road_aid_city_landings();
$groups    = array(
	'Tirana and central Albania'   => array( 'tirana', 'tirana-airport', 'durres', 'elbasan', 'fier', 'berat' ),
	'Albanian Riviera'             => array( 'vlora', 'himara', 'saranda', 'ksamil' ),
	'Northern Albania and the Alps' => array( 'shkoder', 'lezhe', 'theth', 'kukes' ),
	'Southern and eastern Albania' => array( 'gjirokaster', 'permet', 'korce', 'pogradec' ),
);
$grouped = array();
foreach ( $groups as $label => $keys ) {
	foreach ( $keys as $key ) {
		$slug = 'roadside-assistance-' . $key;
		if ( isset( $landings[ $slug ] ) ) {
			$grouped[ $label ][ $slug ] = $landings[ $slug ];
			unset( $landings[ $slug ] );
		}
	}
}
if ( $landings ) {
	$grouped['More areas'] = $landings;
}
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
						<p class="city-eyebrow">Albania</p>
						<h1 class="h1"><?php the_title(); ?></h1>
						<p class="lead">24/7 roadside assistance and towing in Albania's main cities, tourist areas and travel routes. Choose your location for local information, or call us from anywhere.</p>
					</div>
					<aside class="card pad city-cta-card" aria-label="Call for roadside help">
						<span class="note">24/7 roadside help anywhere in Albania</span>
						<a class="city-cta-phone" href="<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $phone ); ?></a>
						<a class="btn primary" href="<?php echo esc_attr( $phone_tel ); ?>"><span>Call Now</span></a>
					</aside>
				</header>

				<section class="city-block" aria-labelledby="areas-title">
					<div class="section-title">
						<div>
							<h2 id="areas-title">Roadside assistance by location</h2>
							<p>Local roads, common breakdowns and answers for each area we serve.</p>
						</div>
					</div>
					<?php foreach ( $grouped as $group_label => $group_cities ) : ?>
						<h3 class="area-group-title"><?php echo esc_html( $group_label ); ?></h3>
						<div class="area-grid">
							<?php foreach ( $group_cities as $slug => $data ) : ?>
								<a class="card pad area-card" href="<?php echo esc_url( road_aid_city_landing_url( $slug ) ); ?>">
									<b><?php echo esc_html( $data['h1'] ); ?></b>
									<span><?php echo esc_html( $data['lead'] ); ?></span>
									<em>View <?php echo esc_html( $data['short'] ); ?> page →</em>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</section>

				<section class="card pad city-block" aria-labelledby="areas-more-title">
					<h2 id="areas-more-title">Don't see your location?</h2>
					<p>Our 24/7 dispatch covers all of Albania, including smaller towns, national roads, mountain passes and the Albanian side of the border crossings with Greece, North Macedonia, Kosovo and Montenegro. Call us from wherever you are and we send the nearest available partner.</p>
					<p><a href="<?php echo esc_url( $coverage_url ); ?>">See the full coverage map</a></p>
				</section>

				<?php if ( get_the_content() ) : ?>
					<section class="card pad city-block">
						<div class="entry-content"><?php the_content(); ?></div>
					</section>
				<?php endif; ?>

				<section class="card pad city-final" aria-label="Call Road Aid Europe">
					<h2>Broken down somewhere in Albania? Call us now.</h2>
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
