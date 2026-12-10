<?php
/**
 * Translated city landing pages (sq, it, de) for the most visited tourist areas.
 *
 * Each translation is its own WordPress page with its own slug. Geo, services and nearby
 * links come from the English source page; text fields are overridden here.
 *
 * @package RoadAidEurope
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Interface strings for the city template and schema, per language.
 *
 * @param string $lang Language code.
 * @return array<string, string>
 */
function road_aid_city_ui( $lang = 'en' ) {
	$ui = array(
		'en' => array(
			'call_aria'         => 'Call for roadside help',
			'cta_note'          => '24/7 roadside help %s',
			'call_now'          => 'Call Now',
			'whatsapp'          => 'WhatsApp us your location',
			'intro_title'       => '24/7 breakdown help %s',
			'services_title'    => 'Roadside services %s',
			'services_sub'      => 'Every call is handled by our 24/7 dispatch team, who send the nearest available partner to you.',
			'replacement_title' => 'Need a car while yours is repaired?',
			'replacement_text'  => 'If your car has to stay in a workshop %s or nearby, we can arrange a replacement car so your trip or working day can continue. Availability depends on the season and the type of vehicle you need.',
			'replacement_link'  => 'Learn about our replacement car service',
			'faq_title'         => 'Roadside assistance %s: FAQ',
			'nearby_title'      => 'Nearby areas and more help',
			'nearby_text'       => 'We also dispatch help to %s and the roads in between.',
			'city_link'         => 'Roadside Assistance in %s',
			'all_areas'         => 'All service areas',
			'get_assistance'    => 'Get Assistance',
			'all_services'      => 'All Services',
			'coverage'          => 'Coverage across Albania',
			'final_title'       => 'Broken down %s? Call us now.',
			'call_label'        => 'Call %s',
			'languages_label'   => 'This page in:',
			'service_name'      => '24/7 Roadside Assistance %s',
			'service_in'        => '%1$s %2$s',
			'offer_catalog'     => 'Roadside assistance services %s',
			'service_type'      => 'Roadside assistance and towing',
		),
		'sq' => array(
			'call_aria'         => 'Telefononi për asistencë rrugore',
			'cta_note'          => 'Asistencë rrugore 24/7 %s',
			'call_now'          => 'Telefononi tani',
			'whatsapp'          => 'Na dërgoni vendndodhjen në WhatsApp',
			'intro_title'       => 'Ndihmë për defekte 24/7 %s',
			'services_title'    => 'Shërbimet rrugore %s',
			'services_sub'      => 'Çdo telefonatë trajtohet nga ekipi ynë i dispeçerisë 24/7, i cili ju dërgon partnerin më të afërt të disponueshëm.',
			'replacement_title' => 'Ju duhet një makinë ndërkohë që riparohet e juaja?',
			'replacement_text'  => 'Nëse makina juaj duhet të qëndrojë në servis %s ose afër, mund t\'ju sigurojmë një makinë zëvendësuese që udhëtimi ose dita juaj e punës të vazhdojë. Disponueshmëria varet nga sezoni dhe lloji i automjetit.',
			'replacement_link'  => 'Mësoni më shumë për makinën zëvendësuese',
			'faq_title'         => 'Asistencë rrugore %s: pyetje të shpeshta',
			'nearby_title'      => 'Zonat përreth dhe më shumë ndihmë',
			'nearby_text'       => 'Dërgojmë ndihmë edhe në %s dhe në rrugët mes tyre.',
			'city_link'         => 'Asistencë rrugore në %s',
			'all_areas'         => 'Të gjitha zonat e shërbimit',
			'get_assistance'    => 'Kërkoni asistencë',
			'all_services'      => 'Të gjitha shërbimet',
			'coverage'          => 'Mbulimi në Shqipëri',
			'final_title'       => 'Ju u prish makina %s? Na telefononi tani.',
			'call_label'        => 'Telefononi %s',
			'languages_label'   => 'Kjo faqe në:',
			'service_name'      => 'Asistencë rrugore 24/7 %s',
			'service_in'        => '%1$s %2$s',
			'offer_catalog'     => 'Shërbimet e asistencës rrugore %s',
			'service_type'      => 'Asistencë rrugore dhe karrotrec',
		),
		'it' => array(
			'call_aria'         => 'Chiama per soccorso stradale',
			'cta_note'          => 'Soccorso stradale 24/7 %s',
			'call_now'          => 'Chiama ora',
			'whatsapp'          => 'Inviaci la posizione su WhatsApp',
			'intro_title'       => 'Assistenza guasti 24/7 %s',
			'services_title'    => 'Servizi di soccorso stradale %s',
			'services_sub'      => 'Ogni chiamata è gestita dalla nostra centrale operativa 24/7, che invia il partner disponibile più vicino.',
			'replacement_title' => 'Ti serve un\'auto mentre la tua è in riparazione?',
			'replacement_text'  => 'Se la tua auto deve restare in officina %s o nei dintorni, possiamo organizzare un\'auto sostitutiva per continuare il viaggio. La disponibilità dipende dalla stagione e dal tipo di veicolo.',
			'replacement_link'  => 'Scopri il servizio auto sostitutiva',
			'faq_title'         => 'Soccorso stradale %s: domande frequenti',
			'nearby_title'      => 'Zone vicine e altri aiuti',
			'nearby_text'       => 'Interveniamo anche a %s e sulle strade tra queste località.',
			'city_link'         => 'Soccorso stradale a %s',
			'all_areas'         => 'Tutte le zone servite',
			'get_assistance'    => 'Richiedi assistenza',
			'all_services'      => 'Tutti i servizi',
			'coverage'          => 'Copertura in Albania',
			'final_title'       => 'In panne %s? Chiamaci ora.',
			'call_label'        => 'Chiama %s',
			'languages_label'   => 'Questa pagina in:',
			'service_name'      => 'Soccorso stradale 24/7 %s',
			'service_in'        => '%1$s %2$s',
			'offer_catalog'     => 'Servizi di soccorso stradale %s',
			'service_type'      => 'Soccorso stradale e carro attrezzi',
		),
		'de' => array(
			'call_aria'         => 'Pannenhilfe anrufen',
			'cta_note'          => 'Pannenhilfe rund um die Uhr %s',
			'call_now'          => 'Jetzt anrufen',
			'whatsapp'          => 'Standort per WhatsApp senden',
			'intro_title'       => 'Pannenhilfe rund um die Uhr %s',
			'services_title'    => 'Pannendienste %s',
			'services_sub'      => 'Jeder Anruf wird von unserer 24/7-Einsatzzentrale bearbeitet, die den nächsten verfügbaren Partner zu Ihnen schickt.',
			'replacement_title' => 'Brauchen Sie ein Auto, während Ihres repariert wird?',
			'replacement_text'  => 'Wenn Ihr Auto in einer Werkstatt %s oder in der Nähe bleiben muss, organisieren wir einen Ersatzwagen, damit Ihre Reise weitergehen kann. Die Verfügbarkeit hängt von Saison und Fahrzeugtyp ab.',
			'replacement_link'  => 'Mehr zum Ersatzwagen-Service',
			'faq_title'         => 'Pannenhilfe %s: häufige Fragen',
			'nearby_title'      => 'Umgebung und weitere Hilfe',
			'nearby_text'       => 'Wir helfen auch in %s und auf den Straßen dazwischen.',
			'city_link'         => 'Pannenhilfe in %s',
			'all_areas'         => 'Alle Einsatzgebiete',
			'get_assistance'    => 'Hilfe anfordern',
			'all_services'      => 'Alle Leistungen',
			'coverage'          => 'Abdeckung in Albanien',
			'final_title'       => 'Panne %s? Rufen Sie uns jetzt an.',
			'call_label'        => '%s anrufen',
			'languages_label'   => 'Diese Seite auf:',
			'service_name'      => 'Pannenhilfe rund um die Uhr %s',
			'service_in'        => '%1$s %2$s',
			'offer_catalog'     => 'Pannendienste %s',
			'service_type'      => 'Pannenhilfe und Abschleppdienst',
		),
		'es' => array(
			'call_aria'         => 'Llamar para asistencia en carretera',
			'cta_note'          => 'Asistencia en carretera 24/7 %s',
			'call_now'          => 'Llamar ahora',
			'whatsapp'          => 'Envíanos tu ubicación por WhatsApp',
			'intro_title'       => 'Ayuda en averías 24/7 %s',
			'services_title'    => 'Servicios de asistencia en carretera %s',
			'services_sub'      => 'Cada llamada la gestiona nuestra central 24/7, que envía al colaborador disponible más cercano.',
			'replacement_title' => '¿Necesitas un coche mientras reparan el tuyo?',
			'replacement_text'  => 'Si tu coche tiene que quedarse en un taller %s o cerca, podemos organizar un coche de sustitución para que tu viaje continúe. La disponibilidad depende de la temporada y del tipo de vehículo.',
			'replacement_link'  => 'Más sobre el coche de sustitución',
			'faq_title'         => 'Asistencia en carretera %s: preguntas frecuentes',
			'nearby_title'      => 'Zonas cercanas y más ayuda',
			'nearby_text'       => 'También enviamos ayuda a %s y a las carreteras entre ellas.',
			'city_link'         => 'Asistencia en carretera en %s',
			'all_areas'         => 'Todas las zonas de servicio',
			'get_assistance'    => 'Solicitar asistencia',
			'all_services'      => 'Todos los servicios',
			'coverage'          => 'Cobertura en Albania',
			'final_title'       => '¿Averiado %s? Llámanos ahora.',
			'call_label'        => 'Llamar al %s',
			'languages_label'   => 'Esta página en:',
			'service_name'      => 'Asistencia en carretera 24/7 %s',
			'service_in'        => '%1$s %2$s',
			'offer_catalog'     => 'Servicios de asistencia en carretera %s',
			'service_type'      => 'Asistencia en carretera y grúa',
		),
	);
	return isset( $ui[ $lang ] ) ? $ui[ $lang ] : $ui['en'];
}

