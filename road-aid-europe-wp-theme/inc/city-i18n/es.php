<?php
/**
 * Spanish city landing pages.
 *
 * @package RoadAidEurope
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Spanish translations keyed by page slug. `source` is the English landing slug.
 *
 * @return array<string, array<string, mixed>>
 */
function road_aid_city_translations_es() {
	return array(
		'asistencia-carretera-saranda' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-saranda',
			'short'     => 'Saranda',
			'region'    => 'Condado de Vlora, Riviera albanesa',
			'h1'        => 'Asistencia en carretera en Saranda',
			'lead'      => 'Grúa, ayuda en caso de avería y atención en inglés 24/7 en Saranda y en toda la Riviera albanesa del sur.',
			'seo_title' => 'Asistencia en Carretera Saranda 24/7 | Grúa Saranda | Road Aid Europe',
			'meta'      => '¿Avería en Saranda? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda, combustible y apertura de coches en Saranda, Ksamil y la Riviera.',
			'intro'     => array(
				'Saranda es la puerta de entrada a la Riviera albanesa del sur, y en verano sus carreteras reciben a los pasajeros del ferri de Corfú, coches de alquiler de toda Europa y miles de excursiones a las playas. Cuando un coche se avería aquí, suele ocurrir en el peor momento: en el paseo marítimo en pleno tráfico, en una calle empinada sobre la bahía o a la salida de la ciudad hacia Ksamil o el Ojo Azul.',
				'Road Aid Europe envía asistencia en carretera a Saranda las 24 horas del día. Llámanos, comparte tu ubicación y te enviamos la grúa o el técnico colaborador más cercano. Nuestro equipo habla inglés, así que puedes explicar lo ocurrido y recibir información clara, tanto si conduces tu propio coche como uno de alquiler.',
			),
			'local_title' => 'Dónde ayudamos en Saranda y alrededores',
			'local'     => array(
				'El centro de Saranda, el paseo marítimo y la zona del puerto',
				'La carretera Saranda–Ksamil–Butrinto (SH81) a lo largo de la costa',
				'La carretera del paso de Muzina hacia el Ojo Azul (Syri i Kaltër), Delvina y Gjirokastër',
				'La carretera costera hacia el norte, por Lukovë y Borsh hasta Himarë',
				'La carretera del castillo de Lëkurësi y los barrios de la ladera sobre la bahía',
				'Conductores que llegan en ferri desde Corfú y siguen hacia el interior o las playas',
			),
			'scenarios_title' => 'Averías habituales en Saranda',
			'scenarios' => array(
				'Sobrecalentamiento o problemas de embrague en calles empinadas y en el tráfico lento del verano',
				'Baterías descargadas después de que el coche haya estado al sol con el aire acondicionado encendido',
				'Pinchazos en caminos rurales irregulares y accesos a las playas',
				'Coches de alquiler que no arrancan después del ferri o de un largo viaje desde Tirana',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Saranda?',
					'a' => 'Sí. Road Aid Europe atiende llamadas las 24 horas del día, los 7 días de la semana, y envía grúas y asistencia a Saranda y a la Riviera cercana a cualquier hora, también de noche y los fines de semana.',
				),
				array(
					'q' => '¿Cuánto tarda en llegar la ayuda en Saranda?',
					'a' => 'El tiempo de llegada depende de dónde estés, de la hora y del tráfico del verano. Cuando llamas, localizamos al colaborador disponible más cercano y te damos un tiempo estimado de llegada antes de que salga la grúa.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche desde Saranda a otra ciudad?',
					'a' => 'Sí. Podemos llevarlo a un taller local en Saranda u organizar un transporte más largo, por ejemplo a Gjirokastër, Vlora o Tirana, si es allí donde hay que reparar el coche.',
				),
				array(
					'q' => 'Conduzco un coche de alquiler. ¿Podéis ayudarme igualmente?',
					'a' => 'Sí. Muchas de nuestras llamadas en Saranda son de turistas con coches de alquiler. Te ayudamos en el lugar y podemos coordinarnos con tu empresa de alquiler. Ten a mano el contrato de alquiler y la matrícula del coche cuando llames.',
				),
				array(
					'q' => '¿Puedo conseguir un coche de sustitución mientras reparan el mío en Saranda?',
					'a' => 'En muchos casos, sí. Pregunta a nuestro equipo por un coche de sustitución cuando llames; la disponibilidad depende de la temporada y del tipo de vehículo que necesites.',
				),
			),
			'nearby_text' => array( 'Delvinë', 'Konispol', 'Lukovë' ),
		),

		'asistencia-carretera-ksamil' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-ksamil',
			'short'     => 'Ksamil',
			'region'    => 'Cerca de Saranda y del Parque Nacional de Butrinto',
			'h1'        => 'Asistencia en carretera en Ksamil',
			'lead'      => 'Ayuda en caso de avería, grúa y apertura de coches 24/7 en Ksamil, en las carreteras de las playas y hacia Butrinto.',
			'seo_title' => 'Asistencia en Carretera Ksamil 24/7 | Grúa Ksamil | Road Aid Europe',
			'meta'      => '¿Avería en Ksamil? Road Aid Europe te ayuda 24/7 con grúa, baterías descargadas, pinchazos, combustible y llaves dentro del coche cerca de las playas y Butrinto.',
			'intro'     => array(
				'Ksamil es uno de los lugares de veraneo más concurridos de Albania. Sus playas, islotes y restaurantes se encuentran a lo largo de carreteras estrechas que se llenan rápidamente de coches de alquiler, motos y vehículos aparcados, y muchos visitantes conducen aquí por primera vez. Una batería descargada en el aparcamiento de la playa o un pinchazo en un camino de grava pueden arruinar rápidamente un día de vacaciones.',
				'Road Aid Europe envía asistencia en carretera a Ksamil a cualquier hora. Dinos dónde estás —en una playa, en tu apartamento, en la carretera a Butrinto— y te enviamos el técnico o la grúa colaboradora más cercana. Si el coche no se puede reparar en el lugar, organizamos el remolque a un taller de confianza, normalmente en la cercana Saranda.',
			),
			'local_title' => 'Dónde ayudamos en Ksamil y alrededores',
			'local'     => array(
				'El pueblo de Ksamil, la franja de playas y las carreteras a los miradores de las islas',
				'Los aparcamientos de las playas y las calles estrechas entre apartamentos y restaurantes',
				'La carretera SH81 entre Ksamil y Saranda',
				'La carretera hacia el sur al Parque Nacional de Butrinto y el canal de Vivari',
				'Las rutas hacia Konispol y el paso fronterizo de Qafë Botë con Grecia',
			),
			'scenarios_title' => 'Situaciones típicas que atendemos en Ksamil',
			'scenarios' => array(
				'Llaves olvidadas dentro del coche en la playa o llaves perdidas en la arena',
				'Baterías descargadas tras dejar las luces o el aire acondicionado encendidos con el calor',
				'Pinchazos y ruedas atascadas en accesos de grava y arena',
				'Pequeños golpes al aparcar y coches que hay que sacar de huecos estrechos',
			),
			'faq'       => array(
				array(
					'q' => '¿Hay asistencia en carretera 24 horas en Ksamil?',
					'a' => 'Sí. Puedes llamar a Road Aid Europe a cualquier hora. Enviamos ayuda a Ksamil y a la zona de Butrinto de día y de noche, también los fines de semana de temporada alta.',
				),
				array(
					'q' => 'Me he dejado las llaves dentro del coche en la playa de Ksamil. ¿Qué hago?',
					'a' => 'Llámanos y comparte tu ubicación. Te enviamos un técnico que puede abrir la mayoría de los coches sin causar daños. Si has perdido las llaves, te ayudamos a conseguir una llave de repuesto o a transportar el coche.',
				),
				array(
					'q' => '¿Adónde llevarán mi coche si no se puede reparar en Ksamil?',
					'a' => 'Ksamil tiene pocos talleres, así que los coches suelen remolcarse a un taller de confianza en Saranda, a poca distancia al norte por la costa. Te decimos adónde va el coche y te mantenemos informado.',
				),
				array(
					'q' => '¿Ayudáis a turistas que no hablan albanés?',
					'a' => 'Sí. Nuestro equipo habla inglés y está acostumbrado a ayudar cada verano a conductores extranjeros y clientes de coches de alquiler en Ksamil.',
				),
			),
			'nearby_text' => array( 'Butrint', 'Konispol' ),
		),

		'asistencia-carretera-himara' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-himara',
			'short'     => 'Himara',
			'region'    => 'Riviera albanesa, condado de Vlora',
			'h1'        => 'Asistencia en carretera en Himara',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Himara, Dhërmi, Jale y a lo largo de la carretera costera de la Riviera por el paso de Llogara.',
			'seo_title' => 'Asistencia en Carretera Himara 24/7 | Grúa Riviera | Road Aid Europe',
			'meta'      => '¿Avería en Himara o Dhërmi? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda, combustible y apertura de coches en la Riviera y en Llogara.',
			'intro'     => array(
				'Himara es el corazón de la Riviera albanesa. La carretera costera desde Vlora sube por el paso de Llogara y baja en curvas cerradas hasta Dhërmi, y después pasa por Jale, Himara, Porto Palermo, Borsh y Qeparo en dirección a Saranda. En verano está llena de coches de alquiler y autocaravanas, y a muchas playas se llega por accesos empinados y estrechos.',
				'Road Aid Europe envía asistencia en carretera a lo largo de la Riviera las 24 horas del día. Llámanos con tu ubicación, ya estés en la bajada de Llogara, en el aparcamiento de una playa o en el pueblo de Himara, y te enviamos el técnico o la grúa colaboradora más cercana.',
			),
			'local_title' => 'Dónde ayudamos en Himara y alrededores',
			'local'     => array(
				'El pueblo de Himara, la playa de Spile, Livadh y el pueblo antiguo sobre la bahía',
				'La SH8 por el paso de Llogara y la bajada hacia Dhërmi',
				'Dhërmi, Drymades, Jale y los accesos a las playas, incluida Gjipe',
				'Porto Palermo, Borsh, Qeparo y Lukovë en la carretera hacia el sur',
				'La carretera costera hasta Saranda',
			),
			'scenarios_title' => 'Averías habituales en la Riviera',
			'scenarios' => array(
				'Frenos sobrecalentados en la bajada de Llogara y en las carreteras empinadas de las playas',
				'Coches que se sobrecalientan en las subidas con el calor del verano',
				'Pinchazos y coches atascados en los caminos de grava hacia las playas',
				'Baterías descargadas y llaves dentro del coche en los aparcamientos de las playas',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Himara?',
					'a' => 'Sí. Road Aid Europe atiende llamadas 24/7 y envía ayuda a Himara y a toda la Riviera, también en las noches de verano y los fines de semana.',
				),
				array(
					'q' => '¿Podéis ayudarme en el paso de Llogara?',
					'a' => 'Sí. Cubrimos la SH8 por Llogara en ambos sentidos. Si notas los frenos blandos o huelen a quemado, para en un lugar seguro, deja que se enfríen y llámanos.',
				),
				array(
					'q' => '¿Puede una grúa llegar a las playas cerca de Himara?',
					'a' => 'Se puede llegar a la mayoría de los aparcamientos de las playas. Algunos caminos muy empinados o estrechos no admiten una grúa grande, y en ese caso buscamos la forma más segura de mover el coche.',
				),
				array(
					'q' => '¿Dónde repararán mi coche si se avería cerca de Himara?',
					'a' => 'Los problemas pequeños a menudo se pueden resolver en el lugar. Para reparaciones mayores, remolcamos el coche a un taller de confianza en Vlora o Saranda.',
				),
			),
			'nearby_text' => array( 'Dhërmi', 'Jale', 'Borsh', 'Qeparo', 'Porto Palermo' ),
		),

		'asistencia-carretera-tirana' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-tirana',
			'short'     => 'Tirana',
			'region'    => 'Capital de Albania',
			'h1'        => 'Asistencia en carretera en Tirana',
			'lead'      => 'Grúa, arranque de batería, cambio de rueda y apertura de coches 24/7 en cualquier punto de Tirana y en las principales carreteras alrededor de la capital.',
			'seo_title' => 'Asistencia en Carretera Tirana 24/7 | Grúa Tirana | Road Aid Europe',
			'meta'      => '¿Necesitas una grúa en Tirana? Road Aid Europe ofrece asistencia en carretera 24/7: grúa, arranque de batería, cambio de rueda, combustible y ayuda en accidentes.',
			'intro'     => array(
				'Tirana es la ciudad con más tráfico de Albania y el punto de partida de la mayoría de los viajes por carretera en el país. El tráfico denso en la circunvalación, los garajes estrechos, las carreteras empinadas que suben al Dajti y las largas colas en las salidas de la ciudad castigan a los coches, sobre todo con el calor del verano.',
				'Road Aid Europe tiene su base en Tirana y envía asistencia en carretera por toda la capital las 24 horas del día. Tanto si tu coche no arranca en el garaje de un edificio como si tienes un pinchazo en la circunvalación o necesitas una grúa después de un accidente, llámanos y enviamos ayuda a tu ubicación exacta.',
			),
			'local_title' => 'Dónde ayudamos en Tirana y alrededores',
			'local'     => array(
				'El centro de Tirana, Blloku, la zona del Gran Parque y los barrios residenciales',
				'La circunvalación de Tirana (Unaza) y los principales bulevares',
				'La autopista Tirana–Durrës y la ruta al Aeropuerto Internacional de Tirana',
				'La carretera Tirana–Elbasan, incluido el tramo del túnel de Krrabë',
				'Tirana East Gate (TEG), los centros comerciales y sus aparcamientos',
				'La carretera de montaña del Dajti y los pueblos en las afueras de la ciudad',
			),
			'scenarios_title' => 'Averías habituales en Tirana',
			'scenarios' => array(
				'Coches que no arrancan en garajes subterráneos o tras estar parados varios días',
				'Sobrecalentamiento en el tráfico de arranque y parada durante el verano',
				'Pinchazos y daños en las ruedas por baches y bordillos',
				'Colisiones leves en las que el coche no se puede conducir con seguridad',
			),
			'faq'       => array(
				array(
					'q' => '¿Tenéis grúa 24/7 en Tirana?',
					'a' => 'Sí. Road Aid Europe envía grúas y técnicos de asistencia en carretera en Tirana las 24 horas del día, todos los días del año.',
				),
				array(
					'q' => '¿Podéis ayudarme si mi coche está atrapado en un garaje subterráneo?',
					'a' => 'Sí. Indícanos la altura del garaje y su ubicación cuando llames. Primero enviamos un técnico y, si hay que mover el coche, un vehículo de remolque adecuado para el acceso.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche a un taller o concesionario concreto en Tirana?',
					'a' => 'Sí. Podemos llevar el coche a tu taller o concesionario preferido, o recomendarte un taller colaborador de confianza y coordinar la reparación por ti.',
				),
				array(
					'q' => '¿Ofrecéis coches de sustitución en Tirana?',
					'a' => 'Sí, según disponibilidad. Un coche de sustitución te permite seguir moviéndote mientras reparan tu vehículo. Pregunta a nuestro equipo cuando llames.',
				),
			),
			'nearby_text' => array( 'Krujë', 'Vorë', 'Kamëz' ),
		),

		'asistencia-carretera-aeropuerto-tirana' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-tirana-airport',
			'short'     => 'Aeropuerto de Tirana',
			'region'    => 'Rinas, cerca de Tirana',
			'h1'        => 'Asistencia en carretera en el aeropuerto de Tirana',
			'lead'      => 'Ayuda 24/7 para coches de alquiler y vehículos particulares en el Aeropuerto Internacional de Tirana (Rinas), desde averías en el aparcamiento hasta grúa y Fly & Fix.',
			'seo_title' => 'Asistencia en Carretera Aeropuerto Tirana 24/7 | Grúa | Road Aid Europe',
			'meta'      => '¿Problemas con el coche en el aeropuerto de Tirana? Road Aid Europe te ayuda 24/7 en Rinas con batería, grúa, cambio de rueda, llaves y el servicio Fly & Fix.',
			'intro'     => array(
				'El Aeropuerto Internacional de Tirana Nënë Tereza, en Rinas, es donde la mayoría de los visitantes recogen su coche de alquiler y donde muchos residentes dejan su propio coche mientras viajan. Una batería descargada tras una semana en el aparcamiento, un testigo de aviso encendido en el primer trayecto al salir de la zona de alquiler o un pinchazo en la carretera del aeropuerto pueden detener tu viaje antes de empezar.',
				'Road Aid Europe ofrece asistencia en carretera en el aeropuerto de Tirana a cualquier hora. Te ayudamos en el lugar, en los aparcamientos y en las carreteras de acceso, remolcamos el coche a un taller si es necesario y podemos organizar un coche de sustitución. Con nuestro servicio Fly & Fix también puedes dejar tu coche en el aeropuerto para un mantenimiento aprobado mientras estás fuera.',
			),
			'local_title' => 'Dónde ayudamos en el aeropuerto de Tirana y alrededores',
			'local'     => array(
				'Los aparcamientos de corta y larga estancia del aeropuerto',
				'Las zonas de recogida y devolución de coches de alquiler en Rinas',
				'La carretera de acceso al aeropuerto y el cruce de Rinas',
				'La conexión con la autopista Tirana–Durrës hacia Tirana y Durrës',
				'Hoteles y aparcamientos en Rinas y en los pueblos cercanos',
			),
			'scenarios_title' => 'Situaciones típicas en el aeropuerto',
			'scenarios' => array(
				'Batería descargada después de que el coche haya estado en el aparcamiento del aeropuerto durante un viaje',
				'Testigos de aviso o alertas de presión de neumáticos en el coche de alquiler justo después de recogerlo',
				'Llaves olvidadas dentro del coche mientras cargas el equipaje',
				'Averías de camino a coger un vuelo, cuando el tiempo es crucial',
			),
			'extra'     => array(
				'title' => 'Fly & Fix en el aeropuerto de Tirana',
				'text'  => 'Déjanos tu coche cuando salgas de viaje y recógelo revisado a tu regreso. Fly & Fix cubre el mantenimiento y las reparaciones aprobadas mientras viajas, para que tu coche esté listo cuando aterrices.',
				'url'   => 'https://www.instagram.com/flyandfixalb/',
				'label' => 'Ver Fly & Fix en Instagram',
			),
			'faq'       => array(
				array(
					'q' => '¿Podéis ayudarme con un coche de alquiler en el aeropuerto de Tirana?',
					'a' => 'Sí. Ayudamos con frecuencia a clientes de coches de alquiler en Rinas. Te asistimos en el lugar y podemos coordinarnos con tu empresa de alquiler si hay que sustituir o reparar el coche.',
				),
				array(
					'q' => 'La batería de mi coche se ha descargado durante mi viaje. ¿Podéis venir al aparcamiento del aeropuerto?',
					'a' => 'Sí. Llámanos indicando el aparcamiento y la ubicación de tu plaza y te enviamos un técnico con equipo de arranque para que puedas ponerte en marcha.',
				),
				array(
					'q' => '¿Qué es Fly & Fix?',
					'a' => 'Fly & Fix es nuestro servicio de cuidado del coche en el aeropuerto: dejas tu coche en el aeropuerto de Tirana antes del vuelo y se realizan el mantenimiento o las reparaciones aprobadas mientras estás fuera.',
				),
				array(
					'q' => '¿Hay asistencia en carretera por la noche en el aeropuerto de Tirana?',
					'a' => 'Sí. Los vuelos aterrizan a todas horas, así que nuestro equipo está disponible 24/7, también para las llegadas de madrugada.',
				),
			),
			'nearby_text' => array( 'Rinas', 'Vorë', 'Fushë-Krujë' ),
		),

		'asistencia-carretera-durres' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-durres',
			'short'     => 'Durrës',
			'region'    => 'Condado de Durrës',
			'h1'        => 'Asistencia en carretera en Durrës',
			'lead'      => 'Grúa y asistencia en carretera 24/7 en Durrës, en el puerto, en la franja de playas y en la autopista a Tirana.',
			'seo_title' => 'Asistencia en Carretera Durrës 24/7 | Grúa Durrës | Road Aid Europe',
			'meta'      => '¿Avería en Durrës? Road Aid Europe ofrece 24/7 grúa, arranque de batería, cambio de rueda, combustible y apertura de coches en Durrës, Golem y la autopista a Tirana.',
			'intro'     => array(
				'Durrës es el principal puerto de Albania y una de sus ciudades de playa más concurridas. Los ferris procedentes de Italia desembarcan coches y autocaravanas cada día, la autopista Tirana–Durrës es la carretera con más tráfico del país y, en verano, la franja de playas hacia Golem está llena de tráfico desde primera hora de la mañana hasta bien entrada la noche.',
				'Road Aid Europe envía asistencia en carretera por todo Durrës las 24 horas del día. Tanto si te has quedado atascado en el puerto después del ferri como si te has averiado en la autopista o necesitas arrancar la batería delante de tu hotel de playa, llámanos y te enviamos el técnico o la grúa colaboradora más cercana a tu ubicación.',
			),
			'local_title' => 'Dónde ayudamos en Durrës y alrededores',
			'local'     => array(
				'El centro de Durrës, el paseo marítimo y el puerto de ferris',
				'La autopista Tirana–Durrës, incluido el cruce de Vorë',
				'La franja de playas desde Durrës hasta Golem y Shkëmbi i Kavajës',
				'La carretera hacia el sur, a Kavajë, Rrogozhinë y Fier',
				'La carretera hacia el norte, a Shijak y la conexión con la autopista Durrës–Kukës',
			),
			'scenarios_title' => 'Averías habituales en Durrës',
			'scenarios' => array(
				'Coches, furgonetas y autocaravanas que no arrancan después del ferri desde Italia',
				'Averías, pinchazos y sobrecalentamiento en la autopista Tirana–Durrës',
				'Baterías descargadas delante de los hoteles de playa tras largos periodos aparcados',
				'Colisiones leves en el denso tráfico veraniego de la carretera de la playa',
			),
			'faq'       => array(
				array(
					'q' => '¿Ayudáis en el puerto de Durrës después del ferri?',
					'a' => 'Sí. Si tu vehículo tiene un problema al bajar del ferri, llámanos y enviamos ayuda a la zona del puerto o al lugar seguro más cercano donde puedas parar.',
				),
				array(
					'q' => '¿Podéis remolcar una autocaravana o un vehículo más grande en Durrës?',
					'a' => 'Indícanos el tipo de vehículo, su tamaño y su peso cuando llames. Enviamos un vehículo de rescate adecuado de nuestra red de colaboradores cuando está disponible.',
				),
				array(
					'q' => '¿Qué hago si me averío en la autopista Tirana–Durrës?',
					'a' => 'Si puedes, sitúate en el arcén, enciende las luces de emergencia, ponte el chaleco reflectante, quédate detrás de la barrera si es seguro y llámanos indicando tu sentido de circulación y el cruce más cercano.',
				),
				array(
					'q' => '¿Vuestro servicio en Durrës está disponible por la noche?',
					'a' => 'Sí. Road Aid Europe trabaja 24/7 en Durrës, también por la noche, los fines de semana y los días festivos.',
				),
			),
			'nearby_text' => array( 'Golem', 'Kavajë', 'Shijak' ),
		),

		'asistencia-carretera-vlora' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-vlora',
			'short'     => 'Vlora',
			'region'    => 'Condado de Vlora',
			'h1'        => 'Asistencia en carretera en Vlora',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Vlora, a lo largo de la bahía de Vlora y por el paso de Llogara hasta la Riviera.',
			'seo_title' => 'Asistencia en Carretera Vlora 24/7 | Grúa Vlora | Road Aid Europe',
			'meta'      => '¿Avería en Vlora o en el paso de Llogara? Road Aid Europe ofrece 24/7 grúa, arranque de batería, cambio de rueda, combustible y ayuda en Vlora, Orikum y Radhimë.',
			'intro'     => array(
				'Vlora se encuentra donde el Adriático se une con el mar Jónico, y es la última gran ciudad antes del paso de Llogara y las playas de la Riviera. Los conductores llegan por la autovía desde Fier, en ferri desde Italia o de camino al sur hacia Dhërmi y Himarë, y la larga subida de Llogara castiga los frenos, los embragues y los sistemas de refrigeración.',
				'Road Aid Europe envía asistencia en carretera a Vlora y a la costa cercana las 24 horas del día. Desde una batería descargada en el Lungomare hasta un coche que se ha sobrecalentado en la subida a Llogara, llámanos y te enviamos el técnico o la grúa colaboradora más cercana.',
			),
			'local_title' => 'Dónde ayudamos en Vlora y alrededores',
			'local'     => array(
				'El centro de Vlora, el paseo marítimo del Lungomare y la zona del puerto',
				'La autovía Fier–Vlora y las carreteras de acceso a la ciudad',
				'La carretera costera a Radhimë y Orikum',
				'La carretera del paso de Llogara (SH8) hacia Dhërmi y la Riviera',
				'Zvërnec, la zona de la laguna de Narta y la carretera hacia el norte, a Fier',
			),
			'scenarios_title' => 'Averías habituales en Vlora y alrededores',
			'scenarios' => array(
				'Sobrecalentamiento y problemas de frenos o embrague en la subida y la bajada del paso de Llogara',
				'Baterías descargadas y problemas de arranque después del ferri desde Italia',
				'Pinchazos en los accesos a las playas alrededor de Orikum y Zvërnec',
				'Accidentes y coches que se salen de la vía en los tramos sinuosos de montaña',
			),
			'faq'       => array(
				array(
					'q' => '¿Cubrís el paso de Llogara?',
					'a' => 'Sí. Enviamos ayuda en la carretera del paso de Llogara entre Orikum y Dhërmi. Si te averías en una curva, enciende las luces de emergencia, quédate detrás de la barrera si es seguro y llámanos con tu ubicación.',
				),
				array(
					'q' => '¿Hay asistencia en carretera 24/7 en Vlora?',
					'a' => 'Sí. Road Aid Europe atiende llamadas y envía ayuda en Vlora de día y de noche, todos los días del año.',
				),
				array(
					'q' => '¿Podéis ayudarme cuando llegue a Vlora en ferri?',
					'a' => 'Sí. Si tu coche no arranca o tiene un problema después de la travesía, llámanos y enviamos ayuda a la zona del puerto o a donde estés en la ciudad.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Vlora a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller local en Vlora u organizar un transporte más largo a Fier, Tirana u otra ciudad que elijas.',
				),
			),
			'nearby_text' => array( 'Orikum', 'Dhërmi', 'Radhimë' ),
		),

		'asistencia-carretera-shkoder' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-shkoder',
			'short'     => 'Shkodër',
			'region'    => 'Condado de Shkodër, norte de Albania',
			'h1'        => 'Asistencia en carretera en Shkodër',
			'lead'      => 'Grúa, ayuda en caso de avería y atención en inglés 24/7 en Shkodër, alrededor del lago y en las carreteras hacia Montenegro y los Alpes.',
			'seo_title' => 'Asistencia en Carretera Shkodër 24/7 | Grúa Shkodër | Road Aid Europe',
			'meta'      => '¿Avería en Shkodër? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda, combustible y apertura de coches en Shkodër, Velipojë y hacia Montenegro.',
			'intro'     => array(
				'Shkodër es la principal ciudad del norte de Albania y el cruce de caminos para los conductores que llegan desde Montenegro, se dirigen al sur hacia Tirana o suben a los Alpes albaneses. Sus calles llanas están llenas de bicicletas, y las carreteras que salen de la ciudad llevan enseguida a colas en la frontera, orillas del lago y puertos de montaña, así que una avería aquí puede producirse en entornos muy distintos.',
				'Road Aid Europe envía asistencia en carretera en Shkodër las 24 horas del día. Llámanos, comparte tu ubicación y te enviamos el técnico o la grúa colaboradora más cercana. Nuestro equipo habla inglés, así que los conductores extranjeros, los clientes de coches de alquiler y quienes van de camino a Theth o Montenegro reciben respuestas e información claras.',
			),
			'local_title' => 'Dónde ayudamos en Shkodër y alrededores',
			'local'     => array(
				'El centro de Shkodër, la zona peatonal en torno a Rruga Kolë Idromeno y los barrios residenciales',
				'La carretera al castillo de Rozafa y los puentes sobre el Buna y el Drin',
				'La SH1 hacia el norte, a Koplik y el paso fronterizo de Hani i Hotit con Montenegro',
				'La carretera del lago hacia Shirokë y Zogaj, y el paso fronterizo de Muriqan',
				'La carretera a la playa de Velipojë y la SH1 hacia el sur, a Lezhë y Tirana',
			),
			'scenarios_title' => 'Averías habituales en Shkodër',
			'scenarios' => array(
				'Coches que se sobrecalientan o no vuelven a arrancar en las largas colas de verano en la frontera',
				'Problemas de frenos y embrague tras el trayecto de montaña de vuelta desde Theth',
				'Pinchazos en carreteras rurales alrededor del lago y hacia Velipojë',
				'Inundaciones invernales en carreteras bajas que dejan coches atrapados',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Shkodër?',
					'a' => 'Sí. Road Aid Europe atiende llamadas las 24 horas del día, los 7 días de la semana, y envía grúas y asistencia a Shkodër y sus alrededores a cualquier hora.',
				),
				array(
					'q' => '¿Podéis ayudarme si me averío cerca de la frontera con Montenegro?',
					'a' => 'Sí. Cubrimos las carreteras a Hani i Hotit y Muriqan en el lado albanés. Dinos en qué lado de la frontera estás y a qué distancia del control, y te enviamos ayuda u organizamos el remolque de vuelta a Shkodër.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Shkodër a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller en Shkodër u organizar el transporte a Tirana u otra ciudad si es allí donde quieres reparar el coche.',
				),
				array(
					'q' => '¿Ayudáis a conductores extranjeros y coches de alquiler en Shkodër?',
					'a' => 'Sí. Nuestro equipo habla inglés y ayuda con frecuencia a turistas, clientes de coches de alquiler y conductores de paso hacia Montenegro o los Alpes.',
				),
			),
			'nearby_text' => array( 'Koplik', 'Velipojë', 'Vau i Dejës', 'Hani i Hotit' ),
		),

		'asistencia-carretera-lezhe' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-lezhe',
			'short'     => 'Lezhë',
			'region'    => 'Condado de Lezhë, norte de Albania',
			'h1'        => 'Asistencia en carretera en Lezhë',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Lezhë, Shëngjin y en el enlace de la SH1 con la A1 entre Tirana, Shkodër y Kosovo.',
			'seo_title' => 'Asistencia en Carretera Lezhë 24/7 | Grúa Shëngjin | Road Aid Europe',
			'meta'      => '¿Avería en Lezhë o Shëngjin? Road Aid Europe te ayuda 24/7 con grúa, arranque de batería, pinchazos, combustible y llaves en la SH1 y en la carretera a Kosovo.',
			'intro'     => array(
				'Lezhë se encuentra donde la principal carretera norte–sur de Albania se une con las rutas hacia la costa y hacia Kosovo. Por aquí pasan el tráfico entre Tirana y Shkodër, los veraneantes que van a la playa de Shëngjin y los conductores que toman la autopista Rruga e Kombit en Milot, lo que la convierte en uno de los tramos de carretera con más tráfico del norte.',
				'Road Aid Europe envía asistencia en carretera a Lezhë a cualquier hora. Tanto si tienes la batería descargada en Shëngjin como si has pinchado en la SH1 o necesitas una grúa después de un accidente, llámanos con tu ubicación y tu sentido de circulación y te enviamos al colaborador más cercano.',
			),
			'local_title' => 'Dónde ayudamos en Lezhë y alrededores',
			'local'     => array(
				'El centro de Lezhë y la zona del Memorial de Skanderbeg',
				'La SH1 entre Laç, Lezhë y Shkodër',
				'El puerto de Shëngjin, la franja de playas y la carretera a Rana e Hedhun',
				'La carretera de la laguna de Kune–Vain y la playa de Tale',
				'El cruce de Milot y el inicio de la autopista A1 hacia Kukës y Kosovo',
			),
			'scenarios_title' => 'Situaciones típicas que atendemos en Lezhë',
			'scenarios' => array(
				'Averías y colisiones leves en el denso tráfico de la SH1',
				'Baterías descargadas y llaves dentro del coche en los aparcamientos de la playa de Shëngjin',
				'Sobrecalentamiento al inicio de la larga subida de la A1 hacia Kukës',
				'Pinchazos en los accesos a las playas y en caminos rurales',
			),
			'faq'       => array(
				array(
					'q' => '¿Hay asistencia en carretera 24/7 en Lezhë?',
					'a' => 'Sí. Puedes llamar a Road Aid Europe a cualquier hora. Enviamos ayuda a Lezhë, Shëngjin y a las principales carreteras de la zona de día y de noche.',
				),
				array(
					'q' => '¿Qué hago si me averío en la SH1 cerca de Lezhë?',
					'a' => 'Apártate todo lo que puedas con seguridad, enciende las luces de emergencia, ponte el chaleco reflectante, coloca el triángulo de emergencia y llámanos indicando tu sentido de circulación y el pueblo o punto de referencia más cercano.',
				),
				array(
					'q' => '¿Cubrís la playa de Shëngjin?',
					'a' => 'Sí. Shëngjin y las playas cercanas forman parte de nuestra zona de servicio de Lezhë, incluidos el puerto y los aparcamientos de la playa.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Lezhë a Tirana o Shkodër?',
					'a' => 'Sí. Podemos llevar el coche a un taller local u organizar el transporte a Tirana, Shkodër u otra ciudad que elijas.',
				),
			),
			'nearby_text' => array( 'Shëngjin', 'Milot', 'Laç', 'Rubik' ),
		),

		'asistencia-carretera-theth' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-theth',
			'short'     => 'Theth',
			'region'    => 'Alpes albaneses, condado de Shkodër',
			'h1'        => 'Asistencia en carretera en Theth',
			'lead'      => 'Ayuda en caso de avería y grúa en la carretera de montaña al Parque Nacional de Theth, desde Koplik y Boga por el paso de Qafa e Thorës.',
			'seo_title' => 'Asistencia en Carretera Theth 24/7 | Grúa Alpes | Road Aid Europe',
			'meta'      => '¿Problemas con el coche camino de Theth? Road Aid Europe te ayuda 24/7 con grúa, pinchazos, baterías descargadas y rescate entre Shkodër, Boga y el parque de Theth.',
			'intro'     => array(
				'Theth es uno de los lugares más visitados de los Alpes albaneses, y el trayecto hasta allí forma parte de la aventura. La carretera sube desde la llanura de Shkodër por Koplik y Boga hasta el paso de Qafa e Thorës, antes de bajar en curvas muy cerradas hasta el valle. Ahora está asfaltada, pero es empinada, estrecha en algunos tramos y está lejos del taller más cercano.',
				'Road Aid Europe envía vehículos de rescate a la carretera de Theth y a la zona del parque nacional. Por las distancias, la ayuda tarda más en llegar que en la ciudad, así que llámanos lo antes posible y comparte tu ubicación mientras todavía tengas cobertura. Enviamos el vehículo adecuado más cercano y organizamos el remolque de vuelta a Shkodër si el coche no se puede reparar en el lugar.',
			),
			'local_title' => 'Dónde ayudamos en la ruta de Theth',
			'local'     => array(
				'La SH1 de Shkodër a Koplik y el desvío hacia Boga',
				'El pueblo de Boga y la subida al paso de Qafa e Thorës',
				'La bajada en curvas cerradas hasta el valle de Theth',
				'El pueblo de Theth, los aparcamientos de las casas de huéspedes y las carreteras al inicio del sendero del Ojo Azul y a Grunas',
				'El tramo junto al lago de Shkodër al principio de la ruta',
			),
			'scenarios_title' => 'Problemas habituales en la carretera de Theth',
			'scenarios' => array(
				'Frenos sobrecalentados o embrague quemado en la larga bajada y subida',
				'Pinchazos y daños en las ruedas por piedras y bordes de la carretera',
				'Coches bajos que rozan o se quedan atascados en aparcamientos irregulares y caminos secundarios',
				'Nieve, hielo y desprendimientos fuera del verano, cuando el paso puede cerrarse',
			),
			'faq'       => array(
				array(
					'q' => '¿Puede llegar una grúa a Theth?',
					'a' => 'Sí. La carretera a Theth está asfaltada y los vehículos de rescate pueden llegar al valle. La llegada tarda más que en una ciudad por la distancia y la carretera de montaña, y te damos un tiempo estimado cuando llamas.',
				),
				array(
					'q' => 'Cerca de Theth apenas hay cobertura móvil. ¿Qué debo hacer?',
					'a' => 'Si notas un problema, llámanos antes de perder la cobertura y envíanos tu ubicación. Si ya no tienes cobertura, camina hasta el punto más cercano con señal o pide a una casa de huéspedes que nos llame por ti.',
				),
				array(
					'q' => '¿La carretera de Theth está abierta todo el año?',
					'a' => 'En invierno y a principios de primavera, el paso de Qafa e Thorës puede estar cerrado o ser peligroso por la nieve y el hielo. Comprueba el estado de la carretera antes de viajar y usa neumáticos de invierno o cadenas cuando sea obligatorio.',
				),
				array(
					'q' => '¿Dónde repararán mi coche si se avería en Theth?',
					'a' => 'En Theth no hay talleres completos, así que los coches que no se pueden reparar en el lugar suelen remolcarse a un taller de confianza en Shkodër.',
				),
			),
			'nearby_text' => array( 'Boga', 'Koplik', 'Razëm' ),
		),

		'asistencia-carretera-kukes' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-kukes',
			'short'     => 'Kukës',
			'region'    => 'Condado de Kukës, noreste de Albania',
			'h1'        => 'Asistencia en carretera en Kukës',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Kukës y en la autopista A1 Rruga e Kombit entre Durrës y la frontera de Morinë con Kosovo.',
			'seo_title' => 'Asistencia en Carretera Kukës 24/7 | Grúa Autopista A1 | Road Aid Europe',
			'meta'      => '¿Avería en Kukës o en la A1 hacia Kosovo? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda y combustible a Kukës, Kalimash y Morinë.',
			'intro'     => array(
				'Kukës es la puerta entre Albania y Kosovo. La autopista A1, conocida como Rruga e Kombit, une la costa con la frontera de Morinë a través de largas subidas, túneles y tramos de montaña aislados. En verano soporta mucho tráfico de la diáspora y de turistas, y en invierno puede hacer frío y nevar.',
				'Road Aid Europe envía asistencia en carretera a Kukës y a la A1 las 24 horas del día. Si te averías en la autopista, llámanos indicando tu sentido de circulación y el túnel, la salida o el punto kilométrico más cercano, y te enviamos la grúa o el técnico colaborador más cercano.',
			),
			'local_title' => 'Dónde ayudamos en Kukës y alrededores',
			'local'     => array(
				'La ciudad de Kukës, la orilla del lago y la zona de los puentes sobre el Drin',
				'La autopista A1 entre Milot, Rrëshen, Kalimash y Kukës',
				'El túnel de Kalimash y los tramos de montaña de la Rruga e Kombit',
				'El paso fronterizo de Morinë con Kosovo',
				'Las carreteras hacia Has, Krumë y Tropojë',
			),
			'scenarios_title' => 'Averías habituales en Kukës y alrededores',
			'scenarios' => array(
				'Sobrecalentamiento en las largas subidas de la A1 en verano',
				'Coches que se calan en las colas de la frontera de Morinë',
				'Baterías descargadas y problemas con el diésel en las frías mañanas de invierno',
				'Viajes de larga distancia en los que el coche tiene que ser remolcado a un taller de la ciudad',
			),
			'faq'       => array(
				array(
					'q' => '¿Cubrís la autopista A1 (Rruga e Kombit) hacia Kosovo?',
					'a' => 'Sí. Enviamos ayuda a lo largo de la A1 entre Milot y la frontera de Morinë, incluidos el túnel y los tramos de montaña alrededor de Kalimash.',
				),
				array(
					'q' => '¿Qué debo deciros si me averío en la A1?',
					'a' => 'Indícanos tu sentido de circulación, la salida, el túnel o el punto kilométrico más cercano y el tipo de coche. Si puedes, envíanos tu ubicación desde el móvil. Quédate detrás de la barrera mientras esperas.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Kukës a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller en Kukës u organizar un transporte más largo a Tirana, Durrës u otra ciudad.',
				),
				array(
					'q' => '¿Vuestro servicio en Kukës está disponible por la noche y en invierno?',
					'a' => 'Sí. Atendemos llamadas 24/7 durante todo el año. Con nieve o hielo, los tiempos de llegada pueden ser más largos, y te mantenemos informado mientras la ayuda está en camino.',
				),
			),
			'nearby_text' => array( 'Morinë', 'Kalimash', 'Krumë', 'Tropojë' ),
		),

		'asistencia-carretera-elbasan' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-elbasan',
			'short'     => 'Elbasan',
			'region'    => 'Condado de Elbasan, centro de Albania',
			'h1'        => 'Asistencia en carretera en Elbasan',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Elbasan, en la carretera Tirana–Elbasan y en la ruta hacia el este, al lago de Ohrid y Macedonia del Norte.',
			'seo_title' => 'Asistencia en Carretera Elbasan 24/7 | Grúa Elbasan | Road Aid Europe',
			'meta'      => '¿Necesitas una grúa en Elbasan? Road Aid Europe te ayuda 24/7 con grúa, arranque de batería, cambio de rueda, combustible y llaves en Elbasan y en la vía a Tirana.',
			'intro'     => array(
				'Elbasan es una ciudad importante del centro de Albania y una parada clave en la antigua ruta de la Vía Egnatia. Los conductores pasan por aquí de camino de Tirana al lago de Ohrid, Pogradec, Korçë y la frontera de Qafë Thanë con Macedonia del Norte, y la propia ciudad tiene calles con mucho tráfico y una gran zona industrial con tráfico intenso de camiones.',
				'Road Aid Europe envía asistencia en carretera a Elbasan las 24 horas del día. Llámanos con tu ubicación y te enviamos la grúa o el técnico colaborador más cercano, tanto si estás en el centro de la ciudad como en la carretera de Tirana o de camino hacia el este por el valle del Shkumbin.',
			),
			'local_title' => 'Dónde ayudamos en Elbasan y alrededores',
			'local'     => array(
				'El centro de Elbasan, la zona del castillo y los barrios residenciales',
				'La carretera Tirana–Elbasan, incluido el tramo del túnel',
				'La carretera del valle del Shkumbin hacia el este, a Librazhd y la frontera de Qafë Thanë',
				'La zona industrial y la carretera a Cërrik y Gramsh',
				'La carretera hacia el oeste, a Peqin y la costa',
			),
			'scenarios_title' => 'Averías habituales en Elbasan',
			'scenarios' => array(
				'Sobrecalentamiento en la subida entre Tirana y Elbasan',
				'Pinchazos y daños en las ruedas en carreteras con mucho tráfico de camiones',
				'Coches que no arrancan después de estar parados con el calor del verano',
				'Colisiones en las carreteras principales en las que el coche no se puede conducir',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Elbasan?',
					'a' => 'Sí. Road Aid Europe atiende llamadas las 24 horas del día y envía ayuda a Elbasan y a las carreteras de los alrededores a cualquier hora.',
				),
				array(
					'q' => '¿Cubrís la carretera entre Tirana y Elbasan?',
					'a' => 'Sí. La carretera Tirana–Elbasan es una de las rutas que cubrimos con más frecuencia, en ambos sentidos.',
				),
				array(
					'q' => '¿Podéis ayudarme de camino al lago de Ohrid o a Macedonia del Norte?',
					'a' => 'Sí. Cubrimos la carretera hacia el este por Librazhd hasta la frontera de Qafë Thanë y hasta Pogradec, en el lado albanés.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Elbasan a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller local en Elbasan u organizar el transporte a Tirana u otra ciudad.',
				),
			),
			'nearby_text' => array( 'Librazhd', 'Cërrik', 'Gramsh', 'Peqin' ),
		),

		'asistencia-carretera-korce' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-korce',
			'short'     => 'Korçë',
			'region'    => 'Condado de Korçë, sureste de Albania',
			'h1'        => 'Asistencia en carretera en Korçë',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Korçë, Voskopojë y Dardhë, y en las carreteras hacia la frontera de Kapshticë con Grecia.',
			'seo_title' => 'Asistencia en Carretera Korçë 24/7 | Grúa Korçë | Road Aid Europe',
			'meta'      => '¿Avería en Korçë? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda, combustible y apertura de coches en Korçë, Voskopojë, Dardhë y Kapshticë.',
			'intro'     => array(
				'Korçë es la principal ciudad del sureste de Albania, situada en una meseta elevada rodeada de montañas. Es un destino popular de fin de semana y de invierno, con pueblos de montaña como Voskopojë y Dardhë muy cerca, y es la primera gran ciudad albanesa para muchos conductores que entran desde Grecia por Kapshticë.',
				'Road Aid Europe envía asistencia en carretera a Korçë las 24 horas del día. Aquí los inviernos son fríos y con nieve, así que las baterías descargadas, los coches que no arrancan y las carreteras de montaña resbaladizas son habituales. Llámanos con tu ubicación y te enviamos el técnico o la grúa colaboradora más cercana.',
			),
			'local_title' => 'Dónde ayudamos en Korçë y alrededores',
			'local'     => array(
				'El centro de Korçë, la zona del Bazar Antiguo y los barrios residenciales',
				'Las carreteras de montaña a Voskopojë y Dardhë',
				'La carretera a Bilisht y el paso fronterizo de Kapshticë con Grecia',
				'La SH3 hacia el norte, a Maliq y Pogradec',
				'La SH75 hacia el sur, a Ersekë y Leskovik',
			),
			'scenarios_title' => 'Averías habituales en Korçë',
			'scenarios' => array(
				'Baterías descargadas y coches que no arrancan en las frías mañanas de invierno',
				'Coches atascados o que patinan en las carreteras nevadas a Voskopojë y Dardhë',
				'Pinchazos en carreteras de montaña y caminos de pueblo',
				'Averías después de largos trayectos desde Grecia o Tirana',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera en Korçë en invierno?',
					'a' => 'Sí. Trabajamos 24/7 durante todo el año. Con nieve y hielo, la llegada puede tardar más, sobre todo en los pueblos de montaña, y te mantenemos informado mientras la ayuda está en camino.',
				),
				array(
					'q' => '¿Podéis ayudarme en la carretera a Voskopojë o Dardhë?',
					'a' => 'Sí. Ambos pueblos forman parte de nuestra zona de servicio de Korçë. Comparte tu ubicación exacta, porque algunas carreteras tienen poca señalización.',
				),
				array(
					'q' => '¿Cubrís la frontera de Kapshticë con Grecia?',
					'a' => 'Sí. Cubrimos la carretera que pasa por Bilisht hasta el paso de Kapshticë, en el lado albanés.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Korçë a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller en Korçë u organizar un transporte más largo a Tirana u otra ciudad.',
				),
			),
			'nearby_text' => array( 'Voskopojë', 'Dardhë', 'Bilisht', 'Ersekë' ),
		),

		'asistencia-carretera-pogradec' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-pogradec',
			'short'     => 'Pogradec',
			'region'    => 'Lago de Ohrid, condado de Korçë',
			'h1'        => 'Asistencia en carretera en Pogradec',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Pogradec, a orillas del lago de Ohrid y en las carreteras hacia Macedonia del Norte y Korçë.',
			'seo_title' => 'Asistencia en Carretera Pogradec 24/7 | Grúa Ohrid | Road Aid Europe',
			'meta'      => '¿Avería en Pogradec? Road Aid Europe te ayuda 24/7 con grúa, arranque de batería, pinchazos, combustible y llaves en el lago de Ohrid, Tushemisht y Qafë Thanë.',
			'intro'     => array(
				'Pogradec se encuentra en la orilla sur del lago de Ohrid y es uno de los destinos de lago favoritos de Albania. En verano, el paseo junto al lago, Drilon y Tushemisht se llenan de visitantes, y la ciudad es un punto de paso para los conductores que van y vienen de Macedonia del Norte.',
				'Road Aid Europe envía asistencia en carretera a Pogradec a cualquier hora. Tanto si tu coche no arranca junto a un restaurante del lago como si tienes un pinchazo en la carretera a Tushemisht o necesitas una grúa de camino a Korçë, llámanos y te enviamos al colaborador más cercano.',
			),
			'local_title' => 'Dónde ayudamos en Pogradec y alrededores',
			'local'     => array(
				'El centro de Pogradec y el paseo junto al lago',
				'La carretera del lago a Drilon, Tushemisht y la frontera con Macedonia del Norte cerca de Sveti Naum',
				'La SH3 hacia el norte junto al lago, a Lin y el paso fronterizo de Qafë Thanë',
				'La SH3 hacia el sur, a Maliq y Korçë',
				'Pueblos y casas de vacaciones a lo largo de la orilla del lago',
			),
			'scenarios_title' => 'Situaciones típicas que atendemos en Pogradec',
			'scenarios' => array(
				'Baterías descargadas y llaves dentro del coche en los aparcamientos junto al lago',
				'Averías en el tráfico fronterizo de verano hacia Macedonia del Norte',
				'Pinchazos en caminos de pueblo alrededor del lago',
				'Problemas de arranque en frío en invierno',
			),
			'faq'       => array(
				array(
					'q' => '¿Hay asistencia en carretera 24/7 en Pogradec?',
					'a' => 'Sí. Puedes llamar a Road Aid Europe a cualquier hora, y enviamos ayuda a Pogradec y a la orilla del lago de día y de noche.',
				),
				array(
					'q' => '¿Cubrís los pasos fronterizos con Macedonia del Norte?',
					'a' => 'Sí. Cubrimos el lado albanés de las carreteras a Qafë Thanë y Tushemisht.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Pogradec a Korçë o Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller local u organizar el transporte a Korçë, Tirana u otra ciudad.',
				),
				array(
					'q' => '¿Ayudáis a turistas en Pogradec?',
					'a' => 'Sí. Nuestro equipo habla inglés y ayuda a visitantes, clientes de coches de alquiler y conductores del extranjero.',
				),
			),
			'nearby_text' => array( 'Tushemisht', 'Drilon', 'Lin', 'Qafë Thanë' ),
		),

		'asistencia-carretera-berat' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-berat',
			'short'     => 'Berat',
			'region'    => 'Condado de Berat, centro de Albania',
			'h1'        => 'Asistencia en carretera en Berat',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Berat, en la carretera del castillo y en las rutas a Fier, Kuçovë y el cañón de Osumi.',
			'seo_title' => 'Asistencia en Carretera Berat 24/7 | Grúa Berat | Road Aid Europe',
			'meta'      => '¿Avería en Berat? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda, combustible y apertura de coches en Berat, el castillo y el cañón de Osumi.',
			'intro'     => array(
				'Berat, la «ciudad de las mil ventanas» declarada Patrimonio de la Humanidad por la UNESCO, es una de las ciudades más visitadas de Albania. Sus barrios antiguos de Mangalem y Gorica se asientan en laderas empinadas, y la carretera empedrada que sube al castillo es una auténtica prueba para embragues y frenos. Muchos visitantes continúan hacia el cañón de Osumi o el monte Tomorr por carreteras más estrechas.',
				'Road Aid Europe envía asistencia en carretera a Berat las 24 horas del día. Llámanos con tu ubicación, ya estés bajo el castillo, en el aparcamiento de un hotel o de camino a Çorovodë, y te enviamos el técnico o la grúa colaboradora más cercana.',
			),
			'local_title' => 'Dónde ayudamos en Berat y alrededores',
			'local'     => array(
				'El centro de Berat, Mangalem, Gorica y el bulevar junto al río',
				'La empinada carretera empedrada que sube al castillo de Berat',
				'La carretera a Ura Vajgurore, Kuçovë y Lushnjë',
				'La SH72 hacia Fier y la costa',
				'La carretera hacia el sureste, a Çorovodë y el cañón de Osumi',
			),
			'scenarios_title' => 'Averías habituales en Berat',
			'scenarios' => array(
				'Problemas de embrague y frenos en la empinada carretera del castillo',
				'Coches que se sobrecalientan con el tráfico y el calor del verano',
				'Pinchazos en las carreteras irregulares hacia el cañón de Osumi y el monte Tomorr',
				'Pequeños golpes y llaves dentro del coche en calles estrechas y aparcamientos ajustados',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Berat?',
					'a' => 'Sí. Road Aid Europe atiende llamadas 24/7 y envía ayuda a Berat y sus alrededores a cualquier hora.',
				),
				array(
					'q' => '¿Podéis ayudarme en la carretera que sube al castillo de Berat?',
					'a' => 'Sí. Dinos en qué punto de la carretera del castillo te encuentras. Si el coche no se puede conducir con seguridad, organizamos un rescate adecuado para bajarlo.',
				),
				array(
					'q' => '¿Cubrís la zona del cañón de Osumi?',
					'a' => 'Sí. Enviamos ayuda en la carretera a Çorovodë y al cañón. La llegada tarda más que en la ciudad por la distancia.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Berat a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller local en Berat u organizar el transporte a Tirana, Fier u otra ciudad.',
				),
			),
			'nearby_text' => array( 'Kuçovë', 'Ura Vajgurore', 'Çorovodë', 'Lushnjë' ),
		),

		'asistencia-carretera-fier' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-fier',
			'short'     => 'Fier',
			'region'    => 'Condado de Fier, suroeste de Albania',
			'h1'        => 'Asistencia en carretera en Fier',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Fier y en las principales carreteras hacia Vlora, Tirana, Berat y el sur.',
			'seo_title' => 'Asistencia en Carretera Fier 24/7 | Grúa Fier | Road Aid Europe',
			'meta'      => '¿Necesitas una grúa en Fier? Road Aid Europe ofrece 24/7 grúa, arranque de batería, cambio de rueda, combustible y llaves en Fier, Lushnjë, Patos y la vía a Vlora.',
			'intro'     => array(
				'Fier es el principal nudo de carreteras del suroeste de Albania. Aquí el tráfico procedente de Tirana y Durrës se divide hacia Vlora y la Riviera, hacia Berat y hacia el sur por Tepelenë y Gjirokastër. También está cerca de la antigua ciudad de Apolonia y de las playas de Seman y Divjakë.',
				'Road Aid Europe envía asistencia en carretera a Fier las 24 horas del día. Si te averías en la ciudad, en la circunvalación o en una de las principales carreteras que salen de Fier, llámanos con tu ubicación y tu sentido de circulación y te enviamos la grúa o el técnico colaborador más cercano.',
			),
			'local_title' => 'Dónde ayudamos en Fier y alrededores',
			'local'     => array(
				'El centro de Fier y la circunvalación',
				'La carretera hacia el norte, a Lushnjë, Rrogozhinë, Durrës y Tirana',
				'La carretera Fier–Vlora',
				'Las carreteras a Patos, Roskovec, Ballsh y Berat',
				'Apolonia, la playa de Seman y la zona de Divjakë–Karavasta',
			),
			'scenarios_title' => 'Averías habituales en Fier y alrededores',
			'scenarios' => array(
				'Averías y colisiones en cruces y rotondas con mucho tráfico',
				'Sobrecalentamiento en el tráfico de verano de camino a la costa',
				'Pinchazos en carreteras rurales y accesos a las playas',
				'Viajes de larga distancia en los que el coche tiene que ser remolcado a un taller',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Fier?',
					'a' => 'Sí. Atendemos llamadas las 24 horas del día y enviamos ayuda a Fier y a las carreteras de los alrededores a cualquier hora.',
				),
				array(
					'q' => '¿Cubrís la carretera entre Fier y Vlora?',
					'a' => 'Sí. La carretera Fier–Vlora forma parte de nuestra cobertura habitual, en ambos sentidos.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Fier a Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller local en Fier u organizar el transporte a Tirana, Durrës u otra ciudad.',
				),
				array(
					'q' => '¿Ayudáis a conductores extranjeros en Fier?',
					'a' => 'Sí. Nuestro equipo habla inglés y ayuda con frecuencia a turistas y clientes de coches de alquiler que pasan por Fier.',
				),
			),
			'nearby_text' => array( 'Lushnjë', 'Patos', 'Ballsh', 'Divjakë' ),
		),

		'asistencia-carretera-gjirokaster' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-gjirokaster',
			'short'     => 'Gjirokastër',
			'region'    => 'Condado de Gjirokastër, sur de Albania',
			'h1'        => 'Asistencia en carretera en Gjirokastër',
			'lead'      => 'Grúa y ayuda en caso de avería 24/7 en Gjirokastër, en el valle del Drino y en la carretera hacia la frontera de Kakavijë con Grecia.',
			'seo_title' => 'Asistencia en Carretera Gjirokastër 24/7 | Grúa | Road Aid Europe',
			'meta'      => '¿Avería en Gjirokastër? Road Aid Europe envía 24/7 grúa, arranque de batería, cambio de rueda, combustible y llaves en Gjirokastër, Kakavijë y el valle del Drino.',
			'intro'     => array(
				'Gjirokastër es una ciudad de piedra declarada Patrimonio de la Humanidad por la UNESCO, situada en las laderas sobre el valle del Drino. Sus callejuelas empinadas y empedradas suben hasta el castillo y el antiguo bazar, y la carretera principal, más abajo, es la ruta hacia el paso de Kakavijë, la frontera con más tráfico entre Albania y Grecia. Muchos conductores también pasan por aquí de camino a Saranda y el Ojo Azul.',
				'Road Aid Europe envía asistencia en carretera a Gjirokastër las 24 horas del día. Llámanos con tu ubicación, ya estés en el casco antiguo, en la SH4 o en la cola de la frontera, y te enviamos la grúa o el técnico colaborador más cercano.',
			),
			'local_title' => 'Dónde ayudamos en Gjirokastër y alrededores',
			'local'     => array(
				'El casco antiguo, el bazar y la carretera que sube al castillo de Gjirokastër',
				'La ciudad nueva y la SH4 por el valle del Drino',
				'El paso fronterizo de Kakavijë con Grecia',
				'La carretera hacia el norte, a Tepelenë y el valle del Vjosa',
				'La carretera del paso de Muzinë hacia el Ojo Azul y Saranda, y la carretera a Libohovë',
			),
			'scenarios_title' => 'Averías habituales en Gjirokastër',
			'scenarios' => array(
				'Problemas de embrague y frenos en calles empinadas y empedradas',
				'Coches que patinan sobre la piedra mojada o tienen dificultades en las curvas cerradas del casco antiguo',
				'Coches que se sobrecalientan o no vuelven a arrancar en las colas de la frontera de Kakavijë',
				'Pinchazos y averías en la larga carretera que recorre el valle',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera 24/7 en Gjirokastër?',
					'a' => 'Sí. Road Aid Europe atiende llamadas 24/7 y envía ayuda a Gjirokastër y al valle del Drino a cualquier hora.',
				),
				array(
					'q' => '¿Podéis ayudarme cerca de la frontera de Kakavijë?',
					'a' => 'Sí. Cubrimos el lado albanés de la carretera a Kakavijë. Dinos en qué lado del control fronterizo estás para que podamos enviar ayuda al lugar correcto.',
				),
				array(
					'q' => '¿Podéis ayudarme en las calles estrechas del casco antiguo?',
					'a' => 'Sí. Indícanos la calle exacta o el punto de referencia más cercano. Si una grúa grande no puede llegar hasta ti, enviamos un vehículo más pequeño o trasladamos el coche a un lugar desde donde se pueda rescatar.',
				),
				array(
					'q' => '¿Podéis remolcar mi coche de Gjirokastër a Saranda o Tirana?',
					'a' => 'Sí. Podemos llevarlo a un taller local u organizar el transporte a Saranda, Tirana u otra ciudad.',
				),
			),
			'nearby_text' => array( 'Tepelenë', 'Kakavijë', 'Libohovë', 'Delvinë' ),
		),

		'asistencia-carretera-permet' => array(
			'lang'      => 'es',
			'source'    => 'roadside-assistance-permet',
			'short'     => 'Përmet',
			'region'    => 'Valle del Vjosa, condado de Gjirokastër',
			'h1'        => 'Asistencia en carretera en Përmet',
			'lead'      => 'Grúa y ayuda en caso de avería en Përmet, en el valle del Vjosa y en la carretera de montaña entre Tepelenë, Leskovik y Korçë.',
			'seo_title' => 'Asistencia en Carretera Përmet 24/7 | Grúa Vjosa | Road Aid Europe',
			'meta'      => '¿Avería en Përmet o en el valle del Vjosa? Road Aid Europe te ayuda 24/7 con grúa, pinchazos, baterías descargadas y combustible camino de Bënjë, Leskovik y Korçë.',
			'intro'     => array(
				'Përmet es una pequeña ciudad a orillas del río Vjosa, conocida por sus baños termales de Bënjë, el rafting y los paisajes de montaña de la sierra de Nemërçka. La carretera sigue el río por el desfiladero de Këlcyrë y continúa como una sinuosa carretera de montaña hacia Leskovik, Ersekë y Korçë, con largos tramos entre una población y otra.',
				'Road Aid Europe envía asistencia en carretera a Përmet y al valle del Vjosa. Por las distancias, la llegada tarda más que en una ciudad, así que llámanos pronto y comparte tu ubicación. Si el coche no se puede reparar en el lugar, organizamos el remolque a un taller en una ciudad más grande.',
			),
			'local_title' => 'Dónde ayudamos en Përmet y alrededores',
			'local'     => array(
				'El centro de Përmet y la ribera del río',
				'La carretera desde Tepelenë por el desfiladero de Këlcyrë',
				'La carretera a los baños termales de Bënjë y el cañón de Lengarica',
				'La carretera de montaña hacia el sureste, a Leskovik y la frontera de Çarshovë con Grecia',
				'La SH75 hasta Ersekë y Korçë',
			),
			'scenarios_title' => 'Problemas habituales en Përmet y alrededores',
			'scenarios' => array(
				'Pinchazos en los caminos de grava hacia Bënjë y los accesos al río',
				'Sobrecalentamiento y desgaste de frenos en la carretera de montaña hacia Leskovik',
				'Averías lejos del taller más cercano que requieren grúa',
				'Quedarse con poco combustible en largos tramos sin gasolineras',
			),
			'faq'       => array(
				array(
					'q' => '¿Ofrecéis asistencia en carretera en Përmet?',
					'a' => 'Sí. Atendemos llamadas 24/7 y enviamos ayuda a Përmet y al valle del Vjosa. La llegada tarda más que en una ciudad, y te damos una estimación cuando llamas.',
				),
				array(
					'q' => '¿Podéis ayudarme en la carretera a los baños termales de Bënjë?',
					'a' => 'Sí. Comparte tu ubicación exacta, porque el último tramo de la carretera es estrecho y en parte sin asfaltar.',
				),
				array(
					'q' => '¿Cubrís la carretera de montaña entre Përmet y Korçë?',
					'a' => 'Sí. Cubrimos la SH75 por Leskovik y Ersekë hasta Korçë.',
				),
				array(
					'q' => '¿Dónde repararán mi coche si se avería cerca de Përmet?',
					'a' => 'Las reparaciones pequeñas se pueden hacer en la zona. Para reparaciones mayores, remolcamos el coche a un taller en Gjirokastër, Korçë u otra ciudad que elijas.',
				),
			),
			'nearby_text' => array( 'Këlcyrë', 'Bënjë', 'Leskovik', 'Tepelenë' ),
		),
	);
}
