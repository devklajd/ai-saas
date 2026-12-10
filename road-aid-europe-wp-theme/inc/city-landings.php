<?php
/**
 * City service landing pages (/roadside-assistance-{location}/) and the Service Areas hub.
 *
 * Content lives here so every city page stays unique, version-controlled and consistent
 * with the schema output below.
 *
 * @package RoadAidEurope
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug of the Service Areas hub page.
 *
 * @return string
 */
function road_aid_service_areas_slug() {
	return 'service-areas';
}

/**
 * Human-readable version of the emergency phone (the theme mod stores digits only).
 *
 * @return string
 */
function road_aid_city_phone_display() {
	$phone  = road_aid_get_emergency_phone();
	$digits = preg_replace( '/\D/', '', $phone );
	if ( preg_match( '/^355(\d)(\d{3})(\d{4})$/', $digits, $m ) ) {
		return '+355 ' . $m[1] . ' ' . $m[2] . ' ' . $m[3];
	}
	return $phone;
}

/**
 * Services offered on every city page. Keys are referenced by `focus` in the city data.
 *
 * @return array<string, array{name:string, desc:string}>
 */
function road_aid_city_service_catalog() {
	return array(
		'towing'      => array( 'name' => 'Towing & vehicle recovery', 'desc' => 'Flatbed and tow truck transport to a workshop, your hotel or a safe location.' ),
		'jumpstart'   => array( 'name' => 'Battery jump-start', 'desc' => 'Flat battery help on the spot, with battery replacement coordinated if needed.' ),
		'tire'        => array( 'name' => 'Flat tire change', 'desc' => 'Spare wheel fitting and puncture help so you can keep driving.' ),
		'fuel'        => array( 'name' => 'Fuel delivery', 'desc' => 'Emergency fuel brought to you if you run out between stations.' ),
		'lockout'     => array( 'name' => 'Lockout assistance', 'desc' => 'Keys locked inside or lost — we help you get back in without damage.' ),
		'accident'    => array( 'name' => 'Accident recovery', 'desc' => 'Recovery after a collision or if the car leaves the road, plus help with next steps.' ),
		'repair'      => array( 'name' => 'Repair coordination', 'desc' => 'We arrange a trusted local workshop and keep you updated on the repair.' ),
		'replacement' => array( 'name' => 'Replacement car', 'desc' => 'A replacement car while yours is repaired, subject to availability.' ),
		'english'     => array( 'name' => 'English-speaking support', 'desc' => 'Our 24/7 team speaks English, so tourists and foreign drivers are understood.' ),
	);
}

/**
 * City landing page data keyed by page slug.
 *
 * @return array<string, array<string, mixed>>
 */