/**
 * Place with its preposition ("in Saranda", "at Tirana Airport") for sentence templates.
 *
 * @param array<string, mixed> $city City data with `lang`, `source` and `short`.
 * @return string
 */
function road_aid_city_in( $city ) {
	$airport = array(
		'en' => 'at Tirana Airport',
		'sq' => 'në Aeroportin e Rinasit',
		'it' => 'all\'aeroporto di Tirana',
		'de' => 'am Flughafen Tirana',
		'es' => 'en el aeropuerto de Tirana',
	);
	if ( 'roadside-assistance-tirana-airport' === $city['source'] && isset( $airport[ $city['lang'] ] ) ) {
		return $airport[ $city['lang'] ];
	}
	$prepositions = array(
		'en' => 'in',
		'sq' => 'në',
		'it' => 'a',
		'de' => 'in',
		'es' => 'en',
	);
	$prep = isset( $prepositions[ $city['lang'] ] ) ? $prepositions[ $city['lang'] ] : 'in';
	return $prep . ' ' . $city['short'];
}

/**
 * Translated service names and descriptions, keyed like road_aid_city_service_catalog().
 *
 * @param string $lang Language code.
 * @return array<string, array{name:string, desc:string}>
 */
function road_aid_city_service_catalog_i18n( $lang ) {
	$catalogs = array(
		'sq' => array(
			'towing'      => array( 'name' => 'Karrotrec dhe tërheqje', 'desc' => 'Transport me karrotrec drejt servisit, hotelit ose një vendi të sigurt.' ),
			'jumpstart'   => array( 'name' => 'Ndezje baterie', 'desc' => 'Ndihmë në vend për bateri të shkarkuar, me zëvendësim nëse nevojitet.' ),
			'tire'        => array( 'name' => 'Ndërrim gome', 'desc' => 'Vendosje e gomës rezervë dhe ndihmë për gomë të shpuar.' ),
			'fuel'        => array( 'name' => 'Sjellje karburanti', 'desc' => 'Ju sjellim karburant nëse ju mbaroi mes dy pikave.' ),
			'lockout'     => array( 'name' => 'Çelësat brenda makinës', 'desc' => 'Çelësa të mbyllur brenda ose të humbur — ju ndihmojmë pa dëmtuar makinën.' ),
			'accident'    => array( 'name' => 'Tërheqje pas aksidenti', 'desc' => 'Tërheqje pas përplasjeje ose daljeje nga rruga, dhe ndihmë për hapat e mëtejshëm.' ),
			'repair'      => array( 'name' => 'Organizim riparimi', 'desc' => 'Gjejmë një servis të besuar lokal dhe ju mbajmë të informuar.' ),
			'replacement' => array( 'name' => 'Makinë zëvendësuese', 'desc' => 'Makinë zëvendësuese ndërkohë që riparohet e juaja, sipas disponueshmërisë.' ),
			'english'     => array( 'name' => 'Ekip në shqip dhe anglisht', 'desc' => 'Ekipi ynë 24/7 flet shqip dhe anglisht, për vendasit, diasporën dhe turistët.' ),
		),
		'it' => array(
			'towing'      => array( 'name' => 'Carro attrezzi e recupero', 'desc' => 'Trasporto con carro attrezzi verso un\'officina, il tuo hotel o un luogo sicuro.' ),
			'jumpstart'   => array( 'name' => 'Avviamento batteria', 'desc' => 'Batteria scarica? Interveniamo sul posto e organizziamo la sostituzione se serve.' ),
			'tire'        => array( 'name' => 'Cambio gomma', 'desc' => 'Montaggio del ruotino e aiuto in caso di foratura.' ),
			'fuel'        => array( 'name' => 'Consegna carburante', 'desc' => 'Ti portiamo carburante se resti a secco tra un distributore e l\'altro.' ),
			'lockout'     => array( 'name' => 'Chiavi chiuse in auto', 'desc' => 'Chiavi chiuse dentro o perse: ti aiutiamo a rientrare senza danni.' ),
			'accident'    => array( 'name' => 'Recupero dopo incidente', 'desc' => 'Recupero dopo una collisione o un\'uscita di strada, e aiuto con i passi successivi.' ),
			'repair'      => array( 'name' => 'Organizzazione riparazione', 'desc' => 'Troviamo un\'officina locale affidabile e ti teniamo aggiornato.' ),
			'replacement' => array( 'name' => 'Auto sostitutiva', 'desc' => 'Un\'auto sostitutiva mentre la tua è in riparazione, secondo disponibilità.' ),
			'english'     => array( 'name' => 'Assistenza in inglese', 'desc' => 'Il nostro team 24/7 parla inglese e albanese ed è abituato ad aiutare i turisti.' ),
		),
		'de' => array(
			'towing'      => array( 'name' => 'Abschleppdienst und Bergung', 'desc' => 'Transport mit Abschleppwagen zur Werkstatt, zum Hotel oder an einen sicheren Ort.' ),
			'jumpstart'   => array( 'name' => 'Starthilfe', 'desc' => 'Hilfe bei leerer Batterie vor Ort, bei Bedarf mit Batteriewechsel.' ),
			'tire'        => array( 'name' => 'Reifenwechsel', 'desc' => 'Montage des Ersatzrads und Hilfe bei Reifenpannen.' ),
			'fuel'        => array( 'name' => 'Kraftstofflieferung', 'desc' => 'Wir bringen Ihnen Kraftstoff, wenn der Tank zwischen zwei Tankstellen leer ist.' ),
			'lockout'     => array( 'name' => 'Ausgesperrt', 'desc' => 'Schlüssel im Auto eingeschlossen oder verloren — wir helfen ohne Schäden.' ),
			'accident'    => array( 'name' => 'Bergung nach Unfall', 'desc' => 'Bergung nach einem Zusammenstoß oder wenn das Auto von der Straße abkommt.' ),
			'repair'      => array( 'name' => 'Reparatur-Organisation', 'desc' => 'Wir vermitteln eine vertrauenswürdige Werkstatt und halten Sie auf dem Laufenden.' ),
			'replacement' => array( 'name' => 'Ersatzwagen', 'desc' => 'Ein Ersatzwagen während der Reparatur, je nach Verfügbarkeit.' ),
			'english'     => array( 'name' => 'Englischsprachiges Team', 'desc' => 'Unser 24/7-Team spricht Englisch und Albanisch und hilft täglich Touristen.' ),
		),
		'es' => array(
			'towing'      => array( 'name' => 'Grúa y rescate de vehículos', 'desc' => 'Traslado en grúa a un taller, a tu hotel o a un lugar seguro.' ),
			'jumpstart'   => array( 'name' => 'Arranque de batería', 'desc' => 'Ayuda en el sitio con la batería descargada y sustitución si hace falta.' ),
			'tire'        => array( 'name' => 'Cambio de rueda', 'desc' => 'Montaje de la rueda de repuesto y ayuda con pinchazos.' ),
			'fuel'        => array( 'name' => 'Entrega de combustible', 'desc' => 'Te llevamos combustible si te quedas sin él entre gasolineras.' ),
			'lockout'     => array( 'name' => 'Llaves dentro del coche', 'desc' => 'Llaves encerradas o perdidas: te ayudamos a entrar sin daños.' ),
			'accident'    => array( 'name' => 'Rescate tras accidente', 'desc' => 'Rescate tras una colisión o una salida de la carretera, y ayuda con los siguientes pasos.' ),
			'repair'      => array( 'name' => 'Gestión de la reparación', 'desc' => 'Buscamos un taller local de confianza y te mantenemos informado.' ),
			'replacement' => array( 'name' => 'Coche de sustitución', 'desc' => 'Un coche de sustitución mientras reparan el tuyo, según disponibilidad.' ),
			'english'     => array( 'name' => 'Atención en inglés', 'desc' => 'Nuestro equipo 24/7 habla inglés y albanés y está acostumbrado a ayudar a turistas.' ),
		),
	);
	return isset( $catalogs[ $lang ] ) ? $catalogs[ $lang ] : array();
}

