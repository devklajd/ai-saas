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
function road_aid_city_service_catalog( $lang = 'en' ) {
	$catalog = array(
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
	if ( 'en' !== $lang && function_exists( 'road_aid_city_service_catalog_i18n' ) ) {
		$catalog = array_merge( $catalog, road_aid_city_service_catalog_i18n( $lang ) );
	}
	return $catalog;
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
			'nearby'    => array( 'roadside-assistance-ksamil', 'roadside-assistance-himara', 'roadside-assistance-gjirokaster', 'roadside-assistance-vlora' ),
			'nearby_text' => array( 'Delvinë', 'Konispol', 'Lukovë' ),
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
			'nearby'    => array( 'roadside-assistance-saranda', 'roadside-assistance-himara', 'roadside-assistance-gjirokaster' ),
			'nearby_text' => array( 'Butrint', 'Konispol' ),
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
			'nearby'    => array( 'roadside-assistance-tirana-airport', 'roadside-assistance-durres', 'roadside-assistance-elbasan' ),
			'nearby_text' => array( 'Krujë', 'Vorë', 'Kamëz' ),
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
			'nearby'    => array( 'roadside-assistance-tirana', 'roadside-assistance-durres', 'roadside-assistance-lezhe' ),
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
			'nearby'    => array( 'roadside-assistance-himara', 'roadside-assistance-fier', 'roadside-assistance-saranda', 'roadside-assistance-durres' ),
			'nearby_text' => array( 'Orikum', 'Dhërmi', 'Radhimë' ),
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
			'nearby'    => array( 'roadside-assistance-tirana', 'roadside-assistance-tirana-airport', 'roadside-assistance-fier' ),
			'nearby_text' => array( 'Golem', 'Kavajë', 'Shijak' ),
		),

		'roadside-assistance-shkoder' => array(
			'city'      => 'Shkoder',
			'short'     => 'Shkodër',
			'region'    => 'Shkodër County, northern Albania',
			'h1'        => 'Roadside Assistance in Shkodër',
			'lead'      => '24/7 towing, breakdown help and English-speaking support in Shkodër, around the lake and on the roads to Montenegro and the Alps.',
			'seo_title' => 'Roadside Assistance Shkoder 24/7 | Tow Truck Shkodër | Road Aid Europe',
			'meta'      => 'Car broken down in Shkodër? Road Aid Europe sends 24/7 towing, jump-starts, tire changes, fuel and lockout help in Shkodër, Velipojë and on the road to Montenegro.',
			'geo'       => array( 42.0693, 19.5126 ),
			'intro'     => array(
				'Shkodër is the main city of northern Albania and the crossroads for drivers coming from Montenegro, heading south to Tirana or up into the Albanian Alps. Its flat streets are full of bicycles, and the roads out of the city lead quickly to border queues, lake shores and mountain passes, so a breakdown here can happen in very different settings.',
				'Road Aid Europe dispatches roadside help in Shkodër 24 hours a day. Call us, share your location and we send the nearest partner technician or tow truck. Our team speaks English, so foreign drivers, rental customers and travellers on their way to Theth or Montenegro get clear answers and updates.',
			),
			'local_title' => 'Where we help around Shkodër',
			'local'     => array(
				'Shkodër city centre, the pedestrian area around Rruga Kolë Idromeno and residential districts',
				'The road to Rozafa Castle and the Buna and Drin bridges',
				'The SH1 north to Koplik and the Hani i Hotit border crossing with Montenegro',
				'The lake road towards Shirokë and Zogaj, and the Muriqan border crossing',
				'The road to Velipojë beach and the SH1 south towards Lezhë and Tirana',
			),
			'scenarios_title' => 'Common breakdowns we see in Shkodër',
			'scenarios' => array(
				'Cars that overheat or will not restart in long summer queues at the border',
				'Brake and clutch problems after the mountain drive back from Theth',
				'Punctures on rural roads around the lake and towards Velipojë',
				'Winter flooding on low roads that leaves cars stranded',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'fuel', 'lockout', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Shkodër?',
					'a' => 'Yes. Road Aid Europe takes calls 24 hours a day, 7 days a week, and dispatches towing and roadside help to Shkodër and the surrounding area at any time.',
				),
				array(
					'q' => 'Can you help if I break down near the Montenegro border?',
					'a' => 'Yes. We cover the roads to Hani i Hotit and Muriqan on the Albanian side. Tell us which side of the border you are on and how far from the checkpoint, and we send help or arrange towing back to Shkodër.',
				),
				array(
					'q' => 'Can you tow my car from Shkodër to Tirana?',
					'a' => 'Yes. We can tow to a workshop in Shkodër or arrange transport to Tirana or another city if that is where you want the car repaired.',
				),
				array(
					'q' => 'Do you help foreign drivers and rental cars in Shkodër?',
					'a' => 'Yes. Our team speaks English and regularly helps tourists, rental customers and drivers passing through on their way to Montenegro or the Alps.',
				),
			),
			'nearby'    => array( 'roadside-assistance-lezhe', 'roadside-assistance-theth', 'roadside-assistance-tirana' ),
			'nearby_text' => array( 'Koplik', 'Velipojë', 'Vau i Dejës', 'Hani i Hotit' ),
		),

		'roadside-assistance-lezhe' => array(
			'city'      => 'Lezhe',
			'short'     => 'Lezhë',
			'region'    => 'Lezhë County, northern Albania',
			'h1'        => 'Roadside Assistance in Lezhë',
			'lead'      => '24/7 towing and breakdown help in Lezhë, Shëngjin and on the SH1 and A1 junction between Tirana, Shkodër and Kosovo.',
			'seo_title' => 'Roadside Assistance Lezhe 24/7 | Tow Truck Lezhë & Shëngjin | Road Aid Europe',
			'meta'      => 'Breakdown in Lezhë or Shëngjin? Road Aid Europe helps 24/7 with towing, jump-starts, punctures, fuel and lockouts on the SH1 and the road to Kosovo. Call now.',
			'geo'       => array( 41.7836, 19.6436 ),
			'intro'     => array(
				'Lezhë sits where Albania\'s main north–south road meets the routes to the coast and to Kosovo. Traffic between Tirana and Shkodër, summer visitors heading to Shëngjin beach and drivers turning onto the Rruga e Kombit motorway at Milot all pass through here, which makes it one of the busiest stretches of road in the north.',
				'Road Aid Europe sends roadside help to Lezhë around the clock. Whether you have a flat battery in Shëngjin, a puncture on the SH1 or need a tow after an accident, call us with your location and direction of travel and we dispatch the nearest partner to you.',
			),
			'local_title' => 'Where we help around Lezhë',
			'local'     => array(
				'Lezhë town centre and the Skanderbeg Memorial area',
				'The SH1 between Laç, Lezhë and Shkodër',
				'Shëngjin port, the beach strip and the road to Rana e Hedhun',
				'The Kune–Vain lagoon road and Tale beach',
				'The Milot junction and the start of the A1 motorway towards Kukës and Kosovo',
			),
			'scenarios_title' => 'Typical situations we handle in Lezhë',
			'scenarios' => array(
				'Breakdowns and minor collisions in heavy traffic on the SH1',
				'Flat batteries and lockouts at Shëngjin beach car parks',
				'Overheating at the start of the long climb on the A1 towards Kukës',
				'Punctures on beach access roads and rural lanes',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'accident', 'fuel', 'lockout', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Is roadside assistance available 24/7 in Lezhë?',
					'a' => 'Yes. You can call Road Aid Europe at any hour. We dispatch help to Lezhë, Shëngjin and the main roads around them day and night.',
				),
				array(
					'q' => 'What should I do if I break down on the SH1 near Lezhë?',
					'a' => 'Pull over as far as you safely can, switch on your hazard lights, wear a reflective vest, place the warning triangle and call us with your direction of travel and the nearest town or landmark.',
				),
				array(
					'q' => 'Do you cover Shëngjin beach?',
					'a' => 'Yes. Shëngjin and the nearby beaches are part of our Lezhë service area, including the port and the beach car parks.',
				),
				array(
					'q' => 'Can you tow my car from Lezhë to Tirana or Shkodër?',
					'a' => 'Yes. We can take the car to a local workshop or arrange transport to Tirana, Shkodër or another city of your choice.',
				),
			),
			'nearby'    => array( 'roadside-assistance-shkoder', 'roadside-assistance-kukes', 'roadside-assistance-tirana-airport' ),
			'nearby_text' => array( 'Shëngjin', 'Milot', 'Laç', 'Rubik' ),
		),

		'roadside-assistance-theth' => array(
			'city'      => 'Theth',
			'short'     => 'Theth',
			'region'    => 'Albanian Alps, Shkodër County',
			'h1'        => 'Roadside Assistance in Theth',
			'lead'      => 'Breakdown help and towing on the mountain road to Theth National Park, from Koplik and Boga over the Qafa e Thorës pass.',
			'seo_title' => 'Roadside Assistance Theth | Tow Truck Albanian Alps | Road Aid Europe',
			'meta'      => 'Car problem on the road to Theth? Road Aid Europe helps 24/7 with towing, punctures, flat batteries and recovery between Shkodër, Boga and Theth National Park.',
			'geo'       => array( 42.3953, 19.7744 ),
			'intro'     => array(
				'Theth is one of the most visited places in the Albanian Alps, and the drive there is part of the adventure. The road climbs from the Shkodër plain through Koplik and Boga to the Qafa e Thorës pass before dropping in tight hairpins into the valley. It is now asphalted, but it is steep, narrow in places and far from the nearest workshop.',
				'Road Aid Europe dispatches recovery to the Theth road and the national park area. Because of the distances, help takes longer to arrive than in the city, so call us as early as possible and share your location while you still have mobile signal. We send the nearest suitable vehicle and arrange towing back to Shkodër if the car cannot be fixed on the spot.',
			),
			'local_title' => 'Where we help on the Theth route',
			'local'     => array(
				'The SH1 from Shkodër to Koplik and the turn-off towards Boga',
				'Boga village and the climb to the Qafa e Thorës pass',
				'The hairpin descent into the Theth valley',
				'Theth village, guesthouse car parks and the roads to the Blue Eye trailhead and Grunas',
				'The Shkodër lake shore section at the start of the route',
			),
			'scenarios_title' => 'Common problems on the Theth road',
			'scenarios' => array(
				'Overheated brakes or a burning clutch on the long descent and climb',
				'Punctures and wheel damage from rocks and road edges',
				'Low cars scraping or getting stuck on rough parking areas and side tracks',
				'Snow, ice and rockfall outside summer, when the pass can close',
			),
			'focus'     => array( 'towing', 'tire', 'jumpstart', 'accident', 'fuel', 'repair', 'replacement', 'lockout', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Can a tow truck reach Theth?',
					'a' => 'Yes. The road to Theth is asphalted and recovery vehicles can reach the valley. Arrival takes longer than in a city because of the distance and the mountain road, and we give you an estimated time when you call.',
				),
				array(
					'q' => 'There is little mobile signal near Theth. What should I do?',
					'a' => 'If you notice a problem, call us before you lose signal and send your location. If you are already without signal, walk to the nearest point with coverage or ask a guesthouse to call us for you.',
				),
				array(
					'q' => 'Is the Theth road open all year?',
					'a' => 'In winter and early spring the Qafa e Thorës pass can be closed or dangerous because of snow and ice. Check conditions before you travel, and use winter tires or chains when required.',
				),
				array(
					'q' => 'Where will my car be repaired if it breaks down in Theth?',
					'a' => 'Theth has no full workshops, so cars that cannot be fixed on the spot are usually towed to a trusted workshop in Shkodër.',
				),
			),
			'nearby'    => array( 'roadside-assistance-shkoder', 'roadside-assistance-lezhe' ),
			'nearby_text' => array( 'Boga', 'Koplik', 'Razëm' ),
		),

		'roadside-assistance-kukes' => array(
			'city'      => 'Kukes',
			'short'     => 'Kukës',
			'region'    => 'Kukës County, north-east Albania',
			'h1'        => 'Roadside Assistance in Kukës',
			'lead'      => '24/7 towing and breakdown help in Kukës and on the A1 Rruga e Kombit motorway between Durrës and the Morinë border with Kosovo.',
			'seo_title' => 'Roadside Assistance Kukes 24/7 | A1 Motorway Tow Truck | Road Aid Europe',
			'meta'      => 'Broken down in Kukës or on the A1 to Kosovo? Road Aid Europe sends 24/7 towing, jump-starts, tire changes and fuel to Kukës, Kalimash and the Morinë border.',
			'geo'       => array( 42.0769, 20.4219 ),
			'intro'     => array(
				'Kukës is the gateway between Albania and Kosovo. The A1 motorway, known as Rruga e Kombit, links the coast to the Morinë border through long climbs, tunnels and remote mountain sections. In summer it carries heavy traffic from the diaspora and holidaymakers, and in winter it can be cold and snowy.',
				'Road Aid Europe dispatches roadside help to Kukës and the A1 24 hours a day. If you break down on the motorway, call us with your direction of travel and the nearest tunnel, exit or kilometre sign, and we send the nearest partner tow truck or technician.',
			),
			'local_title' => 'Where we help around Kukës',
			'local'     => array(
				'Kukës town, the lake shore and the area around the Drin bridges',
				'The A1 motorway between Milot, Rrëshen, Kalimash and Kukës',
				'The Kalimash tunnel and the mountain sections of Rruga e Kombit',
				'The Morinë border crossing with Kosovo',
				'Roads towards Has, Krumë and Tropojë',
			),
			'scenarios_title' => 'Common breakdowns around Kukës',
			'scenarios' => array(
				'Overheating on the long climbs of the A1 in summer',
				'Cars that stall in queues at the Morinë border',
				'Flat batteries and diesel problems in cold winter mornings',
				'Long-distance trips where the car needs towing to a city workshop',
			),
			'focus'     => array( 'towing', 'jumpstart', 'fuel', 'tire', 'accident', 'repair', 'replacement', 'lockout', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you cover the A1 motorway (Rruga e Kombit) to Kosovo?',
					'a' => 'Yes. We dispatch help along the A1 between Milot and the Morinë border, including the tunnel and mountain sections around Kalimash.',
				),
				array(
					'q' => 'What should I tell you if I break down on the A1?',
					'a' => 'Tell us your direction of travel, the nearest exit, tunnel or kilometre marker and the type of car. If you can, send your location from your phone. Stay behind the barrier while you wait.',
				),
				array(
					'q' => 'Can you tow my car from Kukës to Tirana?',
					'a' => 'Yes. We can tow to a workshop in Kukës or arrange longer transport to Tirana, Durrës or another city.',
				),
				array(
					'q' => 'Is your Kukës service available at night and in winter?',
					'a' => 'Yes. We take calls 24/7 all year. In snow or ice, arrival times can be longer, and we keep you updated while help is on the way.',
				),
			),
			'nearby'    => array( 'roadside-assistance-lezhe', 'roadside-assistance-shkoder', 'roadside-assistance-tirana' ),
			'nearby_text' => array( 'Morinë', 'Kalimash', 'Krumë', 'Tropojë' ),
		),

		'roadside-assistance-elbasan' => array(
			'city'      => 'Elbasan',
			'short'     => 'Elbasan',
			'region'    => 'Elbasan County, central Albania',
			'h1'        => 'Roadside Assistance in Elbasan',
			'lead'      => '24/7 towing and breakdown help in Elbasan, on the Tirana–Elbasan road and on the route east to Lake Ohrid and North Macedonia.',
			'seo_title' => 'Roadside Assistance Elbasan 24/7 | Tow Truck Elbasan | Road Aid Europe',
			'meta'      => 'Need a tow truck in Elbasan? Road Aid Europe helps 24/7 with towing, jump-starts, tire changes, fuel and lockouts in Elbasan and on the Tirana–Elbasan road.',
			'geo'       => array( 41.1125, 20.0822 ),
			'intro'     => array(
				'Elbasan is a major city in central Albania and a key stop on the old Via Egnatia route. Drivers pass through on the way from Tirana to Lake Ohrid, Pogradec, Korçë and the Qafë Thanë border with North Macedonia, and the city itself has busy streets and a large industrial area with heavy truck traffic.',
				'Road Aid Europe dispatches roadside help to Elbasan 24 hours a day. Call us with your location and we send the nearest partner tow truck or technician, whether you are in the city centre, on the Tirana road or on the way east through the Shkumbin valley.',
			),
			'local_title' => 'Where we help around Elbasan',
			'local'     => array(
				'Elbasan city centre, the castle area and residential districts',
				'The Tirana–Elbasan road, including the tunnel section',
				'The Shkumbin valley road east to Librazhd and the Qafë Thanë border',
				'The industrial zone and the road to Cërrik and Gramsh',
				'The road west towards Peqin and the coast',
			),
			'scenarios_title' => 'Common breakdowns in Elbasan',
			'scenarios' => array(
				'Overheating on the climb between Tirana and Elbasan',
				'Punctures and wheel damage on busy roads with heavy truck traffic',
				'Cars that will not start after standing in the summer heat',
				'Collisions on the main roads where the car cannot be driven',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'accident', 'fuel', 'lockout', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Elbasan?',
					'a' => 'Yes. Road Aid Europe takes calls 24 hours a day and dispatches help to Elbasan and the surrounding roads at any time.',
				),
				array(
					'q' => 'Do you cover the road between Tirana and Elbasan?',
					'a' => 'Yes. The Tirana–Elbasan road is one of the routes we cover most often, in both directions.',
				),
				array(
					'q' => 'Can you help on the way to Lake Ohrid or North Macedonia?',
					'a' => 'Yes. We cover the road east through Librazhd to the Qafë Thanë border and on to Pogradec on the Albanian side.',
				),
				array(
					'q' => 'Can you tow my car from Elbasan to Tirana?',
					'a' => 'Yes. We can tow to a local workshop in Elbasan or arrange transport to Tirana or another city.',
				),
			),
			'nearby'    => array( 'roadside-assistance-tirana', 'roadside-assistance-pogradec', 'roadside-assistance-berat' ),
			'nearby_text' => array( 'Librazhd', 'Cërrik', 'Gramsh', 'Peqin' ),
		),

		'roadside-assistance-korce' => array(
			'city'      => 'Korce',
			'short'     => 'Korçë',
			'region'    => 'Korçë County, south-east Albania',
			'h1'        => 'Roadside Assistance in Korçë',
			'lead'      => '24/7 towing and breakdown help in Korçë, Voskopojë and Dardhë, and on the roads to the Kapshticë border with Greece.',
			'seo_title' => 'Roadside Assistance Korce 24/7 | Tow Truck Korçë | Road Aid Europe',
			'meta'      => 'Breakdown in Korçë? Road Aid Europe sends 24/7 towing, jump-starts, tire changes, fuel and lockout help in Korçë, Voskopojë, Dardhë and towards Kapshticë.',
			'geo'       => array( 40.6186, 20.7808 ),
			'intro'     => array(
				'Korçë is the main city of south-east Albania, set on a high plateau surrounded by mountains. It is a popular weekend and winter destination, with mountain villages like Voskopojë and Dardhë close by, and it is the first large Albanian city for many drivers entering from Greece at Kapshticë.',
				'Road Aid Europe dispatches roadside help to Korçë 24 hours a day. Winters here are cold and snowy, so flat batteries, cars that will not start and slippery mountain roads are common. Call us with your location and we send the nearest partner technician or tow truck.',
			),
			'local_title' => 'Where we help around Korçë',
			'local'     => array(
				'Korçë city centre, the Old Bazaar area and residential districts',
				'The mountain roads to Voskopojë and Dardhë',
				'The road to Bilisht and the Kapshticë border crossing with Greece',
				'The SH3 north towards Maliq and Pogradec',
				'The SH75 south towards Ersekë and Leskovik',
			),
			'scenarios_title' => 'Common breakdowns in Korçë',
			'scenarios' => array(
				'Flat batteries and cars that will not start on cold winter mornings',
				'Cars stuck or sliding on snowy roads to Voskopojë and Dardhë',
				'Punctures on mountain and village roads',
				'Breakdowns after long drives from Greece or Tirana',
			),
			'focus'     => array( 'jumpstart', 'towing', 'tire', 'fuel', 'lockout', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide roadside assistance in Korçë in winter?',
					'a' => 'Yes. We work 24/7 all year. In snow and ice, arrival can take longer, especially in the mountain villages, and we keep you updated while help is on the way.',
				),
				array(
					'q' => 'Can you help on the road to Voskopojë or Dardhë?',
					'a' => 'Yes. Both villages are part of our Korçë service area. Share your exact location, as some roads have limited signs.',
				),
				array(
					'q' => 'Do you cover the Kapshticë border with Greece?',
					'a' => 'Yes. We cover the road through Bilisht to the Kapshticë crossing on the Albanian side.',
				),
				array(
					'q' => 'Can you tow my car from Korçë to Tirana?',
					'a' => 'Yes. We can tow to a workshop in Korçë or arrange longer transport to Tirana or another city.',
				),
			),
			'nearby'    => array( 'roadside-assistance-pogradec', 'roadside-assistance-permet', 'roadside-assistance-elbasan' ),
			'nearby_text' => array( 'Voskopojë', 'Dardhë', 'Bilisht', 'Ersekë' ),
		),

		'roadside-assistance-pogradec' => array(
			'city'      => 'Pogradec',
			'short'     => 'Pogradec',
			'region'    => 'Lake Ohrid, Korçë County',
			'h1'        => 'Roadside Assistance in Pogradec',
			'lead'      => '24/7 towing and breakdown help in Pogradec, along the Lake Ohrid shore and on the roads to North Macedonia and Korçë.',
			'seo_title' => 'Roadside Assistance Pogradec 24/7 | Lake Ohrid Tow Truck | Road Aid Europe',
			'meta'      => 'Car broken down in Pogradec? Road Aid Europe helps 24/7 with towing, jump-starts, punctures, fuel and lockouts on Lake Ohrid, Tushemisht and Qafë Thanë.',
			'geo'       => array( 40.9025, 20.6525 ),
			'intro'     => array(
				'Pogradec sits on the southern shore of Lake Ohrid and is one of Albania\'s favourite lake destinations. In summer the lakeside promenade, Drilon and Tushemisht fill with visitors, and the town is a crossing point for drivers going to and from North Macedonia.',
				'Road Aid Europe sends roadside help to Pogradec around the clock. Whether your car will not start at a lakeside restaurant, you have a puncture on the road to Tushemisht or you need a tow on the way to Korçë, call us and we dispatch the nearest partner.',
			),
			'local_title' => 'Where we help around Pogradec',
			'local'     => array(
				'Pogradec town centre and the lakeside promenade',
				'The lake road to Drilon, Tushemisht and the border with North Macedonia near Sveti Naum',
				'The SH3 north along the lake to Lin and the Qafë Thanë border crossing',
				'The SH3 south towards Maliq and Korçë',
				'Villages and holiday homes along the lake shore',
			),
			'scenarios_title' => 'Typical situations we handle in Pogradec',
			'scenarios' => array(
				'Flat batteries and lockouts at lakeside car parks',
				'Breakdowns in summer border traffic towards North Macedonia',
				'Punctures on village roads around the lake',
				'Cold-start problems in winter',
			),
			'focus'     => array( 'jumpstart', 'towing', 'tire', 'lockout', 'fuel', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Is roadside assistance available 24/7 in Pogradec?',
					'a' => 'Yes. You can call Road Aid Europe at any hour, and we dispatch help to Pogradec and the lake shore day and night.',
				),
				array(
					'q' => 'Do you cover the border crossings with North Macedonia?',
					'a' => 'Yes. We cover the Albanian side of the roads to Qafë Thanë and Tushemisht.',
				),
				array(
					'q' => 'Can you tow my car from Pogradec to Korçë or Tirana?',
					'a' => 'Yes. We can tow to a local workshop or arrange transport to Korçë, Tirana or another city.',
				),
				array(
					'q' => 'Do you help tourists in Pogradec?',
					'a' => 'Yes. Our team speaks English and helps visitors, rental customers and drivers from abroad.',
				),
			),
			'nearby'    => array( 'roadside-assistance-korce', 'roadside-assistance-elbasan' ),
			'nearby_text' => array( 'Tushemisht', 'Drilon', 'Lin', 'Qafë Thanë' ),
		),

		'roadside-assistance-berat' => array(
			'city'      => 'Berat',
			'short'     => 'Berat',
			'region'    => 'Berat County, central Albania',
			'h1'        => 'Roadside Assistance in Berat',
			'lead'      => '24/7 towing and breakdown help in Berat, on the castle road and on the routes to Fier, Kuçovë and the Osumi Canyon.',
			'seo_title' => 'Roadside Assistance Berat 24/7 | Tow Truck Berat | Road Aid Europe',
			'meta'      => 'Breakdown in Berat? Road Aid Europe sends 24/7 towing, jump-starts, tire changes, fuel and lockout help in Berat, on the castle road and to the Osumi Canyon.',
			'geo'       => array( 40.7058, 19.9522 ),
			'intro'     => array(
				'Berat, the UNESCO "city of a thousand windows", is one of the most visited towns in Albania. Its old quarters of Mangalem and Gorica sit on steep slopes, and the cobbled road up to the castle is a real test for clutches and brakes. Many visitors continue to the Osumi Canyon or Mount Tomorr on narrower roads.',
				'Road Aid Europe dispatches roadside help to Berat 24 hours a day. Call us with your location, whether you are below the castle, in a hotel car park or on the way to Çorovodë, and we send the nearest partner technician or tow truck.',
			),
			'local_title' => 'Where we help around Berat',
			'local'     => array(
				'Berat town centre, Mangalem, Gorica and the riverside boulevard',
				'The steep cobbled road up to Berat Castle',
				'The road to Ura Vajgurore, Kuçovë and Lushnjë',
				'The SH72 towards Fier and the coast',
				'The road south-east to Çorovodë and the Osumi Canyon',
			),
			'scenarios_title' => 'Common breakdowns in Berat',
			'scenarios' => array(
				'Clutch and brake problems on the steep castle road',
				'Cars that overheat in summer traffic and heat',
				'Punctures on rough roads to the Osumi Canyon and Mount Tomorr',
				'Small knocks and lockouts in narrow streets and tight parking',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'lockout', 'fuel', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Berat?',
					'a' => 'Yes. Road Aid Europe takes calls 24/7 and dispatches help to Berat and the surrounding area at any time.',
				),
				array(
					'q' => 'Can you help on the road up to Berat Castle?',
					'a' => 'Yes. Tell us where on the castle road you are. If the car cannot be driven safely, we arrange suitable recovery to bring it down.',
				),
				array(
					'q' => 'Do you cover the Osumi Canyon area?',
					'a' => 'Yes. We dispatch help on the road to Çorovodë and the canyon. Arrival takes longer than in town because of the distance.',
				),
				array(
					'q' => 'Can you tow my car from Berat to Tirana?',
					'a' => 'Yes. We can tow to a local workshop in Berat or arrange transport to Tirana, Fier or another city.',
				),
			),
			'nearby'    => array( 'roadside-assistance-fier', 'roadside-assistance-elbasan', 'roadside-assistance-vlora' ),
			'nearby_text' => array( 'Kuçovë', 'Ura Vajgurore', 'Çorovodë', 'Lushnjë' ),
		),

		'roadside-assistance-fier' => array(
			'city'      => 'Fier',
			'short'     => 'Fier',
			'region'    => 'Fier County, south-west Albania',
			'h1'        => 'Roadside Assistance in Fier',
			'lead'      => '24/7 towing and breakdown help in Fier and on the main roads to Vlora, Tirana, Berat and the south.',
			'seo_title' => 'Roadside Assistance Fier 24/7 | Tow Truck Fier | Road Aid Europe',
			'meta'      => 'Need a tow truck in Fier? Road Aid Europe helps 24/7 with towing, jump-starts, tire changes, fuel and lockouts in Fier, Lushnjë, Patos and on the Fier–Vlora road.',
			'geo'       => array( 40.7239, 19.5561 ),
			'intro'     => array(
				'Fier is the main road junction of south-west Albania. Traffic from Tirana and Durrës splits here towards Vlora and the Riviera, Berat, and the south via Tepelenë and Gjirokastër. It is also close to the ancient city of Apollonia and to the beaches at Seman and Divjakë.',
				'Road Aid Europe dispatches roadside help to Fier 24 hours a day. If you break down in town, on the bypass or on one of the main roads out of Fier, call us with your location and direction of travel and we send the nearest partner tow truck or technician.',
			),
			'local_title' => 'Where we help around Fier',
			'local'     => array(
				'Fier city centre and the bypass',
				'The road north to Lushnjë, Rrogozhinë, Durrës and Tirana',
				'The Fier–Vlora road',
				'The roads to Patos, Roskovec, Ballsh and Berat',
				'Apollonia, Seman beach and the Divjakë–Karavasta area',
			),
			'scenarios_title' => 'Common breakdowns around Fier',
			'scenarios' => array(
				'Breakdowns and collisions at busy junctions and roundabouts',
				'Overheating in summer traffic on the way to the coast',
				'Punctures on rural roads and beach access tracks',
				'Long-distance trips where the car needs towing to a workshop',
			),
			'focus'     => array( 'towing', 'accident', 'jumpstart', 'tire', 'fuel', 'lockout', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Fier?',
					'a' => 'Yes. We take calls 24 hours a day and dispatch help to Fier and the surrounding roads at any time.',
				),
				array(
					'q' => 'Do you cover the road between Fier and Vlora?',
					'a' => 'Yes. The Fier–Vlora road is part of our regular coverage, in both directions.',
				),
				array(
					'q' => 'Can you tow my car from Fier to Tirana?',
					'a' => 'Yes. We can tow to a local workshop in Fier or arrange transport to Tirana, Durrës or another city.',
				),
				array(
					'q' => 'Do you help foreign drivers in Fier?',
					'a' => 'Yes. Our team speaks English and regularly helps tourists and rental customers passing through Fier.',
				),
			),
			'nearby'    => array( 'roadside-assistance-vlora', 'roadside-assistance-berat', 'roadside-assistance-durres' ),
			'nearby_text' => array( 'Lushnjë', 'Patos', 'Ballsh', 'Divjakë' ),
		),

		'roadside-assistance-gjirokaster' => array(
			'city'      => 'Gjirokaster',
			'short'     => 'Gjirokastër',
			'region'    => 'Gjirokastër County, southern Albania',
			'h1'        => 'Roadside Assistance in Gjirokastër',
			'lead'      => '24/7 towing and breakdown help in Gjirokastër, in the Drino valley and on the road to the Kakavijë border with Greece.',
			'seo_title' => 'Roadside Assistance Gjirokaster 24/7 | Tow Truck Gjirokastër | Road Aid Europe',
			'meta'      => 'Car broken down in Gjirokastër? Road Aid Europe sends 24/7 towing, jump-starts, tire changes, fuel and lockout help in Gjirokastër, Kakavijë and the Drino valley.',
			'geo'       => array( 40.0758, 20.1389 ),
			'intro'     => array(
				'Gjirokastër is a UNESCO-listed stone city on the slopes above the Drino valley. Its steep, cobbled lanes lead up to the castle and the old bazaar, and the main road below is the route to the Kakavijë crossing, the busiest border between Albania and Greece. Many drivers also pass through on the way to Saranda and the Blue Eye.',
				'Road Aid Europe dispatches roadside help to Gjirokastër 24 hours a day. Call us with your location, whether you are in the old town, on the SH4 or in the border queue, and we send the nearest partner tow truck or technician.',
			),
			'local_title' => 'Where we help around Gjirokastër',
			'local'     => array(
				'The old town, the bazaar and the road up to Gjirokastër Castle',
				'The new town and the SH4 through the Drino valley',
				'The Kakavijë border crossing with Greece',
				'The road north to Tepelenë and the Vjosa valley',
				'The Muzinë pass road towards the Blue Eye and Saranda, and the road to Libohovë',
			),
			'scenarios_title' => 'Common breakdowns in Gjirokastër',
			'scenarios' => array(
				'Clutch and brake problems on steep cobbled streets',
				'Cars slipping on wet stone or struggling on tight bends in the old town',
				'Cars that overheat or will not restart in border queues at Kakavijë',
				'Punctures and breakdowns on the long road through the valley',
			),
			'focus'     => array( 'towing', 'jumpstart', 'tire', 'fuel', 'lockout', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Gjirokastër?',
					'a' => 'Yes. Road Aid Europe takes calls 24/7 and dispatches help to Gjirokastër and the Drino valley at any time.',
				),
				array(
					'q' => 'Can you help near the Kakavijë border?',
					'a' => 'Yes. We cover the Albanian side of the road to Kakavijë. Tell us which side of the checkpoint you are on so we can send help to the right place.',
				),
				array(
					'q' => 'Can you help in the narrow streets of the old town?',
					'a' => 'Yes. Tell us the exact street or nearest landmark. If a large truck cannot reach you, we send a smaller vehicle or move the car to a place where it can be recovered.',
				),
				array(
					'q' => 'Can you tow my car from Gjirokastër to Saranda or Tirana?',
					'a' => 'Yes. We can tow to a local workshop or arrange transport to Saranda, Tirana or another city.',
				),
			),
			'nearby'    => array( 'roadside-assistance-saranda', 'roadside-assistance-permet', 'roadside-assistance-himara' ),
			'nearby_text' => array( 'Tepelenë', 'Kakavijë', 'Libohovë', 'Delvinë' ),
		),

		'roadside-assistance-permet' => array(
			'city'      => 'Permet',
			'short'     => 'Përmet',
			'region'    => 'Vjosa valley, Gjirokastër County',
			'h1'        => 'Roadside Assistance in Përmet',
			'lead'      => 'Towing and breakdown help in Përmet, the Vjosa valley and on the mountain road between Tepelenë, Leskovik and Korçë.',
			'seo_title' => 'Roadside Assistance Permet 24/7 | Tow Truck Vjosa Valley | Road Aid Europe',
			'meta'      => 'Breakdown in Përmet or the Vjosa valley? Road Aid Europe helps 24/7 with towing, punctures, flat batteries and fuel on the road to Bënjë, Leskovik and Korçë.',
			'geo'       => array( 40.2336, 20.3517 ),
			'intro'     => array(
				'Përmet is a small town on the Vjosa river, known for its thermal baths at Bënjë, rafting and the mountain scenery of the Nemërçka range. The road here follows the river through the Këlcyrë gorge and continues as a winding mountain road to Leskovik, Ersekë and Korçë, with long stretches between towns.',
				'Road Aid Europe dispatches roadside help to Përmet and the Vjosa valley. Because of the distances, arrival takes longer than in a city, so call us early and share your location. If the car cannot be repaired on the spot, we arrange towing to a workshop in a larger town.',
			),
			'local_title' => 'Where we help around Përmet',
			'local'     => array(
				'Përmet town centre and the riverside',
				'The road from Tepelenë through the Këlcyrë gorge',
				'The road to the Bënjë thermal baths and the Lengarica canyon',
				'The mountain road south-east to Leskovik and the Çarshovë border with Greece',
				'The SH75 onwards to Ersekë and Korçë',
			),
			'scenarios_title' => 'Common problems around Përmet',
			'scenarios' => array(
				'Punctures on gravel roads to Bënjë and river access points',
				'Overheating and brake wear on the mountain road to Leskovik',
				'Breakdowns far from the nearest workshop that need towing',
				'Running low on fuel on long stretches without stations',
			),
			'focus'     => array( 'towing', 'tire', 'fuel', 'jumpstart', 'accident', 'repair', 'replacement', 'lockout', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide roadside assistance in Përmet?',
					'a' => 'Yes. We take calls 24/7 and dispatch help to Përmet and the Vjosa valley. Arrival takes longer than in a city, and we give you an estimate when you call.',
				),
				array(
					'q' => 'Can you help on the road to the Bënjë thermal baths?',
					'a' => 'Yes. Share your exact location, as the last part of the road is narrow and partly unpaved.',
				),
				array(
					'q' => 'Do you cover the mountain road between Përmet and Korçë?',
					'a' => 'Yes. We cover the SH75 through Leskovik and Ersekë to Korçë.',
				),
				array(
					'q' => 'Where will my car be repaired if it breaks down near Përmet?',
					'a' => 'Small repairs can be done locally. For bigger repairs we tow the car to a workshop in Gjirokastër, Korçë or another city of your choice.',
				),
			),
			'nearby'    => array( 'roadside-assistance-gjirokaster', 'roadside-assistance-korce' ),
			'nearby_text' => array( 'Këlcyrë', 'Bënjë', 'Leskovik', 'Tepelenë' ),
		),

		'roadside-assistance-himara' => array(
			'city'      => 'Himara',
			'short'     => 'Himarë',
			'region'    => 'Albanian Riviera, Vlora County',
			'h1'        => 'Roadside Assistance in Himarë',
			'lead'      => '24/7 towing and breakdown help in Himarë, Dhërmi, Jale and along the Riviera coastal road over the Llogara Pass.',
			'seo_title' => 'Roadside Assistance Himara 24/7 | Riviera Tow Truck | Road Aid Europe',
			'meta'      => 'Car broken down in Himarë or Dhërmi? Road Aid Europe sends 24/7 towing, jump-starts, tire changes, fuel and lockout help along the Riviera and the Llogara Pass.',
			'geo'       => array( 40.1017, 19.7447 ),
			'intro'     => array(
				'Himarë is the heart of the Albanian Riviera. The coastal road from Vlora climbs over the Llogara Pass and drops in hairpins to Dhërmi, then runs past Jale, Himarë, Porto Palermo, Borsh and Qeparo towards Saranda. In summer it is busy with rental cars and campervans, and many beaches are reached by steep, narrow access roads.',
				'Road Aid Europe dispatches roadside help along the Riviera 24 hours a day. Call us with your location, whether you are on the Llogara descent, at a beach car park or in Himarë town, and we send the nearest partner technician or tow truck.',
			),
			'local_title' => 'Where we help around Himarë',
			'local'     => array(
				'Himarë town, Spile beach, Livadh and the old village above the bay',
				'The SH8 over the Llogara Pass and the descent to Dhërmi',
				'Dhërmi, Drymades, Jale and the beach access roads, including Gjipe',
				'Porto Palermo, Borsh, Qeparo and Lukovë on the road south',
				'The coastal road onwards to Saranda',
			),
			'scenarios_title' => 'Common breakdowns on the Riviera',
			'scenarios' => array(
				'Overheated brakes on the Llogara descent and steep beach roads',
				'Cars that overheat on the climb in summer heat',
				'Punctures and stuck cars on gravel beach access tracks',
				'Flat batteries and lockouts at beach car parks',
			),
			'focus'     => array( 'towing', 'tire', 'jumpstart', 'lockout', 'fuel', 'accident', 'repair', 'replacement', 'english' ),
			'faq'       => array(
				array(
					'q' => 'Do you provide 24/7 roadside assistance in Himarë?',
					'a' => 'Yes. Road Aid Europe takes calls 24/7 and dispatches help to Himarë and the whole Riviera, including summer nights and weekends.',
				),
				array(
					'q' => 'Can you help on the Llogara Pass?',
					'a' => 'Yes. We cover the SH8 over Llogara in both directions. If your brakes feel soft or smell hot, stop in a safe place, let them cool and call us.',
				),
				array(
					'q' => 'Can a tow truck reach the beaches near Himarë?',
					'a' => 'Most beach car parks can be reached. Some very steep or narrow tracks cannot take a large truck, and in that case we find the safest way to move the car.',
				),
				array(
					'q' => 'Where will my car be repaired if it breaks down near Himarë?',
					'a' => 'Small problems can often be fixed on the spot. For bigger repairs we tow the car to a trusted workshop in Vlora or Saranda.',
				),
			),
			'nearby'    => array( 'roadside-assistance-vlora', 'roadside-assistance-saranda', 'roadside-assistance-ksamil' ),
			'nearby_text' => array( 'Dhërmi', 'Jale', 'Borsh', 'Qeparo', 'Porto Palermo' ),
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
	if ( ! $slug ) {
		return null;
	}
	$all = road_aid_city_landings();
	if ( isset( $all[ $slug ] ) ) {
		$data           = $all[ $slug ];
		$data['lang']   = 'en';
		$data['source'] = $slug;
	} else {
		$data = function_exists( 'road_aid_get_city_translation' ) ? road_aid_get_city_translation( $slug ) : null;
		if ( ! $data ) {
			return null;
		}
	}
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
		$is_translation = function_exists( 'road_aid_city_landing_translations' ) && array_key_exists( $slug, road_aid_city_landing_translations() );
		if ( $slug && ( array_key_exists( $slug, road_aid_city_landings() ) || $is_translation ) ) {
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
	return 'Road Aid Europe service areas: 24/7 roadside assistance and towing in Tirana, Durrës, Vlora, Saranda, Ksamil, Himarë, Shkodër, Berat, Gjirokastër, Korçë and across Albania.';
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
		$catalog = road_aid_city_service_catalog( $city['lang'] );
		$ui      = road_aid_city_ui( $city['lang'] );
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
					'name'        => sprintf( $ui['service_in'], $catalog[ $key ]['name'], $city['short'] ),
					'description' => $catalog[ $key ]['desc'],
				),
			);
		}

		$service = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => sprintf( $ui['service_name'], $city['short'] ),
			'serviceType' => $ui['service_type'],
			'inLanguage'  => 'sq' === $city['lang'] ? 'sq-AL' : $city['lang'],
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
				'name'            => sprintf( $ui['offer_catalog'], $city['short'] ),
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
			'inLanguage' => 'sq' === $city['lang'] ? 'sq-AL' : $city['lang'],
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
.city-landing .city-langs{display:flex;flex-wrap:wrap;align-items:center;gap:6px 12px;margin:14px 0 0;font-size:13px}
.city-landing .city-langs span{color:var(--muted,rgba(255,255,255,.7))}
.city-landing .city-langs a{color:var(--brand,#D32F2F);text-decoration:none;font-weight:600}
.city-landing .city-langs b{font-weight:700}
.city-landing .area-group-title{font-size:18px;margin:6px 0 12px}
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


/**
 * Link to a city landing in the requested language when a translation exists.
 *
 * @param string $slug English landing slug.
 * @param string $lang Language code.
 * @return array{url:string, label:string}
 */
function road_aid_city_link_for_lang( $slug, $lang ) {
	$all   = road_aid_city_landings();
	$group = function_exists( 'road_aid_city_translation_group' ) ? road_aid_city_translation_group( $slug ) : array( 'en' => $slug );
	if ( 'en' !== $lang && isset( $group[ $lang ] ) ) {
		$t = road_aid_get_city_translation( $group[ $lang ] );
		return array(
			'url'   => road_aid_city_landing_url( $group[ $lang ] ),
			'label' => $t['h1'],
		);
	}
	$labels = array( 'es' => 'Asistencia en carretera en %s' );
	if ( 'en' === $lang ) {
		$label = $all[ $slug ]['h1'];
	} elseif ( isset( $labels[ $lang ] ) ) {
		$label = sprintf( $labels[ $lang ], $all[ $slug ]['short'] );
	} else {
		$ui    = road_aid_city_ui( $lang );
		$label = sprintf( $ui['city_link'], $all[ $slug ]['short'] );
	}
	return array(
		'url'   => road_aid_city_landing_url( $slug ),
		'label' => $label,
	);
}

/**
 * Turn the homepage "Cities we cover" list into links to the city landings.
 *
 * @param string $html Homepage HTML.
 * @return string
 */
function road_aid_link_home_coverage_cities( $html ) {
	if ( ! preg_match( '/<ul class="mock-coverage-cities">(.*?)<\/ul>/s', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$lang  = function_exists( 'road_aid_get_current_lang' ) ? road_aid_get_current_lang() : 'en';
	$map   = road_aid_city_landing_slugs_by_name();
	$names = array();
	preg_match_all( '/<li>\s*([^<]+?)\s*<\/li>/', $m[1][0], $items );
	foreach ( $items[1] as $name ) {
		$names[] = html_entity_decode( $name );
	}
	foreach ( array( 'Himara', 'Pogradec', 'Permet', 'Theth' ) as $extra ) {
		if ( ! in_array( $extra, $names, true ) ) {
			$names[] = $extra;
		}
	}
	$list = '';
	foreach ( $names as $name ) {
		if ( isset( $map[ $name ] ) ) {
			$link  = road_aid_city_link_for_lang( $map[ $name ], $lang );
			$list .= '<li><a href="' . esc_url( $link['url'] ) . '" title="' . esc_attr( $link['label'] ) . '">' . esc_html( $name ) . '</a></li>';
		} else {
			$list .= '<li>' . esc_html( $name ) . '</li>';
		}
	}
	$labels = array(
		'en' => 'All service areas',
		'sq' => 'Të gjitha zonat e shërbimit',
		'it' => 'Tutte le zone servite',
		'es' => 'Todas las zonas de servicio',
		'de' => 'Alle Einsatzgebiete',
	);
	$all_label = isset( $labels[ $lang ] ) ? $labels[ $lang ] : $labels['en'];
	$replacement = '<ul class="mock-coverage-cities">' . $list . '</ul>'
		. '<p class="mock-coverage-all"><a href="' . esc_url( road_aid_city_landing_url( road_aid_service_areas_slug() ) ) . '">' . esc_html( $all_label ) . ' →</a></p>'
		. '<style>.mock-coverage-cities a{color:inherit;text-decoration:none}.mock-coverage-cities a:hover{color:var(--brand,#D32F2F);text-decoration:underline}.mock-coverage-all{margin:12px 0 0;font-size:14px;font-weight:600}.mock-coverage-all a{color:var(--brand,#D32F2F);text-decoration:none}.mock-coverage-all a:hover{text-decoration:underline}</style>';
	return substr( $html, 0, $m[0][1] ) . $replacement . substr( $html, $m[0][1] + strlen( $m[0][0] ) );
}

/**
 * Name variants used to spot city mentions in blog posts.
 *
 * @return array<string, string[]>
 */
function road_aid_city_name_variants() {
	return array(
		'roadside-assistance-tirana'         => array( 'Tirana', 'Tiranë', 'Tiranes', 'Tiranës' ),
		'roadside-assistance-tirana-airport' => array( 'Rinas', 'Tirana Airport', 'Tirana International Airport', 'Aeroporti i Rinasit', 'aeroporto di Tirana', 'Flughafen Tirana' ),
		'roadside-assistance-durres'         => array( 'Durres', 'Durrës', 'Durazzo' ),
		'roadside-assistance-vlora'          => array( 'Vlora', 'Vlorë', 'Vlore', 'Valona', 'Llogara' ),
		'roadside-assistance-saranda'        => array( 'Saranda', 'Sarandë', 'Sarande' ),
		'roadside-assistance-ksamil'         => array( 'Ksamil', 'Butrint', 'Butrinto' ),
		'roadside-assistance-himara'         => array( 'Himara', 'Himarë', 'Himare', 'Dhërmi', 'Dhermi' ),
		'roadside-assistance-shkoder'        => array( 'Shkoder', 'Shkodër', 'Shkodra', 'Scutari' ),
		'roadside-assistance-lezhe'          => array( 'Lezhe', 'Lezhë', 'Shëngjin', 'Shengjin' ),
		'roadside-assistance-theth'          => array( 'Theth' ),
		'roadside-assistance-kukes'          => array( 'Kukes', 'Kukës', 'Rruga e Kombit' ),
		'roadside-assistance-elbasan'        => array( 'Elbasan' ),
		'roadside-assistance-korce'          => array( 'Korce', 'Korçë', 'Korça', 'Korca' ),
		'roadside-assistance-pogradec'       => array( 'Pogradec', 'Ohrid' ),
		'roadside-assistance-berat'          => array( 'Berat' ),
		'roadside-assistance-fier'           => array( 'Fier' ),
		'roadside-assistance-gjirokaster'    => array( 'Gjirokaster', 'Gjirokastër', 'Gjirokastra', 'Argirocastro', 'Kakavijë', 'Kakavija' ),
		'roadside-assistance-permet'         => array( 'Permet', 'Përmet', 'Vjosa' ),
	);
}

/**
 * Append "roadside assistance near you" links to blog posts, led by the cities the post mentions.
 *
 * @param string $content Post content.
 * @return string
 */
function road_aid_blog_city_links( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$lang = get_post_meta( get_the_ID(), '_rae_lang', true );
	$lang = $lang ? $lang : 'en';
	$text = wp_strip_all_tags( $content . ' ' . get_the_title() );
	$hits = array();
	foreach ( road_aid_city_name_variants() as $slug => $variants ) {
		foreach ( $variants as $variant ) {
			if ( preg_match( '/(*UCP)\b' . preg_quote( $variant, '/' ) . '\b/iu', $text ) ) {
				$hits[] = $slug;
				break;
			}
		}
	}
	$defaults = array( 'roadside-assistance-tirana', 'roadside-assistance-saranda', 'roadside-assistance-vlora', 'roadside-assistance-durres', 'roadside-assistance-ksamil', 'roadside-assistance-himara' );
	$slugs    = array_slice( array_values( array_unique( array_merge( $hits, $defaults ) ) ), 0, max( 6, min( count( $hits ), 8 ) ) );

	$headings = array(
		'en' => 'Roadside assistance near you',
		'sq' => 'Asistencë rrugore pranë jush',
		'it' => 'Soccorso stradale vicino a te',
		'es' => 'Asistencia en carretera cerca de ti',
		'de' => 'Pannenhilfe in Ihrer Nähe',
	);
	$intros = array(
		'en' => 'Local pages with roads, common breakdowns and answers for each area:',
		'sq' => 'Faqe lokale me rrugët, defektet më të shpeshta dhe përgjigje për çdo zonë:',
		'it' => 'Pagine locali con strade, guasti più comuni e risposte per ogni zona:',
		'es' => 'Páginas locales con carreteras, averías habituales y respuestas para cada zona:',
		'de' => 'Lokale Seiten mit Straßen, typischen Pannen und Antworten für jede Region:',
	);
	$all_labels = array(
		'en' => 'All service areas',
		'sq' => 'Të gjitha zonat e shërbimit',
		'it' => 'Tutte le zone servite',
		'es' => 'Todas las zonas de servicio',
		'de' => 'Alle Einsatzgebiete',
	);
	$l = isset( $headings[ $lang ] ) ? $lang : 'en';

	$links = '';
	foreach ( $slugs as $slug ) {
		$link   = road_aid_city_link_for_lang( $slug, $lang );
		$links .= '<li><a href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a></li>';
	}
	$links .= '<li><a href="' . esc_url( road_aid_city_landing_url( road_aid_service_areas_slug() ) ) . '">' . esc_html( $all_labels[ $l ] ) . ' →</a></li>';

	return $content
		. '<aside class="rae-blog-cities" aria-label="' . esc_attr( $headings[ $l ] ) . '">'
		. '<h2>' . esc_html( $headings[ $l ] ) . '</h2>'
		. '<p>' . esc_html( $intros[ $l ] ) . '</p>'
		. '<ul>' . $links . '</ul>'
		. '</aside>'
		. '<style>.rae-blog-cities{margin:36px 0 8px;padding:20px 22px;border:1px solid var(--line,rgba(0,0,0,.1));border-radius:16px}.rae-blog-cities h2{margin:0 0 6px;font-size:1.2rem}.rae-blog-cities p{margin:0 0 12px}.rae-blog-cities ul{display:flex;flex-wrap:wrap;gap:8px;margin:0;padding:0;list-style:none}.rae-blog-cities li{margin:0}.rae-blog-cities a{display:inline-flex;padding:7px 12px;border-radius:999px;border:1px solid var(--line,rgba(0,0,0,.14));text-decoration:none;font-size:14px}.rae-blog-cities a:hover{border-color:var(--brand,#D32F2F)}</style>';
}
add_filter( 'the_content', 'road_aid_blog_city_links', 30 );

require_once __DIR__ . '/city-landings-i18n.php';