function road_aid_city_landings() {
	return array(
		'roadside-assistance-saranda' => array(
			'city'      => 'Saranda',
			'short'     => 'Saranda',
			'region'    => 'Vlora County, Albanian Riviera',
			'h1'        => 'Roadside Assistance in Saranda',
			'lead'      => '24/7 towing, breakdown help and English-speaking support in Saranda and across the southern Albanian Riviera.',
			'seo_title' => 'Roadside Assistance Saranda 24/7 | Towing & Breakdown Help | Road Aid Europe',
			'meta'      => 'Car broken down in Saranda? Road Aid Europe sends 24/7 towing, jump-starts, tire changes, fuel and lockout help across Saranda, Ksamil and the Riviera. Call now.',
			'geo'       => array( 39.8756, 20.0053 ),
			'intro'     => array(
				'Saranda is the gateway to the southern Albanian Riviera, and in summer its roads carry ferry arrivals from Corfu, rental cars from all over Europe and thousands of day trips to the beaches. When a car breaks down here, it usually happens at the worst moment: on the seafront promenade in traffic, on a steep side street above the bay, or on the way out of town towards Ksamil or the Blue Eye.',
				'Road Aid Europe dispatches roadside help to Saranda 24 hours a day. Call us, share your location, and we send the nearest partner tow truck or technician to you. Our team speaks English, so you can explain what happened and get clear updates, whether you drive your own car or a rental.',
			),
			'local_title' => 'Where we help around Saranda',
			'local'     => array(
				'Saranda town centre, the seafront promenade and the port area',
				'The Saranda–Ksamil–Butrint road (SH81) along the coast',
				'The Muzina pass road towards the Blue Eye (Syri i Kaltër), Delvina and Gjirokastër',
				'The coastal road north towards Lukovë, Borsh and Himarë',
				'Lëkurësi Castle road and hillside neighbourhoods above the bay',
				'Drivers arriving by ferry from Corfu and heading inland or to the beaches',
			),
			'scenarios_title' => 'Common breakdowns we see in Saranda',
			'scenarios' => array(
				'Overheating or clutch problems on steep streets and in slow summer traffic',
				'Flat batteries after a car has stood in the sun with the air conditioning running',
				'Punctures on rough village roads and beach access tracks',
				'Rental cars that will not start after the ferry crossing or a long drive from Tirana',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'fuel', 'lockout', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Saranda?',
					'a' => 'Yes. Road Aid Europe takes calls 24 hours a day, 7 days a week, and dispatches towing and roadside help to Saranda and the surrounding Riviera at any time, including nights and weekends.',
				),
				array(
					'q' => 'How quickly can help reach me in Saranda?',
					'a' => 'Arrival time depends on where you are, the time of day and summer traffic. When you call, we locate the nearest available partner and give you an estimated arrival time before the truck sets off.',
				),
				array(
					'q' => 'Can you tow my car from Saranda to another city?',
					'a' => 'Yes. We can tow to a local workshop in Saranda, or arrange longer transport, for example to Gjirokastër, Vlora or Tirana, if that is where the car needs to be repaired.',
				),
				array(
					'q' => 'I drive a rental car. Can you still help?',
					'a' => 'Yes. Many of our Saranda calls come from tourists in rental cars. We help on the spot and can coordinate with your rental company. Keep your rental agreement and the car registration to hand when you call.',
				),
				array(
					'q' => 'Can I get a replacement car while mine is repaired in Saranda?',
					'a' => 'In many cases, yes. Ask our team about a replacement car when you call; availability depends on the season and the vehicle type you need.',
				),
			),
			'nearby'    => array( 'roadside-assistance-ksamil', 'roadside-assistance-vlora' ),
			'nearby_text' => array( 'Himarë', 'Gjirokastër', 'Delvina', 'Konispol' ),
		),

		'roadside-assistance-ksamil' => array(
			'city'      => 'Ksamil',
			'short'     => 'Ksamil',
			'region'    => 'Near Saranda and Butrint National Park',
			'h1'        => 'Roadside Assistance in Ksamil',
			'lead'      => '24/7 breakdown help, towing and lockout assistance in Ksamil, on the beach roads and towards Butrint.',
			'seo_title' => 'Roadside Assistance Ksamil 24/7 | Tow Truck & Car Help | Road Aid Europe',
			'meta'      => 'Breakdown in Ksamil? Road Aid Europe helps 24/7 with towing, flat batteries, punctures, fuel and lockouts near Ksamil beaches and Butrint. English-speaking team. Call now.',
			'geo'       => array( 39.7681, 20.0006 ),
			'intro'     => array(
				'Ksamil is one of the busiest summer spots in Albania. Its beaches, small islands and restaurants sit along narrow roads that fill up quickly with rental cars, scooters and parked vehicles, and many visitors drive here for the first time. A dead battery in a beach car park or a puncture on a gravel track can quickly ruin a holiday day.',
				'Road Aid Europe sends roadside help to Ksamil around the clock. Tell us where you are — a beach, your apartment, the road to Butrint — and we dispatch the nearest partner technician or tow truck. If the car cannot be fixed on the spot, we arrange towing to a trusted workshop, usually in nearby Saranda.',
			),
			'local_title' => 'Where we help around Ksamil',
			'local'     => array(
				'Ksamil village, the beach strip and the roads to the islands viewpoints',
				'Beach car parks and the narrow streets between apartments and restaurants',
				'The SH81 road between Ksamil and Saranda',
				'The road south to Butrint National Park and the Vivari Channel',
				'Routes towards Konispol and the Qafë Botë border crossing with Greece',
			),
			'scenarios_title' => 'Typical situations we handle in Ksamil',
			'scenarios' => array(
				'Keys locked in the car at the beach, or car keys lost in the sand',
				'Flat batteries after lights or air conditioning were left on in the heat',
				'Punctures and stuck wheels on gravel and sand access roads',
				'Small parking knocks and cars that need moving from tight spots',
			),
			'focus'     => array( 'lockout', 'jumpstart', 'tire', 'towing', 'fuel', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Is there 24-hour roadside assistance in Ksamil?',
					'a' => 'Yes. You can call Road Aid Europe at any hour. We dispatch help to Ksamil and the Butrint area day and night, including peak summer weekends.',
				),
				array(
					'q' => 'I locked my keys in the car at the beach in Ksamil. What should I do?',
					'a' => 'Call us and share your location. We send a technician who can open most cars without damage. If the keys are lost, we help you arrange a spare key or transport for the car.',
				),
				array(
					'q' => 'Where will my car be taken if it cannot be repaired in Ksamil?',
					'a' => 'Ksamil has limited workshop capacity, so cars are usually towed to a trusted workshop in Saranda, a short drive north along the coast. We tell you where the car is going and keep you updated.',
				),
				array(
					'q' => 'Do you help tourists who do not speak Albanian?',
					'a' => 'Yes. Our team speaks English and is used to helping foreign drivers and rental car customers in Ksamil every summer.',
				),
			),
			'nearby'    => array( 'roadside-assistance-saranda', 'roadside-assistance-vlora' ),
			'nearby_text' => array( 'Butrint', 'Konispol', 'Himarë' ),
		),

		'roadside-assistance-tirana' => array(
			'city'      => 'Tirana',
			'short'     => 'Tirana',
			'region'    => 'Capital of Albania',
			'h1'        => 'Roadside Assistance in Tirana',
			'lead'      => '24/7 tow truck, jump-start, tire and lockout help anywhere in Tirana and on the main roads around the capital.',
			'seo_title' => 'Roadside Assistance Tirana 24/7 | Tow Truck Tirana | Road Aid Europe',
			'meta'      => 'Need a tow truck in Tirana? Road Aid Europe provides 24/7 roadside assistance in Tirana: towing, jump-starts, tire changes, fuel delivery, lockout and accident help. Call now.',
			'geo'       => array( 41.3275, 19.8187 ),
			'intro'     => array(
				'Tirana is Albania\'s busiest city and the starting point for most road trips in the country. Heavy traffic on the ring road, tight parking garages, steep roads up to Dajti and long queues on the routes out of the city all put pressure on cars, especially in the summer heat.',
				'Road Aid Europe is based in Tirana and dispatches roadside help across the capital 24 hours a day. Whether your car will not start in a residential garage, you have a puncture on the ring road or you need a tow truck after an accident, call us and we send help to your exact location.',
			),
			'local_title' => 'Where we help in and around Tirana',
			'local'     => array(
				'Tirana city centre, Blloku, the Grand Park area and residential neighbourhoods',
				'The Tirana ring road (Unaza) and the main boulevards',
				'The Tirana–Durrës motorway and the route to Tirana International Airport',
				'The Tirana–Elbasan road, including the Krrabë tunnel section',
				'Tirana East Gate (TEG), shopping centres and their car parks',
				'The Dajti mountain road and villages on the edge of the city',
			),
			'scenarios_title' => 'Common breakdowns in Tirana',
			'scenarios' => array(
				'Cars that will not start in underground garages or after standing for days',
				'Overheating in stop-and-go traffic during summer',
				'Punctures and wheel damage from potholes and kerbs',
				'Minor collisions where the car cannot be driven safely',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'lockout', 'fuel', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you have a 24/7 tow truck in Tirana?',
					'a' => 'Yes. Road Aid Europe dispatches tow trucks and roadside technicians in Tirana 24 hours a day, every day of the year.',
				),
				array(
					'q' => 'Can you help if my car is stuck in an underground garage?',
					'a' => 'Yes. Tell us the garage height and location when you call. We send a technician first and, if the car must be moved, a suitable tow vehicle for the access.',
				),
				array(
					'q' => 'Can you tow my car to a specific workshop or dealer in Tirana?',
					'a' => 'Yes. We can take the car to your preferred workshop or dealer, or recommend a trusted partner workshop and coordinate the repair for you.',
				),
				array(
					'q' => 'Do you offer replacement cars in Tirana?',
					'a' => 'Yes, subject to availability. A replacement car keeps you moving while your own vehicle is being repaired. Ask our team when you call.',
				),
			),
			'nearby'    => array( 'roadside-assistance-tirana-airport', 'roadside-assistance-durres' ),
			'nearby_text' => array( 'Elbasan', 'Krujë', 'Vorë', 'Kamëz' ),
		),

		'roadside-assistance-tirana-airport' => array(
			'city'      => 'Tirana International Airport',
			'short'     => 'Tirana Airport',
			'locality'  => 'Rinas',
			'region'    => 'Rinas, near Tirana',
			'h1'        => 'Roadside Assistance at Tirana Airport',
			'lead'      => '24/7 help for rental cars and private vehicles at Tirana International Airport (Rinas), from car park breakdowns to towing and Fly & Fix.',
			'seo_title' => 'Roadside Assistance Tirana Airport (Rinas) 24/7 | Road Aid Europe',
			'meta'      => 'Car problem at Tirana International Airport? Road Aid Europe helps 24/7 at Rinas with jump-starts, towing, tire changes, lockouts and Fly & Fix airport car care. Call now.',
			'geo'       => array( 41.4147, 19.7206 ),
			'intro'     => array(
				'Tirana International Airport Nënë Tereza at Rinas is where most visitors pick up their rental car, and where many residents leave their own car while they travel. A flat battery after a week in the car park, a warning light on the first drive out of the rental lot or a puncture on the airport road can stop your trip before it starts.',
				'Road Aid Europe provides roadside assistance at Tirana Airport around the clock. We help you on the spot in the car parks and on the access roads, tow the car to a workshop if needed, and can arrange a replacement car. With our Fly & Fix service you can also leave your car at the airport for approved maintenance while you are away.',
			),
			'local_title' => 'Where we help around Tirana Airport',
			'local'     => array(
				'Airport short-stay and long-stay car parks',
				'Rental car pick-up and return areas at Rinas',
				'The airport access road and the Rinas junction',
				'The Tirana–Durrës motorway connection towards Tirana and Durrës',
				'Hotels and car parks in Rinas and nearby villages',
			),
			'scenarios_title' => 'Typical airport situations',
			'scenarios' => array(
				'Flat battery after the car has stood in the airport car park during a trip',
				'Rental car warning lights or tire pressure alerts right after pick-up',
				'Keys locked in the car while loading luggage',
				'Breakdowns on the way to catch a flight, where time is critical',
			),
			'focus'     => array( 'jumpstart', 'towing', 'tire', 'lockout', 'replacement', 'repair', 'fuel', 'accident', 'english' ),
			'extra'     => array(
				'title' => 'Fly & Fix at Tirana Airport',
				'text'  => 'Leave your car with us when you fly out and pick it up serviced when you return. Fly & Fix covers approved maintenance and repairs while you travel, so your car is ready when you land.',
				'url'   => 'https://www.instagram.com/flyandfixalb/',
				'label' => 'See Fly & Fix on Instagram',
			),
			'faq'       => array(
				array(
					'q' => 'Can you help with a rental car at Tirana Airport?',
					'a' => 'Yes. We regularly help rental customers at Rinas. We assist on the spot and can coordinate with your rental company if the car needs to be replaced or repaired.',
				),
				array(
					'q' => 'My car battery is flat after my trip. Can you come to the airport car park?',
					'a' => 'Yes. Call us with the car park and your bay location and we send a technician with jump-start equipment to get you going.',
				),
				array(
					'q' => 'What is Fly & Fix?',
					'a' => 'Fly & Fix is our airport car care service: you drop your car at Tirana Airport before your flight, and approved maintenance or repairs are done while you are away.',
				),
				array(
					'q' => 'Is roadside assistance available at night at Tirana Airport?',
					'a' => 'Yes. Flights land at all hours, so our team is available 24/7, including late-night arrivals.',
				),
			),
			'nearby'    => array( 'roadside-assistance-tirana', 'roadside-assistance-durres' ),
			'nearby_text' => array( 'Rinas', 'Vorë', 'Fushë-Krujë' ),
		),

		'roadside-assistance-vlora' => array(
			'city'      => 'Vlora',
			'short'     => 'Vlora',
			'region'    => 'Vlora County',
			'h1'        => 'Roadside Assistance in Vlora',
			'lead'      => '24/7 towing and breakdown help in Vlora, along the Vlora bay and over the Llogara Pass to the Riviera.',
			'seo_title' => 'Roadside Assistance Vlora 24/7 | Towing & Breakdown Help | Road Aid Europe',
			'meta'      => 'Breakdown in Vlora or on the Llogara Pass? Road Aid Europe provides 24/7 towing, jump-starts, tire changes, fuel and lockout help in Vlora, Orikum and Radhimë. Call now.',
			'geo'       => array( 40.4661, 19.4914 ),
			'intro'     => array(
				'Vlora sits where the Adriatic meets the Ionian Sea, and it is the last big city before the Llogara Pass and the Riviera beaches. Drivers arrive on the expressway from Fier, by ferry from Italy, or on their way south to Dhërmi and Himarë — and the long climb over Llogara is hard on brakes, clutches and cooling systems.',
				'Road Aid Europe dispatches roadside help to Vlora and the surrounding coast 24 hours a day. From a flat battery on the Lungomare to a car that overheated on the climb to Llogara, call us and we send the nearest partner technician or tow truck to you.',
			),
			'local_title' => 'Where we help around Vlora',
			'local'     => array(
				'Vlora city centre, the Lungomare seafront and the port area',
				'The Fier–Vlora expressway and the approach roads into the city',
				'The coastal road to Radhimë and Orikum',
				'The Llogara Pass road (SH8) towards Dhërmi and the Riviera',
				'Zvërnec, the Narta lagoon area and the road north towards Fier',
			),
			'scenarios_title' => 'Common breakdowns around Vlora',
			'scenarios' => array(
				'Overheating, brake or clutch problems on the Llogara Pass climb and descent',
				'Flat batteries and starting problems after ferry crossings from Italy',
				'Punctures on beach access roads around Orikum and Zvërnec',
				'Accidents and cars off the road on winding mountain sections',
			),
			'focus'     => array( 'towing', 'accident', 'jumpstart', 'tire', 'fuel', 'lockout', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you cover the Llogara Pass?',
					'a' => 'Yes. We dispatch help on the Llogara Pass road between Orikum and Dhërmi. If you break down on a bend, turn on your hazard lights, stay behind the barrier if it is safe, and call us with your location.',
				),
				array(
					'q' => 'Is roadside assistance available 24/7 in Vlora?',
					'a' => 'Yes. Road Aid Europe answers calls and dispatches help in Vlora day and night, every day of the year.',
				),
				array(
					'q' => 'Can you help when I arrive in Vlora by ferry?',
					'a' => 'Yes. If your car will not start or has a problem after the crossing, call us and we send help to the port area or wherever you are in the city.',
				),
				array(
					'q' => 'Can you tow my car from Vlora to Tirana?',
					'a' => 'Yes. We can tow to a local workshop in Vlora or arrange longer transport to Fier, Tirana or another city of your choice.',
				),
			),
			'nearby'    => array( 'roadside-assistance-saranda', 'roadside-assistance-durres' ),
			'nearby_text' => array( 'Orikum', 'Dhërmi', 'Himarë', 'Fier' ),
		),

		'roadside-assistance-durres' => array(
			'city'      => 'Durres',
			'short'     => 'Durrës',
			'region'    => 'Durrës County',
			'h1'        => 'Roadside Assistance in Durrës',
			'lead'      => '24/7 towing and roadside help in Durrës, at the port, on the beach strip and on the motorway to Tirana.',
			'seo_title' => 'Roadside Assistance Durres 24/7 | Tow Truck Durrës | Road Aid Europe',
			'meta'      => 'Car breakdown in Durrës? Road Aid Europe provides 24/7 towing, jump-starts, tire changes, fuel and lockout help in Durrës, Golem and on the Tirana–Durrës motorway. Call now.',
			'geo'       => array( 41.3231, 19.4414 ),
			'intro'     => array(
				'Durrës is Albania\'s main port and one of its busiest beach cities. Ferries from Italy unload cars and campervans every day, the Tirana–Durrës motorway is the country\'s busiest road, and in summer the beach strip towards Golem is packed with traffic from early morning to late at night.',
				'Road Aid Europe dispatches roadside help across Durrës 24 hours a day. Whether you are stuck at the port after a ferry crossing, broke down on the motorway or need a jump-start outside your beach hotel, call us and we send the nearest partner technician or tow truck to your location.',
			),
			'local_title' => 'Where we help around Durrës',
			'local'     => array(
				'Durrës city centre, the seafront and the ferry port',
				'The Tirana–Durrës motorway, including the Vorë junction',
				'The beach strip from Durrës to Golem and Shkëmbi i Kavajës',
				'The road south towards Kavajë, Rrogozhinë and Fier',
				'The road north towards Shijak and the Durrës–Kukës motorway connection',
			),
			'scenarios_title' => 'Common breakdowns in Durrës',
			'scenarios' => array(
				'Cars, vans and campervans that will not start after the ferry from Italy',
				'Motorway breakdowns, punctures and overheating on the Tirana–Durrës road',
				'Flat batteries outside beach hotels after long parked periods',
				'Minor collisions in heavy summer traffic on the beach road',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'accident', 'fuel', 'lockout', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you help at Durrës port after a ferry crossing?',
					'a' => 'Yes. If your vehicle has a problem when you drive off the ferry, call us and we send help to the port area or the nearest safe place to stop.',
				),
				array(
					'q' => 'Can you tow a campervan or larger vehicle in Durrës?',
					'a' => 'Tell us the vehicle type, size and weight when you call. We send a suitable recovery vehicle from our partner network where available.',
				),
				array(
					'q' => 'What should I do if I break down on the Tirana–Durrës motorway?',
					'a' => 'Move to the hard shoulder if you can, switch on your hazard lights, wear a reflective vest, stand behind the barrier if it is safe, and call us with your direction of travel and nearest junction.',
				),
				array(
					'q' => 'Is your Durrës service available at night?',
					'a' => 'Yes. Road Aid Europe works 24/7 in Durrës, including nights, weekends and public holidays.',
				),
			),
			'nearby'    => array( 'roadside-assistance-tirana', 'roadside-assistance-tirana-airport' ),
			'nearby_text' => array( 'Golem', 'Kavajë', 'Shijak', 'Fier' ),
		),
	);
}