/**
 * Translated city pages keyed by slug. `source` is the English landing slug.
 *
 * @return array<string, array<string, mixed>>
 */
function road_aid_city_landing_translations_base() {
	return array(
		/* ───────────── Albanian ───────────── */
		'asistence-rrugore-sarande' => array(
			'lang'      => 'sq',
			'source'    => 'roadside-assistance-saranda',
			'short'     => 'Sarandë',
			'region'    => 'Qarku i Vlorës, Riviera Shqiptare',
			'h1'        => 'Asistencë rrugore në Sarandë',
			'lead'      => 'Karrotrec, ndihmë për defekte dhe asistencë 24/7 në Sarandë dhe në gjithë Rivierën e jugut.',
			'seo_title' => 'Asistencë Rrugore Sarandë 24/7 | Karrotrec Sarandë | Road Aid Europe',
			'meta'      => 'Ju u prish makina në Sarandë? Road Aid Europe dërgon 24/7 karrotrec, ndezje baterie, ndërrim gome, karburant dhe ndihmë për çelësat në Sarandë dhe Ksamil.',
			'intro'     => array(
				'Saranda është porta e Rivierës së jugut. Në verë rrugët e saj mbushen me udhëtarë që vijnë me traget nga Korfuzi, makina me qira nga e gjithë Europa dhe mijëra pushues që shkojnë drejt plazheve. Kur makina prishet këtu, zakonisht ndodh në momentin më të keq: në trafikun e shëtitores, në një rrugë të pjerrët mbi gji ose në dalje të qytetit drejt Ksamilit apo Syrit të Kaltër.',
				'Road Aid Europe dërgon asistencë rrugore në Sarandë 24 orë në ditë. Na telefononi, na dërgoni vendndodhjen dhe ne nisim karrotrecin ose teknikun partner më të afërt. Ekipi ynë flet shqip dhe anglisht, ndaj ndihmojmë njësoj vendasit, diasporën dhe turistët me makina me qira.',
			),
			'local_title' => 'Ku ndihmojmë në Sarandë dhe përreth',
			'local'     => array(
				'Qendra e Sarandës, shëtitorja buzë detit dhe zona e portit',
				'Rruga Sarandë–Ksamil–Butrint (SH81) përgjatë bregdetit',
				'Qafa e Muzinës drejt Syrit të Kaltër, Delvinës dhe Gjirokastrës',
				'Rruga bregdetare në veri drejt Lukovës, Borshit dhe Himarës',
				'Rruga e Kalasë së Lëkurësit dhe lagjet në kodër mbi gji',
				'Udhëtarët që mbërrijnë me traget nga Korfuzi',
			),
			'scenarios_title' => 'Defektet më të shpeshta në Sarandë',
			'scenarios' => array(
				'Mbinxehje ose probleme me friksionin në rrugë të pjerrëta dhe trafik veror',
				'Bateri të shkarkuara pasi makina ka qëndruar në diell me kondicioner',
				'Goma të shpuara në rrugë fshati dhe rrugica drejt plazheve',
				'Makina me qira që nuk ndizen pas tragetit ose pas rrugës së gjatë nga Tirana',
			),
			'faq'       => array(
				array(
					'q' => 'A ofroni asistencë rrugore 24/7 në Sarandë?',
					'a' => 'Po. Road Aid Europe pranon telefonata 24 orë në ditë, 7 ditë në javë, dhe dërgon karrotrec e ndihmë rrugore në Sarandë dhe në Rivierë në çdo orë, edhe natën dhe në fundjavë.',
				),
				array(
					'q' => 'Sa shpejt mund të vijë ndihma në Sarandë?',
					'a' => 'Koha varet nga vendndodhja, ora dhe trafiku veror. Kur telefononi, gjejmë partnerin më të afërt dhe ju japim një kohë të përafërt mbërritjeje para se të niset karrotreci.',
				),
				array(
					'q' => 'A mund ta tërhiqni makinën nga Saranda në një qytet tjetër?',
					'a' => 'Po. Mund ta çojmë në një servis lokal në Sarandë ose të organizojmë transport më të gjatë, p.sh. drejt Gjirokastrës, Vlorës ose Tiranës.',
				),
				array(
					'q' => 'Kam makinë me qira. A mund të më ndihmoni?',
					'a' => 'Po. Ndihmojmë në vend dhe mund të koordinohemi me kompaninë e qirasë. Mbani pranë kontratën e qirasë dhe targën kur na telefononi.',
				),
				array(
					'q' => 'A mund të marr makinë zëvendësuese në Sarandë?',
					'a' => 'Në shumë raste, po. Pyesni ekipin tonë kur telefononi; disponueshmëria varet nga sezoni dhe lloji i makinës që ju duhet.',
				),
			),
			'nearby_text' => array( 'Delvinë', 'Konispol', 'Lukovë' ),
		),

		'asistence-rrugore-ksamil' => array(
			'lang'      => 'sq',
			'source'    => 'roadside-assistance-ksamil',
			'short'     => 'Ksamil',
			'region'    => 'Pranë Sarandës dhe Parkut Kombëtar të Butrintit',
			'h1'        => 'Asistencë rrugore në Ksamil',
			'lead'      => 'Ndihmë 24/7 për defekte, karrotrec dhe çelësa të mbyllur në Ksamil, në rrugët e plazheve dhe drejt Butrintit.',
			'seo_title' => 'Asistencë Rrugore Ksamil 24/7 | Karrotrec Ksamil | Road Aid Europe',
			'meta'      => 'Defekt në Ksamil? Road Aid Europe ndihmon 24/7 me karrotrec, bateri të shkarkuara, goma të shpuara, karburant dhe çelësa të mbyllur pranë plazheve dhe Butrintit.',
			'intro'     => array(
				'Ksamili është një nga vendet më të frekuentuara të verës në Shqipëri. Plazhet, ishujt dhe restorantet ndodhen përgjatë rrugëve të ngushta që mbushen shpejt me makina me qira, motorë dhe makina të parkuara. Një bateri e shkarkuar në parkimin e plazhit ose një gomë e shpuar në rrugë me zhavorr mund ta prishë shpejt ditën e pushimit.',
				'Road Aid Europe dërgon asistencë rrugore në Ksamil në çdo orë. Na tregoni ku ndodheni — në plazh, në apartament apo në rrugën për në Butrint — dhe ne nisim teknikun ose karrotrecin më të afërt. Nëse makina nuk rregullohet në vend, e tërheqim në një servis të besuar, zakonisht në Sarandë.',
			),
			'local_title' => 'Ku ndihmojmë në Ksamil dhe përreth',
			'local'     => array(
				'Fshati Ksamil, vija e plazheve dhe rrugët drejt pikave të shikimit të ishujve',
				'Parkimet e plazheve dhe rrugicat mes apartamenteve dhe restoranteve',
				'Rruga SH81 mes Ksamilit dhe Sarandës',
				'Rruga drejt Parkut Kombëtar të Butrintit dhe Kanalit të Vivarit',
				'Rrugët drejt Konispolit dhe pikës kufitare Qafë Botë me Greqinë',
			),
			'scenarios_title' => 'Situatat tipike në Ksamil',
			'scenarios' => array(
				'Çelësat e mbyllur në makinë në plazh ose çelësa të humbur në rërë',
				'Bateri të shkarkuara pasi dritat ose kondicioneri kanë mbetur ndezur në vapë',
				'Goma të shpuara dhe rrota të bllokuara në rrugë me zhavorr e rërë',
				'Përplasje të vogla në parkim dhe makina që duhen nxjerrë nga vende të ngushta',
			),
			'faq'       => array(
				array(
					'q' => 'A ka asistencë rrugore 24 orë në Ksamil?',
					'a' => 'Po. Mund të telefononi Road Aid Europe në çdo orë. Dërgojmë ndihmë në Ksamil dhe në zonën e Butrintit ditë e natë, edhe në fundjavat e pikut të verës.',
				),
				array(
					'q' => 'I mbylla çelësat në makinë në plazh në Ksamil. Çfarë duhet të bëj?',
					'a' => 'Na telefononi dhe na dërgoni vendndodhjen. Dërgojmë një teknik që hap shumicën e makinave pa i dëmtuar. Nëse çelësat kanë humbur, ju ndihmojmë me çelës rezervë ose transport të makinës.',
				),
				array(
					'q' => 'Ku çohet makina nëse nuk rregullohet në Ksamil?',
					'a' => 'Ksamili ka pak servise, ndaj makinat zakonisht tërhiqen në një servis të besuar në Sarandë, pak minuta në veri. Ju tregojmë ku po shkon makina dhe ju mbajmë të informuar.',
				),
				array(
					'q' => 'A ndihmoni edhe turistët e huaj?',
					'a' => 'Po. Ekipi ynë flet shqip dhe anglisht dhe çdo verë ndihmon shoferë të huaj dhe klientë me makina me qira në Ksamil.',
				),
			),
			'nearby_text' => array( 'Butrint', 'Konispol' ),
		),

		'asistence-rrugore-himare' => array(
			'lang'      => 'sq',
			'source'    => 'roadside-assistance-himara',
			'short'     => 'Himarë',
			'region'    => 'Riviera Shqiptare, Qarku i Vlorës',
			'h1'        => 'Asistencë rrugore në Himarë',
			'lead'      => 'Karrotrec dhe ndihmë për defekte 24/7 në Himarë, Dhërmi, Jalë dhe përgjatë rrugës bregdetare mbi Qafën e Llogarasë.',
			'seo_title' => 'Asistencë Rrugore Himarë 24/7 | Karrotrec në Rivierë | Road Aid Europe',
			'meta'      => 'Ju u prish makina në Himarë apo Dhërmi? Road Aid Europe dërgon 24/7 karrotrec, ndezje baterie, ndërrim gome, karburant dhe ndihmë në Rivierë dhe Llogara.',
			'intro'     => array(
				'Himara është zemra e Rivierës Shqiptare. Rruga bregdetare nga Vlora ngjitet mbi Qafën e Llogarasë dhe zbret me kthesa drejt Dhërmiut, pastaj kalon nga Jala, Himara, Porto Palermo, Borshi dhe Qeparoi drejt Sarandës. Në verë është plot me makina me qira dhe kamperë, dhe shumë plazhe arrihen nga rrugë të pjerrëta e të ngushta.',
				'Road Aid Europe dërgon asistencë rrugore përgjatë Rivierës 24 orë në ditë. Na telefononi me vendndodhjen — në zbritjen e Llogarasë, në parkimin e plazhit apo në qytetin e Himarës — dhe ne nisim teknikun ose karrotrecin partner më të afërt.',
			),
			'local_title' => 'Ku ndihmojmë në Himarë dhe përreth',
			'local'     => array(
				'Qyteti i Himarës, plazhi i Spilesë, Livadhi dhe fshati i vjetër mbi gji',
				'Rruga SH8 mbi Qafën e Llogarasë dhe zbritja drejt Dhërmiut',
				'Dhërmiu, Drimadhesi, Jala dhe rrugët drejt plazheve, përfshirë Gjipenë',
				'Porto Palermo, Borshi, Qeparoi dhe Lukova në rrugën drejt jugut',
				'Rruga bregdetare deri në Sarandë',
			),
			'scenarios_title' => 'Defektet më të shpeshta në Rivierë',
			'scenarios' => array(
				'Frena të mbinxehura në zbritjen e Llogarasë dhe në rrugët e pjerrëta të plazheve',
				'Makina që mbinxehen në ngjitje në vapën e verës',
				'Goma të shpuara dhe makina të ngecura në rrugë me zhavorr drejt plazheve',
				'Bateri të shkarkuara dhe çelësa të mbyllur në parkimet e plazheve',
			),
			'faq'       => array(
				array(
					'q' => 'A ofroni asistencë rrugore 24/7 në Himarë?',
					'a' => 'Po. Road Aid Europe pranon telefonata 24/7 dhe dërgon ndihmë në Himarë dhe në gjithë Rivierën, edhe netëve të verës dhe në fundjavë.',
				),
				array(
					'q' => 'A ndihmoni në Qafën e Llogarasë?',
					'a' => 'Po. Mbulojmë rrugën SH8 mbi Llogara në të dy drejtimet. Nëse frenat ndihen të buta ose kanë erë djegieje, ndaloni në një vend të sigurt, lërini të ftohen dhe na telefononi.',
				),
				array(
					'q' => 'A mund të arrijë karrotreci te plazhet pranë Himarës?',
					'a' => 'Shumica e parkimeve të plazheve arrihen. Disa rrugë shumë të pjerrëta ose të ngushta nuk lejojnë karrotrec të madh, dhe në atë rast gjejmë mënyrën më të sigurt për ta lëvizur makinën.',
				),
				array(
					'q' => 'Ku riparohet makina nëse prishet pranë Himarës?',
					'a' => 'Problemet e vogla shpesh rregullohen në vend. Për riparime më të mëdha e tërheqim makinën në një servis të besuar në Vlorë ose Sarandë.',
				),
			),
			'nearby_text' => array( 'Dhërmi', 'Jalë', 'Borsh', 'Qeparo', 'Porto Palermo' ),
		),

		/* ───────────── Italian ───────────── */
		'soccorso-stradale-saranda' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-saranda',
			'short'     => 'Saranda',
			'region'    => 'Riviera albanese, contea di Valona',
			'h1'        => 'Soccorso stradale a Saranda',
			'lead'      => 'Carro attrezzi, assistenza guasti e soccorso stradale 24/7 a Saranda e in tutta la Riviera albanese del sud.',
			'seo_title' => 'Soccorso Stradale Saranda 24/7 | Carro Attrezzi Albania | Road Aid Europe',
			'meta'      => 'Auto in panne a Saranda? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e aiuto per chiavi chiuse a Saranda e Ksamil.',
			'intro'     => array(
				'Saranda è la porta della Riviera albanese del sud. In estate le sue strade sono piene di traghetti in arrivo da Corfù, auto a noleggio da tutta Europa e migliaia di persone dirette alle spiagge. Quando l\'auto si guasta qui, succede spesso nel momento peggiore: nel traffico del lungomare, su una strada ripida sopra la baia o all\'uscita della città verso Ksamil o l\'Occhio Azzurro.',
				'Road Aid Europe invia soccorso stradale a Saranda 24 ore su 24. Chiamaci, condividi la tua posizione e inviamo il carro attrezzi o il tecnico partner più vicino. Il nostro team parla inglese e albanese ed è abituato ad aiutare turisti italiani e clienti di auto a noleggio.',
			),
			'local_title' => 'Dove interveniamo a Saranda e dintorni',
			'local'     => array(
				'Centro di Saranda, lungomare e zona del porto',
				'La strada costiera Saranda–Ksamil–Butrinto (SH81)',
				'Il passo di Muzina verso l\'Occhio Azzurro (Syri i Kaltër), Delvina e Argirocastro',
				'La strada costiera verso nord: Lukovë, Borsh e Himara',
				'La strada del castello di Lëkurësi e i quartieri in collina',
				'Chi arriva in traghetto da Corfù e prosegue verso le spiagge o l\'interno',
			),
			'scenarios_title' => 'I guasti più comuni a Saranda',
			'scenarios' => array(
				'Surriscaldamento o problemi alla frizione su strade ripide e nel traffico estivo',
				'Batteria scarica dopo una sosta al sole con l\'aria condizionata accesa',
				'Forature su strade di campagna e accessi sterrati alle spiagge',
				'Auto a noleggio che non partono dopo il traghetto o un lungo viaggio da Tirana',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 a Saranda?',
					'a' => 'Sì. Road Aid Europe risponde 24 ore su 24, 7 giorni su 7, e invia carro attrezzi e assistenza a Saranda e lungo la Riviera a qualsiasi ora, anche di notte e nel fine settimana.',
				),
				array(
					'q' => 'Quanto tempo serve perché arrivi il soccorso a Saranda?',
					'a' => 'Dipende da dove ti trovi, dall\'orario e dal traffico estivo. Quando chiami, individuiamo il partner più vicino e ti comunichiamo un tempo di arrivo stimato prima della partenza.',
				),
				array(
					'q' => 'Potete trasportare l\'auto da Saranda in un\'altra città?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale a Saranda oppure organizzare un trasporto più lungo, per esempio verso Argirocastro, Valona o Tirana.',
				),
				array(
					'q' => 'Ho un\'auto a noleggio. Potete aiutarmi?',
					'a' => 'Sì. Molte chiamate da Saranda arrivano da turisti con auto a noleggio. Interveniamo sul posto e possiamo coordinarci con la società di noleggio. Tieni a portata di mano il contratto e la targa.',
				),
				array(
					'q' => 'Posso avere un\'auto sostitutiva a Saranda?',
					'a' => 'In molti casi sì. Chiedilo al nostro team quando chiami; la disponibilità dipende dalla stagione e dal tipo di veicolo.',
				),
			),
			'nearby_text' => array( 'Delvina', 'Konispol', 'Lukovë' ),
		),

		'soccorso-stradale-ksamil' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-ksamil',
			'short'     => 'Ksamil',
			'region'    => 'Vicino a Saranda e al Parco Nazionale di Butrinto',
			'h1'        => 'Soccorso stradale a Ksamil',
			'lead'      => 'Assistenza guasti, carro attrezzi e aiuto per chiavi chiuse in auto 24/7 a Ksamil, sulle strade delle spiagge e verso Butrinto.',
			'seo_title' => 'Soccorso Stradale Ksamil 24/7 | Carro Attrezzi | Road Aid Europe',
			'meta'      => 'In panne a Ksamil? Road Aid Europe aiuta 24/7 con carro attrezzi, batteria scarica, forature, carburante e chiavi chiuse in auto vicino alle spiagge e a Butrinto.',
			'intro'     => array(
				'Ksamil è una delle mete estive più frequentate dell\'Albania. Spiagge, isolotti e ristoranti si affacciano su strade strette che si riempiono in fretta di auto a noleggio, scooter e veicoli parcheggiati, e molti visitatori guidano qui per la prima volta. Una batteria scarica nel parcheggio della spiaggia o una foratura su uno sterrato possono rovinare una giornata di vacanza.',
				'Road Aid Europe invia soccorso stradale a Ksamil a tutte le ore. Dicci dove sei — in spiaggia, nel tuo appartamento, sulla strada per Butrinto — e mandiamo il tecnico o il carro attrezzi più vicino. Se l\'auto non si ripara sul posto, la trasportiamo in un\'officina di fiducia, di solito a Saranda.',
			),
			'local_title' => 'Dove interveniamo a Ksamil e dintorni',
			'local'     => array(
				'Il paese di Ksamil, la fascia delle spiagge e le strade verso i punti panoramici sulle isole',
				'Parcheggi delle spiagge e vie strette tra appartamenti e ristoranti',
				'La strada SH81 tra Ksamil e Saranda',
				'La strada verso il Parco Nazionale di Butrinto e il canale di Vivari',
				'Le strade verso Konispol e il valico di Qafë Botë con la Grecia',
			),
			'scenarios_title' => 'Situazioni tipiche a Ksamil',
			'scenarios' => array(
				'Chiavi chiuse in auto in spiaggia o chiavi perse nella sabbia',
				'Batteria scarica dopo aver lasciato luci o aria condizionata accese al caldo',
				'Forature e ruote bloccate su sterrati e strade sabbiose',
				'Piccoli urti in parcheggio e auto da spostare da spazi stretti',
			),
			'faq'       => array(
				array(
					'q' => 'C\'è un soccorso stradale 24 ore su 24 a Ksamil?',
					'a' => 'Sì. Puoi chiamare Road Aid Europe a qualsiasi ora. Interveniamo a Ksamil e nella zona di Butrinto giorno e notte, anche nei weekend di alta stagione.',
				),
				array(
					'q' => 'Ho chiuso le chiavi in auto in spiaggia a Ksamil. Cosa devo fare?',
					'a' => 'Chiamaci e condividi la posizione. Inviamo un tecnico che apre la maggior parte delle auto senza danni. Se le chiavi sono perse, ti aiutiamo con una chiave di riserva o con il trasporto dell\'auto.',
				),
				array(
					'q' => 'Dove viene portata l\'auto se non si ripara a Ksamil?',
					'a' => 'A Ksamil ci sono poche officine, quindi di solito l\'auto viene portata in un\'officina di fiducia a Saranda, a pochi chilometri. Ti diciamo dove va l\'auto e ti teniamo aggiornato.',
				),
				array(
					'q' => 'Aiutate i turisti che non parlano albanese?',
					'a' => 'Sì. Il nostro team parla inglese ed è abituato ad aiutare ogni estate guidatori stranieri e clienti di auto a noleggio a Ksamil.',
				),
			),
			'nearby_text' => array( 'Butrinto', 'Konispol' ),
		),

		'soccorso-stradale-himara' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-himara',
			'short'     => 'Himara',
			'region'    => 'Riviera albanese, contea di Valona',
			'h1'        => 'Soccorso stradale a Himara',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Himara, Dhërmi, Jale e lungo la strada costiera del passo di Llogara.',
			'seo_title' => 'Soccorso Stradale Himara 24/7 | Carro Attrezzi Riviera | Road Aid Europe',
			'meta'      => 'Auto in panne a Himara o Dhërmi? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e aiuto lungo la Riviera e a Llogara.',
			'intro'     => array(
				'Himara è il cuore della Riviera albanese. La strada costiera da Valona sale fino al passo di Llogara e scende a tornanti verso Dhërmi, poi passa per Jale, Himara, Porto Palermo, Borsh e Qeparo fino a Saranda. In estate è piena di auto a noleggio e camper, e molte spiagge si raggiungono con strade ripide e strette.',
				'Road Aid Europe invia soccorso stradale lungo la Riviera 24 ore su 24. Chiamaci con la tua posizione — sulla discesa di Llogara, nel parcheggio di una spiaggia o in centro a Himara — e mandiamo il tecnico o il carro attrezzi partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Himara e dintorni',
			'local'     => array(
				'Himara città, la spiaggia di Spile, Livadh e il borgo antico sopra la baia',
				'La SH8 sul passo di Llogara e la discesa verso Dhërmi',
				'Dhërmi, Drymades, Jale e le strade di accesso alle spiagge, compresa Gjipe',
				'Porto Palermo, Borsh, Qeparo e Lukovë verso sud',
				'La strada costiera fino a Saranda',
			),
			'scenarios_title' => 'I guasti più comuni sulla Riviera',
			'scenarios' => array(
				'Freni surriscaldati sulla discesa di Llogara e sulle strade ripide delle spiagge',
				'Auto che si surriscaldano in salita con il caldo estivo',
				'Forature e auto bloccate sugli sterrati verso le spiagge',
				'Batteria scarica e chiavi chiuse in auto nei parcheggi delle spiagge',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 a Himara?',
					'a' => 'Sì. Road Aid Europe risponde 24/7 e invia assistenza a Himara e in tutta la Riviera, anche nelle notti d\'estate e nei fine settimana.',
				),
				array(
					'q' => 'Intervenite sul passo di Llogara?',
					'a' => 'Sì. Copriamo la SH8 su Llogara in entrambe le direzioni. Se i freni sono morbidi o senti odore di bruciato, fermati in un punto sicuro, lasciali raffreddare e chiamaci.',
				),
				array(
					'q' => 'Il carro attrezzi può raggiungere le spiagge vicino a Himara?',
					'a' => 'La maggior parte dei parcheggi delle spiagge è raggiungibile. Alcune strade molto ripide o strette non permettono un carro attrezzi grande; in quel caso troviamo il modo più sicuro per spostare l\'auto.',
				),
				array(
					'q' => 'Dove viene riparata l\'auto se si guasta vicino a Himara?',
					'a' => 'I piccoli problemi spesso si risolvono sul posto. Per riparazioni più importanti portiamo l\'auto in un\'officina di fiducia a Valona o Saranda.',
				),
			),
			'nearby_text' => array( 'Dhërmi', 'Jale', 'Borsh', 'Qeparo', 'Porto Palermo' ),
		),

		/* ───────────── German ───────────── */
		'pannenhilfe-saranda' => array(
			'lang'      => 'de',
			'source'    => 'roadside-assistance-saranda',
			'short'     => 'Saranda',
			'region'    => 'Albanische Riviera, Kreis Vlora',
			'h1'        => 'Pannenhilfe in Saranda',
			'lead'      => 'Abschleppdienst, Pannenhilfe und englischsprachiger Service rund um die Uhr in Saranda und an der südlichen Albanischen Riviera.',
			'seo_title' => 'Pannenhilfe Saranda 24/7 | Abschleppdienst Albanien | Road Aid Europe',
			'meta'      => 'Panne in Saranda? Road Aid Europe schickt rund um die Uhr Abschleppwagen, Starthilfe, Reifenwechsel, Kraftstoff und Hilfe bei ausgesperrtem Auto in Saranda und Ksamil.',
			'intro'     => array(
				'Saranda ist das Tor zur südlichen Albanischen Riviera. Im Sommer sind die Straßen voller Fährgäste aus Korfu, Mietwagen aus ganz Europa und Tausender Tagesausflügler auf dem Weg zu den Stränden. Eine Panne passiert hier oft im ungünstigsten Moment: im Verkehr an der Strandpromenade, auf einer steilen Straße über der Bucht oder auf dem Weg nach Ksamil oder zum Blauen Auge.',
				'Road Aid Europe schickt rund um die Uhr Pannenhilfe nach Saranda. Rufen Sie an, teilen Sie Ihren Standort, und wir senden den nächsten Abschleppwagen oder Techniker unseres Partnernetzes. Unser Team spricht Englisch und Albanisch und hilft täglich Touristen und Mietwagenkunden.',
			),
			'local_title' => 'Wo wir in und um Saranda helfen',
			'local'     => array(
				'Stadtzentrum von Saranda, Strandpromenade und Hafen',
				'Die Küstenstraße Saranda–Ksamil–Butrint (SH81)',
				'Der Muzina-Pass Richtung Blaues Auge (Syri i Kaltër), Delvina und Gjirokastra',
				'Die Küstenstraße nach Norden über Lukovë und Borsh nach Himara',
				'Die Straße zur Burg Lëkurësi und die Hangviertel über der Bucht',
				'Fährgäste aus Korfu auf dem Weg zu den Stränden oder ins Landesinnere',
			),
			'scenarios_title' => 'Typische Pannen in Saranda',
			'scenarios' => array(
				'Überhitzung oder Kupplungsprobleme auf steilen Straßen und im Sommerverkehr',
				'Leere Batterie, nachdem das Auto mit laufender Klimaanlage in der Sonne stand',
				'Reifenpannen auf Dorfstraßen und Schotterwegen zu den Stränden',
				'Mietwagen, die nach der Fähre oder der langen Fahrt aus Tirana nicht anspringen',
			),
			'faq'       => array(
				array(
					'q' => 'Gibt es in Saranda Pannenhilfe rund um die Uhr?',
					'a' => 'Ja. Road Aid Europe nimmt Anrufe 24 Stunden am Tag, 7 Tage die Woche entgegen und schickt jederzeit Abschlepp- und Pannenhilfe nach Saranda und an die Riviera, auch nachts und am Wochenende.',
				),
				array(
					'q' => 'Wie schnell ist die Hilfe in Saranda da?',
					'a' => 'Das hängt von Ihrem Standort, der Uhrzeit und dem Sommerverkehr ab. Beim Anruf suchen wir den nächsten verfügbaren Partner und nennen Ihnen eine voraussichtliche Ankunftszeit.',
				),
				array(
					'q' => 'Können Sie mein Auto von Saranda in eine andere Stadt abschleppen?',
					'a' => 'Ja. Wir bringen es in eine Werkstatt in Saranda oder organisieren einen längeren Transport, zum Beispiel nach Gjirokastra, Vlora oder Tirana.',
				),
				array(
					'q' => 'Ich fahre einen Mietwagen. Können Sie trotzdem helfen?',
					'a' => 'Ja. Viele Anrufe aus Saranda kommen von Touristen mit Mietwagen. Wir helfen vor Ort und stimmen uns bei Bedarf mit dem Vermieter ab. Halten Sie Mietvertrag und Kennzeichen bereit.',
				),
				array(
					'q' => 'Bekomme ich in Saranda einen Ersatzwagen?',
					'a' => 'In vielen Fällen ja. Fragen Sie bei Ihrem Anruf danach; die Verfügbarkeit hängt von Saison und Fahrzeugtyp ab.',
				),
			),
			'nearby_text' => array( 'Delvina', 'Konispol', 'Lukovë' ),
		),

		'pannenhilfe-ksamil' => array(
			'lang'      => 'de',
			'source'    => 'roadside-assistance-ksamil',
			'short'     => 'Ksamil',
			'region'    => 'Bei Saranda und dem Nationalpark Butrint',
			'h1'        => 'Pannenhilfe in Ksamil',
			'lead'      => 'Pannenhilfe, Abschleppdienst und Hilfe bei ausgesperrtem Auto rund um die Uhr in Ksamil, an den Stränden und Richtung Butrint.',
			'seo_title' => 'Pannenhilfe Ksamil 24/7 | Abschleppdienst | Road Aid Europe',
			'meta'      => 'Panne in Ksamil? Road Aid Europe hilft rund um die Uhr mit Abschleppdienst, Starthilfe, Reifenpanne, Kraftstoff und bei ausgesperrtem Auto nahe den Stränden und Butrint.',
			'intro'     => array(
				'Ksamil gehört zu den beliebtesten Sommerzielen Albaniens. Strände, kleine Inseln und Restaurants liegen an engen Straßen, die sich schnell mit Mietwagen, Rollern und parkenden Autos füllen, und viele Besucher fahren hier zum ersten Mal. Eine leere Batterie auf dem Strandparkplatz oder ein Platten auf einem Schotterweg kann schnell den Urlaubstag verderben.',
				'Road Aid Europe schickt rund um die Uhr Pannenhilfe nach Ksamil. Sagen Sie uns, wo Sie sind — am Strand, in der Ferienwohnung, auf der Straße nach Butrint — und wir senden den nächsten Techniker oder Abschleppwagen. Kann das Auto nicht vor Ort repariert werden, bringen wir es in eine zuverlässige Werkstatt, meist in Saranda.',
			),
			'local_title' => 'Wo wir in und um Ksamil helfen',
			'local'     => array(
				'Der Ort Ksamil, der Strandabschnitt und die Straßen zu den Aussichtspunkten auf die Inseln',
				'Strandparkplätze und enge Gassen zwischen Ferienwohnungen und Restaurants',
				'Die SH81 zwischen Ksamil und Saranda',
				'Die Straße zum Nationalpark Butrint und zum Vivari-Kanal',
				'Die Straßen Richtung Konispol und zum Grenzübergang Qafë Botë nach Griechenland',
			),
			'scenarios_title' => 'Typische Situationen in Ksamil',
			'scenarios' => array(
				'Schlüssel am Strand im Auto eingeschlossen oder im Sand verloren',
				'Leere Batterie, weil Licht oder Klimaanlage in der Hitze anblieben',
				'Reifenpannen und festgefahrene Räder auf Schotter- und Sandwegen',
				'Kleine Parkschäden und Autos, die aus engen Lücken bewegt werden müssen',
			),
			'faq'       => array(
				array(
					'q' => 'Gibt es in Ksamil rund um die Uhr Pannenhilfe?',
					'a' => 'Ja. Sie können Road Aid Europe zu jeder Stunde anrufen. Wir helfen in Ksamil und rund um Butrint Tag und Nacht, auch an den Wochenenden der Hochsaison.',
				),
				array(
					'q' => 'Ich habe meinen Schlüssel am Strand im Auto eingeschlossen. Was tun?',
					'a' => 'Rufen Sie uns an und teilen Sie Ihren Standort. Wir schicken einen Techniker, der die meisten Autos ohne Schäden öffnet. Ist der Schlüssel verloren, helfen wir mit Ersatzschlüssel oder Transport.',
				),
				array(
					'q' => 'Wohin kommt mein Auto, wenn es in Ksamil nicht repariert werden kann?',
					'a' => 'In Ksamil gibt es nur wenige Werkstätten, daher bringen wir das Auto meist in eine zuverlässige Werkstatt im nahen Saranda. Wir sagen Ihnen, wohin es geht, und halten Sie auf dem Laufenden.',
				),
				array(
					'q' => 'Helfen Sie Touristen, die kein Albanisch sprechen?',
					'a' => 'Ja. Unser Team spricht Englisch und hilft jeden Sommer ausländischen Fahrern und Mietwagenkunden in Ksamil.',
				),
			),
			'nearby_text' => array( 'Butrint', 'Konispol' ),
		),

		'pannenhilfe-himara' => array(
			'lang'      => 'de',
			'source'    => 'roadside-assistance-himara',
			'short'     => 'Himara',
			'region'    => 'Albanische Riviera, Kreis Vlora',
			'h1'        => 'Pannenhilfe in Himara',
			'lead'      => 'Abschleppdienst und Pannenhilfe rund um die Uhr in Himara, Dhërmi, Jale und entlang der Küstenstraße über den Llogara-Pass.',
			'seo_title' => 'Pannenhilfe Himara 24/7 | Abschleppdienst Riviera | Road Aid Europe',
			'meta'      => 'Panne in Himara oder Dhërmi? Road Aid Europe schickt rund um die Uhr Abschleppwagen, Starthilfe, Reifenwechsel, Kraftstoff und Hilfe an der Riviera und am Llogara-Pass.',
			'intro'     => array(
				'Himara ist das Herz der Albanischen Riviera. Die Küstenstraße von Vlora steigt zum Llogara-Pass an und führt in Serpentinen hinunter nach Dhërmi, dann weiter über Jale, Himara, Porto Palermo, Borsh und Qeparo nach Saranda. Im Sommer ist sie voller Mietwagen und Wohnmobile, und viele Strände erreicht man nur über steile, enge Zufahrten.',
				'Road Aid Europe schickt rund um die Uhr Pannenhilfe an die Riviera. Rufen Sie uns mit Ihrem Standort an — in der Llogara-Abfahrt, auf einem Strandparkplatz oder in Himara — und wir senden den nächsten Techniker oder Abschleppwagen unseres Partnernetzes.',
			),
			'local_title' => 'Wo wir in und um Himara helfen',
			'local'     => array(
				'Himara Stadt, der Strand Spile, Livadh und das alte Dorf über der Bucht',
				'Die SH8 über den Llogara-Pass und die Abfahrt nach Dhërmi',
				'Dhërmi, Drymades, Jale und die Strandzufahrten, einschließlich Gjipe',
				'Porto Palermo, Borsh, Qeparo und Lukovë Richtung Süden',
				'Die Küstenstraße weiter bis Saranda',
			),
			'scenarios_title' => 'Typische Pannen an der Riviera',
			'scenarios' => array(
				'Überhitzte Bremsen in der Llogara-Abfahrt und auf steilen Strandstraßen',
				'Autos, die bei Sommerhitze am Berg überhitzen',
				'Reifenpannen und festgefahrene Autos auf Schotterwegen zu den Stränden',
				'Leere Batterien und ausgesperrte Fahrer auf Strandparkplätzen',
			),
			'faq'       => array(
				array(
					'q' => 'Gibt es in Himara Pannenhilfe rund um die Uhr?',
					'a' => 'Ja. Road Aid Europe nimmt Anrufe rund um die Uhr entgegen und schickt Hilfe nach Himara und an die gesamte Riviera, auch in Sommernächten und am Wochenende.',
				),
				array(
					'q' => 'Helfen Sie auch am Llogara-Pass?',
					'a' => 'Ja. Wir decken die SH8 über Llogara in beide Richtungen ab. Wenn sich die Bremsen weich anfühlen oder verbrannt riechen, halten Sie an einer sicheren Stelle, lassen Sie sie abkühlen und rufen Sie uns an.',
				),
				array(
					'q' => 'Kann ein Abschleppwagen die Strände bei Himara erreichen?',
					'a' => 'Die meisten Strandparkplätze sind erreichbar. Manche sehr steilen oder engen Wege sind für große Abschleppwagen nicht geeignet; dann finden wir den sichersten Weg, das Auto zu bewegen.',
				),
				array(
					'q' => 'Wo wird mein Auto repariert, wenn es bei Himara liegen bleibt?',
					'a' => 'Kleine Probleme lassen sich oft vor Ort beheben. Für größere Reparaturen schleppen wir das Auto in eine zuverlässige Werkstatt in Vlora oder Saranda.',
				),
			),
			'nearby_text' => array( 'Dhërmi', 'Jale', 'Borsh', 'Qeparo', 'Porto Palermo' ),
		),
	);
}

