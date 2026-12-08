<?php
/**
 * Template Name: About
 *
 * @package RoadAidEurope
 */

get_header();
?>

<main id="main" class="site-main">
	<div class="section" id="about">
		<div class="container">
			<?php if ( function_exists( 'road_aid_breadcrumbs' ) ) { road_aid_breadcrumbs(); } ?>
			<div class="section-title">
				<div>
					<h2><?php esc_html_e( 'About Us - Roadside Assistance Albania', 'road-aid-europe' ); ?></h2>
					<br>
					<p><?php esc_html_e( 'Your trusted partner for 24/7 roadside assistance and tow truck services across Albania and Europe.', 'road-aid-europe' ); ?></p>
				</div>
			</div>

			<div class="card pad">
				<p class="note" style="margin:0 0 14px; font-size:14px; line-height:1.7;"><?php esc_html_e( 'Roadside assistance Albania is the core service of ROAD AID Europe. We are a professional breakdown recovery company in Albania, providing fast and reliable support for drivers whenever they need help on the road. Our mission is to deliver efficient and dependable roadside services to private motorists, rental car companies, fleet operators, and insurance partners.', 'road-aid-europe' ); ?></p>
				<p class="note" style="margin:0 0 14px; font-size:14px; line-height:1.7;"><?php esc_html_e( 'We offer a wide range of services including tow truck service, car towing, emergency roadside assistance, tire change, fuel delivery, battery jump start, and car lockout assistance. Our experienced team and modern tow trucks ensure that every vehicle is handled safely and transported to the right destination.', 'road-aid-europe' ); ?></p>
				<p class="note" style="margin:0 0 14px; font-size:14px; line-height:1.7;"><?php esc_html_e( 'With a strong network and professional operators, ROAD AID Europe serves drivers across Tirana, Durres, Vlora, Shkoder, Elbasan, Fier, Berat, Korce, Saranda and other major cities in Albania. Whether you are dealing with a breakdown, flat tire, empty fuel tank, or a locked vehicle, our team is available 24 hours a day, 7 days a week to provide immediate assistance.', 'road-aid-europe' ); ?></p>
				<h3 style="margin:6px 0 10px;"><?php esc_html_e( 'Why Drivers Choose Roadside Assistance Albania', 'road-aid-europe' ); ?></h3>
				<p class="note" style="margin:0 0 14px; font-size:14px; line-height:1.7;"><?php esc_html_e( 'Our goal is simple: to provide fast, reliable, and professional roadside assistance and towing services so drivers can get back on the road safely and with confidence. We focus on clear communication, fair service, and quick dispatch in urgent situations.', 'road-aid-europe' ); ?></p>
				<p class="note" style="margin:0 0 14px; font-size:14px; line-height:1.7;"><?php printf( wp_kses( __( 'Need immediate support? Visit our <a href="%1$s">home page</a> to request service, or review all available options on our <a href="%2$s">services page</a>. Check <a href="%3$s">coverage across Albania</a>, or see <a href="%4$s">fleet support solutions</a> for rental and company vehicles.', 'road-aid-europe' ), array( 'a' => array( 'href' => array() ) ) ), esc_url( home_url( '/' ) ), esc_url( home_url( '/services' ) ), esc_url( home_url( '/coverage' ) ), esc_url( home_url( '/corporate' ) ) ); ?></p>
				<p class="note" style="margin:0 0 18px; font-size:14px; line-height:1.7;"><?php printf( wp_kses( __( 'For official road safety guidance in Europe, you can also refer to trusted public resources like the <a href="%s" target="_blank" rel="noopener noreferrer">EU driving abroad information page</a>. If there is an emergency with injuries, call 112 first.', 'road-aid-europe' ), array( 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) ), 'https://europa.eu/youreurope/citizens/travel/driving-abroad/index_en.htm' ); ?></p>
				<p style="margin:0;">
					<a class="btn primary" href="tel:+35544527122"><span><?php esc_html_e( 'Call for Roadside Help', 'road-aid-europe' ); ?></span><span class="btn-chevron" aria-hidden="true">›</span></a>
				</p>
			</div>
		</div>
	</div>
</main>

<?php get_footer(); ?>