/**
 * Data for the current page if it is a city landing.
 *
 * @param int|null $post_id Page ID.
 * @return array<string, mixed>|null
 */
function road_aid_get_city_landing( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_queried_object_id();
	if ( ! $post_id ) {
		return null;
	}
	$slug = get_post_field( 'post_name', $post_id );
	$all  = road_aid_city_landings();
	if ( ! $slug || ! isset( $all[ $slug ] ) ) {
		return null;
	}
	$data         = $all[ $slug ];
	$data['slug'] = $slug;
	return $data;
}

/**
 * Is the current request a city landing page?
 *
 * @return bool
 */
function road_aid_is_city_landing() {
	return is_page() && null !== road_aid_get_city_landing();
}

/**
 * Permalink of a city landing (falls back to the canonical URL pattern).
 *
 * @param string $slug Page slug.
 * @return string
 */
function road_aid_city_landing_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Map of city name => landing slug, for linking existing city lists.
 *
 * @return array<string, string>
 */
function road_aid_city_landing_slugs_by_name() {
	$map = array();
	foreach ( road_aid_city_landings() as $slug => $data ) {
		$map[ $data['city'] ] = $slug;
	}
	return $map;
}

/**
 * Use the city template for city slugs even if the page template meta was not set.
 *
 * @param string $template Template path.
 * @return string
 */