foreach ( glob( __DIR__ . '/city-i18n/*.php' ) as $road_aid_city_i18n_file ) {
	require_once $road_aid_city_i18n_file;
}

/**
 * Supported page languages and their codes.
 *
 * @return array<string, array{name:string, hreflang:string, html:string, locale:string}>
 */
function road_aid_city_languages() {
	return array(
		'en' => array( 'name' => 'English', 'hreflang' => 'en', 'html' => 'en-US', 'locale' => 'en_US' ),
		'sq' => array( 'name' => 'Shqip', 'hreflang' => 'sq-AL', 'html' => 'sq-AL', 'locale' => 'sq_AL' ),
		'it' => array( 'name' => 'Italiano', 'hreflang' => 'it', 'html' => 'it-IT', 'locale' => 'it_IT' ),
		'de' => array( 'name' => 'Deutsch', 'hreflang' => 'de', 'html' => 'de-DE', 'locale' => 'de_DE' ),
		'es' => array( 'name' => 'Español', 'hreflang' => 'es', 'html' => 'es-ES', 'locale' => 'es_ES' ),
	);
}

/**
 * Language names shown in the on-page language row.
 *
 * @return array<string, string>
 */
function road_aid_city_language_names() {
	return wp_list_pluck( road_aid_city_languages(), 'name' );
}