function road_aid_city_landing_template( $template ) {
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$file = '';
		if ( $slug && array_key_exists( $slug, road_aid_city_landings() ) ) {
			$file = 'page-city-landing.php';
		} elseif ( road_aid_service_areas_slug() === $slug ) {
			$file = 'page-service-areas.php';
		}
		if ( $file ) {
			$located = locate_template( $file );
			if ( $located ) {
				return $located;
			}
		}
	}
	return $template;
}
add_filter( 'template_include', 'road_aid_city_landing_template', 20 );

/**
 * Yoast title fallback for city pages and the hub.
 *
 * @param string $title Title.
 * @return string
 */
function road_aid_city_landing_seo_title( $title ) {
	if ( ! is_page() ) {
		return $title;
	}
	$custom = get_post_meta( get_queried_object_id(), '_yoast_wpseo_title', true );
	if ( $custom ) {
		return $title;
	}
	$city = road_aid_get_city_landing();
	if ( $city ) {
		return $city['seo_title'];
	}
	if ( road_aid_service_areas_slug() === get_post_field( 'post_name', get_queried_object_id() ) ) {
		return 'Service Areas | 24/7 Roadside Assistance Across Albania | Road Aid Europe';
	}
	return $title;
}
add_filter( 'wpseo_title', 'road_aid_city_landing_seo_title', 20 );
add_filter( 'wpseo_opengraph_title', 'road_aid_city_landing_seo_title', 20 );

/**
 * Yoast meta description fallback for city pages and the hub.
 *
 * @param string $desc Description.
 * @return string
 */
function road_aid_city_landing_metadesc( $desc ) {
	if ( ! empty( $desc ) || ! is_page() ) {
		return $desc;
	}
	$city = road_aid_get_city_landing();
	if ( $city ) {
		return $city['meta'];
	}
	if ( road_aid_service_areas_slug() === get_post_field( 'post_name', get_queried_object_id() ) ) {
		return road_aid_service_areas_meta();
	}
	return $desc;
}
add_filter( 'wpseo_metadesc', 'road_aid_city_landing_metadesc', 25 );
add_filter( 'wpseo_opengraph_desc', 'road_aid_city_landing_metadesc', 25 );

/**
 * Meta description for the Service Areas hub.
 *
 * @return string
 */
function road_aid_service_areas_meta() {
	return 'Road Aid Europe service areas: 24/7 roadside assistance and towing in Saranda, Ksamil, Tirana, Tirana Airport, Vlora, Durrës and across Albania.';
}

/**
 * Schema.org Service + FAQPage for city pages, ItemList for the hub.
 */
function road_aid_city_landing_schema() {
	if ( is_admin() || ! is_page() ) {
		return;
	}

	$flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
	$city  = road_aid_get_city_landing();

	if ( $city ) {
		$url     = get_permalink();
		$catalog = road_aid_city_service_catalog();
		$area    = array(
			'@type' => 'City',
			'name'  => isset( $city['locality'] ) ? $city['locality'] : $city['city'],
			'geo'   => array(
				'@type'     => 'GeoCoordinates',
				'latitude'  => $city['geo'][0],
				'longitude' => $city['geo'][1],
			),
			'containedInPlace' => array(
				'@type' => 'Country',
				'name'  => 'Albania',
			),
		);
		if ( isset( $city['locality'] ) ) {
			$area = array(
				array(
					'@type' => 'Airport',
					'name'  => 'Tirana International Airport Nënë Tereza',
					'iataCode' => 'TIA',
					'geo'   => $area['geo'],
				),
				$area,
			);
		}

		$offers = array();
		foreach ( $city['focus'] as $key ) {
			if ( ! isset( $catalog[ $key ] ) ) {
				continue;
			}
			$offers[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type'       => 'Service',
					'name'        => $catalog[ $key ]['name'] . ' in ' . $city['short'],
					'description' => $catalog[ $key ]['desc'],
				),
			);
		}

		$service = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => '24/7 Roadside Assistance in ' . $city['short'],
			'serviceType' => 'Roadside assistance and towing',
			'description' => $city['meta'],
			'url'         => $url,
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
			'areaServed'  => $area,
			'availableChannel' => array(
				'@type'          => 'ServiceChannel',
				'servicePhone'   => array(
					'@type'       => 'ContactPoint',
					'telephone'   => road_aid_get_emergency_phone(),
					'contactType' => 'emergency',
					'availableLanguage' => array( 'en', 'sq' ),
				),
				'serviceUrl' => $url,
			),
			'hoursAvailable' => array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => '00:00',
				'closes'    => '23:59',
			),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Roadside assistance services in ' . $city['short'],
				'itemListElement' => $offers,
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $service, $flags ) . '</script>' . "\n";

		$faq_items = array();
		foreach ( $city['faq'] as $item ) {
			$faq_items[] = array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['a'],
				),
			);
		}
		$faq = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'@id'        => $url . '#faq',
			'mainEntity' => $faq_items,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $faq, $flags ) . '</script>' . "\n";
		return;
	}

	if ( road_aid_service_areas_slug() === get_post_field( 'post_name', get_queried_object_id() ) ) {
		$items = array();
		$pos   = 1;
		foreach ( road_aid_city_landings() as $slug => $data ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $pos++,
				'name'     => $data['h1'],
				'url'      => road_aid_city_landing_url( $slug ),
			);
		}
		$list = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'ItemList',
			'name'            => 'Road Aid Europe service areas',
			'itemListElement' => $items,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $list, $flags ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'road_aid_city_landing_schema', 6 );