/**
 * All translated city pages keyed by slug: the base entries plus every inc/city-i18n/{lang}.php file.
 *
 * @return array<string, array<string, mixed>>
 */
function road_aid_city_landing_translations() {
	static $all = null;
	if ( null === $all ) {
		$all = road_aid_city_landing_translations_base();
		foreach ( array_keys( road_aid_city_languages() ) as $lang ) {
			$fn = 'road_aid_city_translations_' . $lang;
			if ( function_exists( $fn ) ) {
				$all = array_merge( $all, $fn() );
			}
		}
	}
	return $all;
}

/**
 * Language => slug map for all versions of a city page (English included).
 *
 * @param string $source English landing slug.
 * @return array<string, string>
 */
function road_aid_city_translation_group( $source ) {
	$group = array( 'en' => $source );
	foreach ( road_aid_city_landing_translations() as $slug => $data ) {
		if ( $data['source'] === $source ) {
			$group[ $data['lang'] ] = $slug;
		}
	}
	return $group;
}

/**
 * Build the full data set for a translated page by merging it over its English source.
 *
 * @param string $slug Translated page slug.
 * @return array<string, mixed>|null
 */
function road_aid_get_city_translation( $slug ) {
	$translations = road_aid_city_landing_translations();
	if ( ! isset( $translations[ $slug ] ) ) {
		return null;
	}
	$t   = $translations[ $slug ];
	$all = road_aid_city_landings();
	if ( ! isset( $all[ $t['source'] ] ) ) {
		return null;
	}
	$source = $all[ $t['source'] ];
	if ( ! isset( $t['extra'] ) ) {
		unset( $source['extra'] );
	}
	return array_merge( $source, $t );
}

/**
 * Translated versions of the Service Areas hub, keyed by slug.
 *
 * @return array<string, array<string, mixed>>
 */
function road_aid_service_areas_translations() {
	return array(
		'zonat-e-sherbimit' => array(
			'lang'        => 'sq',
			'title'       => 'Zonat e shërbimit',
			'eyebrow'     => 'Shqipëri',
			'lead'        => 'Asistencë rrugore dhe karrotrec 24/7 në qytetet kryesore, zonat turistike dhe rrugët e Shqipërisë. Zgjidhni zonën tuaj për informacion lokal, ose na telefononi nga kudo.',
			'cta_note'    => 'Asistencë rrugore 24/7 kudo në Shqipëri',
			'areas_title' => 'Asistencë rrugore sipas zonës',
			'areas_sub'   => 'Rrugët lokale, defektet më të shpeshta dhe përgjigje për çdo zonë që mbulojmë.',
			'groups'      => array( 'Tirana dhe Shqipëria e Mesme', 'Riviera Shqiptare', 'Veriu dhe Alpet', 'Jugu dhe Lindja' ),
			'view'        => 'Shiko faqen e %s →',
			'more_title'  => 'Nuk e gjeni zonën tuaj?',
			'more_text'   => 'Dispeçeria jonë 24/7 mbulon gjithë Shqipërinë, përfshirë qytetet e vogla, rrugët nacionale, qafat malore dhe anën shqiptare të pikave kufitare me Greqinë, Maqedoninë e Veriut, Kosovën dhe Malin e Zi. Na telefononi nga kudo dhe ne dërgojmë partnerin më të afërt.',
			'coverage'    => 'Shiko hartën e plotë të mbulimit',
			'final_title' => 'Ju u prish makina diku në Shqipëri? Na telefononi tani.',
			'seo_title'   => 'Zonat e Shërbimit | Asistencë Rrugore 24/7 në Shqipëri | Road Aid Europe',
			'meta'        => 'Zonat e shërbimit të Road Aid Europe: asistencë rrugore dhe karrotrec 24/7 në Tiranë, Durrës, Vlorë, Sarandë, Ksamil, Himarë, Shkodër, Berat dhe në gjithë Shqipërinë.',
		),
		'zone-servite' => array(
			'lang'        => 'it',
			'title'       => 'Zone servite',
			'eyebrow'     => 'Albania',
			'lead'        => 'Soccorso stradale e carro attrezzi 24/7 nelle principali città, zone turistiche e strade dell\'Albania. Scegli la tua zona per le informazioni locali, oppure chiamaci da qualsiasi luogo.',
			'cta_note'    => 'Soccorso stradale 24/7 in tutta l\'Albania',
			'areas_title' => 'Soccorso stradale per zona',
			'areas_sub'   => 'Strade locali, guasti più comuni e risposte per ogni zona servita.',
			'groups'      => array( 'Tirana e Albania centrale', 'Riviera albanese', 'Nord e Alpi albanesi', 'Sud ed est dell\'Albania' ),
			'view'        => 'Vai alla pagina di %s →',
			'more_title'  => 'Non trovi la tua zona?',
			'more_text'   => 'La nostra centrale 24/7 copre tutta l\'Albania, comprese le città più piccole, le strade nazionali, i passi di montagna e il lato albanese dei valichi con Grecia, Macedonia del Nord, Kosovo e Montenegro. Chiamaci ovunque tu sia e inviamo il partner disponibile più vicino.',
			'coverage'    => 'Vedi la mappa completa della copertura',
			'final_title' => 'In panne in Albania? Chiamaci ora.',
			'seo_title'   => 'Zone Servite | Soccorso Stradale 24/7 in Albania | Road Aid Europe',
			'meta'        => 'Zone servite da Road Aid Europe: soccorso stradale e carro attrezzi 24/7 a Tirana, Durazzo, Valona, Saranda, Ksamil, Himara, Scutari, Berat e in tutta l\'Albania.',
		),
		'einsatzgebiete' => array(
			'lang'        => 'de',
			'title'       => 'Einsatzgebiete',
			'eyebrow'     => 'Albanien',
			'lead'        => 'Pannenhilfe und Abschleppdienst rund um die Uhr in Albaniens wichtigsten Städten, Urlaubsregionen und Reiserouten. Wählen Sie Ihre Region für lokale Informationen oder rufen Sie uns von überall an.',
			'cta_note'    => 'Pannenhilfe rund um die Uhr in ganz Albanien',
			'areas_title' => 'Pannenhilfe nach Region',
			'areas_sub'   => 'Lokale Straßen, typische Pannen und Antworten für jedes Gebiet, das wir abdecken.',
			'groups'      => array( 'Tirana und Mittelalbanien', 'Albanische Riviera', 'Nordalbanien und die Alpen', 'Süd- und Ostalbanien' ),
			'view'        => 'Seite für %s ansehen →',
			'more_title'  => 'Ihr Ort ist nicht dabei?',
			'more_text'   => 'Unsere 24/7-Einsatzzentrale deckt ganz Albanien ab, auch kleinere Orte, Nationalstraßen, Bergpässe und die albanische Seite der Grenzübergänge nach Griechenland, Nordmazedonien, Kosovo und Montenegro. Rufen Sie uns an, wo immer Sie sind, und wir schicken den nächsten verfügbaren Partner.',
			'coverage'    => 'Komplette Abdeckungskarte ansehen',
			'final_title' => 'Panne irgendwo in Albanien? Rufen Sie uns jetzt an.',
			'seo_title'   => 'Einsatzgebiete | Pannenhilfe 24/7 in Albanien | Road Aid Europe',
			'meta'        => 'Einsatzgebiete von Road Aid Europe: Pannenhilfe und Abschleppdienst rund um die Uhr in Tirana, Durrës, Vlora, Saranda, Ksamil, Himara, Shkodra, Berat und ganz Albanien.',
		),
		'zonas-de-servicio' => array(
			'lang'        => 'es',
			'title'       => 'Zonas de servicio',
			'eyebrow'     => 'Albania',
			'lead'        => 'Asistencia en carretera y grúa 24/7 en las principales ciudades, zonas turísticas y rutas de Albania. Elige tu zona para ver información local, o llámanos desde cualquier lugar.',
			'cta_note'    => 'Asistencia en carretera 24/7 en toda Albania',
			'areas_title' => 'Asistencia en carretera por zona',
			'areas_sub'   => 'Carreteras locales, averías habituales y respuestas para cada zona que cubrimos.',
			'groups'      => array( 'Tirana y Albania central', 'Riviera albanesa', 'Norte de Albania y los Alpes', 'Sur y este de Albania' ),
			'view'        => 'Ver la página de %s →',
			'more_title'  => '¿No encuentras tu zona?',
			'more_text'   => 'Nuestra central 24/7 cubre toda Albania, incluidas las ciudades pequeñas, las carreteras nacionales, los puertos de montaña y el lado albanés de los pasos fronterizos con Grecia, Macedonia del Norte, Kosovo y Montenegro. Llámanos estés donde estés y enviamos al colaborador disponible más cercano.',
			'coverage'    => 'Ver el mapa completo de cobertura',
			'final_title' => '¿Averiado en Albania? Llámanos ahora.',
			'seo_title'   => 'Zonas de Servicio | Asistencia en Carretera 24/7 en Albania | Road Aid Europe',
			'meta'        => 'Zonas de servicio de Road Aid Europe: asistencia en carretera y grúa 24/7 en Tirana, Durrës, Vlora, Saranda, Ksamil, Himara, Shkodër, Berat y toda Albania.',
		),
	);
}