/**
 * Shared styles for city landings and the Service Areas hub.
 */
function road_aid_city_landing_styles() {
	if ( ! is_page() ) {
		return;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( ! road_aid_is_city_landing() && road_aid_service_areas_slug() !== $slug ) {
		return;
	}
	?>
<style id="road-aid-city-landing-css">
.city-landing{padding-top:28px;padding-bottom:52px}
.city-landing .city-hero{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,.9fr);gap:22px;align-items:stretch;margin-bottom:22px}
.city-landing .city-eyebrow{margin:0 0 8px;font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--brand,#D32F2F)}
.city-landing .city-hero .lead{margin-top:10px;max-width:60ch}
.city-landing .city-cta-card{display:flex;flex-direction:column;justify-content:center;gap:12px}
.city-landing .city-cta-card .btn{justify-content:center;width:100%}
.city-landing .city-cta-phone{font-size:22px;font-weight:700;color:var(--text,#fff);text-decoration:none}
.city-landing .city-block{margin-bottom:22px}
.city-landing .city-block h2{font-family:var(--font-heading);font-size:clamp(1.15rem,2.2vw,1.4rem);margin:0 0 12px}
.city-landing .city-block p{margin:0 0 12px;font-size:15px;line-height:1.7;color:var(--muted,rgba(255,255,255,.8))}
.city-landing .city-block p:last-child{margin-bottom:0}
.city-landing .city-services{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.city-landing .city-service{padding:14px 16px}
.city-landing .city-service b{display:block;margin-bottom:4px;font-size:14px}
.city-landing .city-service span{font-size:13px;line-height:1.5;color:var(--muted,rgba(255,255,255,.75))}
.city-landing .city-faq details{border-top:1px solid var(--line,rgba(255,255,255,.12));padding:12px 0}
.city-landing .city-faq details:first-of-type{border-top:0}
.city-landing .city-faq summary{cursor:pointer;font-weight:600;font-size:15px;list-style:none}
.city-landing .city-faq summary::-webkit-details-marker{display:none}
.city-landing .city-faq summary::after{content:"+";float:right;color:var(--brand,#D32F2F);font-weight:700}
.city-landing .city-faq details[open] summary::after{content:"–"}
.city-landing .city-faq details p{margin:10px 0 0}
.city-landing .city-links{display:flex;flex-wrap:wrap;gap:10px}
.city-landing .city-links a{display:inline-flex;padding:9px 14px;border-radius:999px;border:1px solid var(--line,rgba(255,255,255,.14));color:var(--text,#fff);text-decoration:none;font-size:13px}
.city-landing .city-links a:hover{border-color:var(--brand,#D32F2F)}
.city-landing .city-final{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.city-landing .city-final h2{margin:0}
.city-landing .area-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:22px}
.city-landing .area-card{display:flex;flex-direction:column;gap:8px;text-decoration:none;color:inherit}
.city-landing .area-card b{font-size:16px}
.city-landing .area-card span{font-size:13px;line-height:1.55;color:var(--muted,rgba(255,255,255,.75))}
.city-landing .area-card em{font-style:normal;font-size:13px;font-weight:600;color:var(--brand,#D32F2F)}
@media (max-width:900px){.city-landing .city-hero{grid-template-columns:1fr}.city-landing .city-services,.city-landing .area-grid{grid-template-columns:1fr 1fr}}
@media (max-width:640px){.city-landing .city-services,.city-landing .area-grid{grid-template-columns:1fr}}
</style>
	<?php
}
add_action( 'wp_head', 'road_aid_city_landing_styles', 20 );