/**
 * Hub data for a slug: English defaults merged with the translation.
 *
 * @param string $slug Page slug.
 * @return array<string, mixed>|null
 */
function road_aid_get_service_areas_page( $slug ) {
	$en = array(
		'lang'        => 'en',
		'title'       => 'Service Areas',
		'eyebrow'     => 'Albania',
		'lead'        => '24/7 roadside assistance and towing in Albania\'s main cities, tourist areas and travel routes. Choose your location for local information, or call us from anywhere.',
		'cta_note'    => '24/7 roadside help anywhere in Albania',
		'areas_title' => 'Roadside assistance by location',
		'areas_sub'   => 'Local roads, common breakdowns and answers for each area we serve.',
		'groups'      => array( 'Tirana and central Albania', 'Albanian Riviera', 'Northern Albania and the Alps', 'Southern and eastern Albania' ),
		'view'        => 'View %s page →',
		'more_title'  => 'Don\'t see your location?',
		'more_text'   => 'Our 24/7 dispatch covers all of Albania, including smaller towns, national roads, mountain passes and the Albanian side of the border crossings with Greece, North Macedonia, Kosovo and Montenegro. Call us from wherever you are and we send the nearest available partner.',
		'coverage'    => 'See the full coverage map',
		'final_title' => 'Broken down somewhere in Albania? Call us now.',
		'seo_title'   => 'Service Areas | 24/7 Roadside Assistance Across Albania | Road Aid Europe',
		'meta'        => road_aid_service_areas_meta(),
	);
	if ( road_aid_service_areas_slug() === $slug ) {
		return $en;
	}
	$translations = road_aid_service_areas_translations();
	return isset( $translations[ $slug ] ) ? array_merge( $en, $translations[ $slug ] ) : null;
}

/**
 * Hub data for the current page, if it is the hub or one of its translations.
 *
 * @return array<string, mixed>|null
 */
function road_aid_current_service_areas_page() {
	if ( ! is_page() ) {
		return null;
	}
	return road_aid_get_service_areas_page( (string) get_post_field( 'post_name', get_queried_object_id() ) );
}

/**
 * Hub slug for a language.
 *
 * @param string $lang Language code.
 * @return string
 */
function road_aid_service_areas_slug_for_lang( $lang ) {
	foreach ( road_aid_service_areas_translations() as $slug => $data ) {
		if ( $data['lang'] === $lang ) {
			return $slug;
		}
	}
	return road_aid_service_areas_slug();
}

/**
 * Language => slug map for the hub.
 *
 * @return array<string, string>
 */
function road_aid_service_areas_group() {
	$group = array( 'en' => road_aid_service_areas_slug() );
	foreach ( road_aid_service_areas_translations() as $slug => $data ) {
		$group[ $data['lang'] ] = $slug;
	}
	return $group;
}

/**
 * Language and its version group for the current city page or hub.
 *
 * @return array{lang:string, group:array<string,string>}|null
 */
function road_aid_city_current_language_context() {
	if ( ! is_page() ) {
		return null;
	}
	$city = road_aid_get_city_landing();
	if ( $city ) {
		return array(
			'lang'  => $city['lang'],
			'group' => road_aid_city_translation_group( $city['source'] ),
		);
	}
	$hub = road_aid_current_service_areas_page();
	if ( $hub ) {
		return array(
			'lang'  => $hub['lang'],
			'group' => road_aid_service_areas_group(),
		);
	}
	return null;
}

/**
 * Page language from the request path, used before the main query runs.
 *
 * @param string $path Request path without slashes.
 * @return string|null
 */
function road_aid_city_lang_for_path( $path ) {
	$translations = road_aid_city_landing_translations();
	if ( isset( $translations[ $path ] ) ) {
		return $translations[ $path ]['lang'];
	}
	$hubs = road_aid_service_areas_translations();
	return isset( $hubs[ $path ] ) ? $hubs[ $path ]['lang'] : null;
}

/**
 * hreflang alternates for city pages and the hub.
 */
function road_aid_city_landing_hreflang() {
	$ctx = road_aid_city_current_language_context();
	if ( ! $ctx || count( $ctx['group'] ) < 2 ) {
		return;
	}
	$languages = road_aid_city_languages();
	foreach ( $ctx['group'] as $lang => $slug ) {
		echo '<link rel="alternate" hreflang="' . esc_attr( $languages[ $lang ]['hreflang'] ) . '" href="' . esc_url( road_aid_city_landing_url( $slug ) ) . '" />' . "\n";
	}
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( road_aid_city_landing_url( $ctx['group']['en'] ) ) . '" />' . "\n";
}
add_action( 'wp_head', 'road_aid_city_landing_hreflang', 2 );

/**
 * html lang attribute for translated city pages and hubs.
 *
 * @param string $output Attributes.
 * @return string
 */
function road_aid_city_landing_language_attributes( $output ) {
	if ( is_admin() ) {
		return $output;
	}
	$ctx = road_aid_city_current_language_context();
	if ( ! $ctx || 'en' === $ctx['lang'] ) {
		return $output;
	}
	$languages = road_aid_city_languages();
	return ' lang="' . esc_attr( $languages[ $ctx['lang'] ]['html'] ) . '"';
}
add_filter( 'language_attributes', 'road_aid_city_landing_language_attributes', 20 );

/**
 * Yoast Open Graph locale for translated city pages and hubs.
 *
 * @param string $locale Locale.
 * @return string
 */
function road_aid_city_landing_og_locale( $locale ) {
	$ctx = road_aid_city_current_language_context();
	if ( ! $ctx || 'en' === $ctx['lang'] ) {
		return $locale;
	}
	$languages = road_aid_city_languages();
	return $languages[ $ctx['lang'] ]['locale'];
}
add_filter( 'wpseo_og_locale', 'road_aid_city_landing_og_locale', 20 );

/**
 * Keep Yoast WebPage schema inLanguage in sync on translated city pages and hubs.
 *
 * @param array $data Schema piece.
 * @return array
 */
function road_aid_city_landing_schema_language( $data ) {
	$ctx = road_aid_city_current_language_context();
	if ( $ctx && 'en' !== $ctx['lang'] && isset( $data['inLanguage'] ) ) {
		$languages          = road_aid_city_languages();
		$data['inLanguage'] = $languages[ $ctx['lang'] ]['html'];
	}
	return $data;
}
add_filter( 'wpseo_schema_webpage', 'road_aid_city_landing_schema_language', 20 );
