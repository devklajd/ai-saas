<?php
/**
 * Italian city landing pages.
 *
 * @package RoadAidEurope
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Italian translations keyed by page slug. `source` is the English landing slug.
 *
 * @return array<string, array<string, mixed>>
 */
function road_aid_city_translations_it() {
	return array(
		'soccorso-stradale-tirana' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-tirana',
			'short'     => 'Tirana',
			'region'    => 'Capitale dell\'Albania',
			'h1'        => 'Soccorso stradale a Tirana',
			'lead'      => 'Carro attrezzi, avviamento batteria, cambio gomma e aiuto per chiavi chiuse in auto 24/7 in tutta Tirana e sulle strade principali intorno alla capitale.',
			'seo_title' => 'Soccorso Stradale Tirana 24/7 | Carro Attrezzi Tirana | Road Aid Europe',
			'meta'      => 'Ti serve un carro attrezzi a Tirana? Road Aid Europe offre soccorso stradale 24/7: traino, avviamento batteria, cambio gomma, carburante e aiuto dopo incidenti.',
			'intro'     => array(
				'Tirana è la città più trafficata dell\'Albania e il punto di partenza della maggior parte dei viaggi in auto nel Paese. Il traffico intenso sulla tangenziale, i garage stretti, le strade ripide che salgono al Dajti e le lunghe code in uscita dalla città mettono a dura prova le auto, soprattutto con il caldo estivo.',
				'Road Aid Europe ha sede a Tirana e invia soccorso stradale in tutta la capitale 24 ore su 24. Che l\'auto non parta in un garage condominiale, che tu abbia forato sulla tangenziale o che ti serva un carro attrezzi dopo un incidente, chiamaci e mandiamo aiuto esattamente dove ti trovi.',
			),
			'local_title' => 'Dove interveniamo a Tirana e dintorni',
			'local'     => array(
				'Il centro di Tirana, il Blloku, la zona del Grande Parco e i quartieri residenziali',
				'La tangenziale di Tirana (Unaza) e i viali principali',
				'L\'autostrada Tirana–Durazzo e il percorso verso l\'aeroporto internazionale di Tirana',
				'La strada Tirana–Elbasan, compreso il tratto della galleria di Krrabë',
				'Il Tirana East Gate (TEG), i centri commerciali e i loro parcheggi',
				'La strada di montagna del Dajti e i villaggi ai margini della città',
			),
			'scenarios_title' => 'I guasti più comuni a Tirana',
			'scenarios' => array(
				'Auto che non partono nei garage sotterranei o dopo giorni di sosta',
				'Surriscaldamento nel traffico a singhiozzo d\'estate',
				'Forature e cerchi danneggiati da buche e marciapiedi',
				'Piccoli incidenti dopo i quali l\'auto non può circolare in sicurezza',
			),
			'faq'       => array(
				array(
					'q' => 'Avete un carro attrezzi 24/7 a Tirana?',
					'a' => 'Sì. Road Aid Europe invia carri attrezzi e tecnici di soccorso stradale a Tirana 24 ore su 24, tutti i giorni dell\'anno.',
				),
				array(
					'q' => 'Potete aiutarmi se l\'auto è bloccata in un garage sotterraneo?',
					'a' => 'Sì. Quando chiami, indicaci l\'altezza e la posizione del garage. Mandiamo prima un tecnico e, se l\'auto va spostata, un mezzo di traino adatto all\'accesso.',
				),
				array(
					'q' => 'Potete portare l\'auto in un\'officina o concessionaria specifica a Tirana?',
					'a' => 'Sì. Possiamo portare l\'auto nell\'officina o dal concessionario che preferisci, oppure consigliarti un\'officina partner di fiducia e coordinare noi la riparazione.',
				),
				array(
					'q' => 'Offrite auto sostitutive a Tirana?',
					'a' => 'Sì, secondo disponibilità. Un\'auto sostitutiva ti permette di continuare a muoverti mentre la tua è in riparazione. Chiedilo al nostro team quando chiami.',
				),
			),
			'nearby_text' => array( 'Krujë', 'Vorë', 'Kamëz' ),
		),

		'soccorso-stradale-aeroporto-tirana' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-tirana-airport',
			'short'     => 'Aeroporto di Tirana',
			'region'    => 'Rinas, vicino a Tirana',
			'h1'        => 'Soccorso stradale all\'aeroporto di Tirana',
			'lead'      => 'Assistenza 24/7 per auto a noleggio e veicoli privati all\'aeroporto internazionale di Tirana (Rinas): dai guasti in parcheggio al carro attrezzi e al servizio Fly & Fix.',
			'seo_title' => 'Soccorso Stradale Aeroporto di Tirana (Rinas) 24/7 | Road Aid Europe',
			'meta'      => 'Problemi con l\'auto all\'aeroporto di Tirana? Road Aid Europe interviene 24/7 a Rinas con avviamento batteria, traino, cambio gomma, chiavi chiuse e Fly & Fix.',
			'intro'     => array(
				'L\'aeroporto internazionale di Tirana Nënë Tereza, a Rinas, è il luogo in cui la maggior parte dei visitatori ritira l\'auto a noleggio e dove molti residenti lasciano la propria auto quando viaggiano. Una batteria scarica dopo una settimana in parcheggio, una spia accesa appena usciti dall\'area noleggio o una foratura sulla strada dell\'aeroporto possono fermare il viaggio prima ancora che cominci.',
				'Road Aid Europe offre soccorso stradale all\'aeroporto di Tirana 24 ore su 24. Ti aiutiamo sul posto nei parcheggi e sulle strade di accesso, trasportiamo l\'auto in officina se serve e possiamo organizzare un\'auto sostitutiva. Con il nostro servizio Fly & Fix puoi anche lasciare l\'auto in aeroporto per la manutenzione concordata mentre sei via.',
			),
			'local_title' => 'Dove interveniamo intorno all\'aeroporto di Tirana',
			'local'     => array(
				'I parcheggi dell\'aeroporto per soste brevi e lunghe',
				'Le aree di ritiro e riconsegna delle auto a noleggio a Rinas',
				'La strada di accesso all\'aeroporto e lo svincolo di Rinas',
				'Il collegamento con l\'autostrada Tirana–Durazzo verso Tirana e Durazzo',
				'Hotel e parcheggi a Rinas e nei villaggi vicini',
			),
			'scenarios_title' => 'Situazioni tipiche in aeroporto',
			'scenarios' => array(
				'Batteria scarica dopo che l\'auto è rimasta nel parcheggio dell\'aeroporto durante il viaggio',
				'Spie accese o avvisi di pressione gomme sull\'auto a noleggio appena ritirata',
				'Chiavi chiuse in auto mentre carichi i bagagli',
				'Guasti mentre corri a prendere un volo, quando il tempo è decisivo',
			),
			'extra'     => array(
				'title' => 'Fly & Fix all\'aeroporto di Tirana',
				'text'  => 'Lasciaci l\'auto quando parti e ritirala già revisionata al tuo ritorno. Fly & Fix comprende la manutenzione e le riparazioni concordate mentre sei in viaggio, così l\'auto è pronta quando atterri.',
				'url'   => 'https://www.instagram.com/flyandfixalb/',
				'label' => 'Scopri Fly & Fix su Instagram',
			),
			'faq'       => array(
				array(
					'q' => 'Potete aiutarmi con un\'auto a noleggio all\'aeroporto di Tirana?',
					'a' => 'Sì. Aiutiamo regolarmente i clienti del noleggio a Rinas. Interveniamo sul posto e possiamo coordinarci con la società di noleggio se l\'auto deve essere sostituita o riparata.',
				),
				array(
					'q' => 'Al ritorno dal viaggio la batteria è scarica. Potete venire nel parcheggio dell\'aeroporto?',
					'a' => 'Sì. Chiamaci indicando il parcheggio e la posizione del posto auto e ti mandiamo un tecnico con l\'attrezzatura per l\'avviamento.',
				),
				array(
					'q' => 'Che cos\'è Fly & Fix?',
					'a' => 'Fly & Fix è il nostro servizio di cura dell\'auto in aeroporto: lasci l\'auto all\'aeroporto di Tirana prima del volo e la manutenzione o le riparazioni concordate vengono eseguite mentre sei via.',
				),
				array(
					'q' => 'Il soccorso stradale è disponibile di notte all\'aeroporto di Tirana?',
					'a' => 'Sì. I voli atterrano a tutte le ore, quindi il nostro team è disponibile 24/7, anche per gli arrivi a tarda notte.',
				),
			),
			'nearby_text' => array( 'Rinas', 'Vorë', 'Fushë-Krujë' ),
		),

		'soccorso-stradale-durazzo' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-durres',
			'short'     => 'Durazzo',
			'region'    => 'Contea di Durazzo',
			'h1'        => 'Soccorso stradale a Durazzo',
			'lead'      => 'Carro attrezzi e soccorso stradale 24/7 a Durazzo, al porto, sul lungomare delle spiagge e sull\'autostrada per Tirana.',
			'seo_title' => 'Soccorso Stradale Durazzo 24/7 | Carro Attrezzi Durrës | Road Aid Europe',
			'meta'      => 'Auto in panne a Durazzo? Road Aid Europe offre 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e chiavi chiuse a Durazzo, Golem e in autostrada.',
			'intro'     => array(
				'Durazzo (Durrës) è il porto principale dell\'Albania e una delle sue città balneari più frequentate. Ogni giorno i traghetti dall\'Italia sbarcano auto e camper, l\'autostrada Tirana–Durazzo è la strada più trafficata del Paese e in estate la fascia costiera verso Golem è congestionata dal mattino presto fino a tarda sera.',
				'Road Aid Europe invia soccorso stradale in tutta Durazzo 24 ore su 24. Che tu sia bloccato al porto dopo il traghetto, in panne in autostrada o abbia bisogno di avviare la batteria davanti al tuo hotel sul mare, chiamaci e mandiamo il tecnico o il carro attrezzi partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Durazzo e dintorni',
			'local'     => array(
				'Il centro di Durazzo, il lungomare e il porto dei traghetti',
				'L\'autostrada Tirana–Durazzo, compreso lo svincolo di Vorë',
				'La fascia delle spiagge da Durazzo a Golem e Shkëmbi i Kavajës',
				'La strada verso sud per Kavajë, Rrogozhinë e Fier',
				'La strada verso nord per Shijak e il collegamento con l\'autostrada Durazzo–Kukës',
			),
			'scenarios_title' => 'I guasti più comuni a Durazzo',
			'scenarios' => array(
				'Auto, furgoni e camper che non partono dopo il traghetto dall\'Italia',
				'Guasti, forature e surriscaldamento sull\'autostrada Tirana–Durazzo',
				'Batteria scarica davanti agli hotel sul mare dopo lunghe soste',
				'Piccoli incidenti nel traffico estivo sulla strada delle spiagge',
			),
			'faq'       => array(
				array(
					'q' => 'Intervenite al porto di Durazzo dopo il traghetto?',
					'a' => 'Sì. Se il veicolo ha un problema appena sbarcato, chiamaci e mandiamo aiuto nella zona del porto o nel punto sicuro più vicino in cui fermarti.',
				),
				array(
					'q' => 'Potete trainare un camper o un veicolo più grande a Durazzo?',
					'a' => 'Quando chiami, indicaci tipo, dimensioni e peso del veicolo. Inviamo un mezzo di recupero adatto dalla nostra rete di partner, dove disponibile.',
				),
				array(
					'q' => 'Cosa devo fare se resto in panne sull\'autostrada Tirana–Durazzo?',
					'a' => 'Se puoi, spostati sulla corsia d\'emergenza, accendi le quattro frecce, indossa il giubbotto catarifrangente, mettiti dietro il guardrail se è sicuro e chiamaci indicando la direzione di marcia e lo svincolo più vicino.',
				),
				array(
					'q' => 'Il vostro servizio a Durazzo è attivo anche di notte?',
					'a' => 'Sì. Road Aid Europe lavora 24/7 a Durazzo, anche di notte, nei fine settimana e nei giorni festivi.',
				),
			),
			'nearby_text' => array( 'Golem', 'Kavajë', 'Shijak' ),
		),

		'soccorso-stradale-valona' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-vlora',
			'short'     => 'Valona',
			'region'    => 'Contea di Valona',
			'h1'        => 'Soccorso stradale a Valona',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Valona, lungo la baia e oltre il passo di Llogara fino alla Riviera.',
			'seo_title' => 'Soccorso Stradale Valona 24/7 | Carro Attrezzi Valona | Road Aid Europe',
			'meta'      => 'In panne a Valona o sul passo di Llogara? Road Aid Europe offre 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e chiavi chiuse a Valona e Orikum.',
			'intro'     => array(
				'Valona (Vlorë) si trova dove l\'Adriatico incontra lo Ionio ed è l\'ultima grande città prima del passo di Llogara e delle spiagge della Riviera. Si arriva dalla superstrada da Fier, in traghetto dall\'Italia o in transito verso sud, diretti a Dhërmi e Himara, e la lunga salita del Llogara mette a dura prova freni, frizione e impianto di raffreddamento.',
				'Road Aid Europe invia soccorso stradale a Valona e lungo la costa circostante 24 ore su 24. Dalla batteria scarica sul Lungomare all\'auto surriscaldata in salita verso Llogara, chiamaci e mandiamo il tecnico o il carro attrezzi partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Valona e dintorni',
			'local'     => array(
				'Il centro di Valona, il Lungomare e la zona del porto',
				'La superstrada Fier–Valona e le strade di accesso alla città',
				'La strada costiera verso Radhimë e Orikum',
				'La strada del passo di Llogara (SH8) verso Dhërmi e la Riviera',
				'Zvërnec, la laguna di Narta e la strada a nord verso Fier',
			),
			'scenarios_title' => 'I guasti più comuni intorno a Valona',
			'scenarios' => array(
				'Surriscaldamento e problemi a freni o frizione in salita e in discesa sul passo di Llogara',
				'Batteria scarica e problemi di avviamento dopo il traghetto dall\'Italia',
				'Forature sulle strade di accesso alle spiagge intorno a Orikum e Zvërnec',
				'Incidenti e auto uscite di strada nei tratti di montagna pieni di curve',
			),
			'faq'       => array(
				array(
					'q' => 'Intervenite sul passo di Llogara?',
					'a' => 'Sì. Inviamo soccorso sulla strada del passo di Llogara tra Orikum e Dhërmi. Se resti in panne in curva, accendi le quattro frecce, mettiti dietro il guardrail se è sicuro e chiamaci indicando la tua posizione.',
				),
				array(
					'q' => 'Il soccorso stradale è disponibile 24/7 a Valona?',
					'a' => 'Sì. Road Aid Europe risponde alle chiamate e invia soccorso a Valona giorno e notte, tutti i giorni dell\'anno.',
				),
				array(
					'q' => 'Potete aiutarmi quando arrivo a Valona in traghetto?',
					'a' => 'Sì. Se l\'auto non parte o ha un problema dopo la traversata, chiamaci e mandiamo aiuto nella zona del porto o ovunque tu sia in città.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Valona a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale a Valona oppure organizzare un trasporto più lungo verso Fier, Tirana o un\'altra città a tua scelta.',
				),
			),
			'nearby_text' => array( 'Orikum', 'Dhërmi', 'Radhimë' ),
		),

		'soccorso-stradale-scutari' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-shkoder',
			'short'     => 'Scutari',
			'region'    => 'Contea di Scutari, Albania settentrionale',
			'h1'        => 'Soccorso stradale a Scutari',
			'lead'      => 'Carro attrezzi, assistenza guasti e supporto in inglese 24/7 a Scutari, intorno al lago e sulle strade verso il Montenegro e le Alpi.',
			'seo_title' => 'Soccorso Stradale Scutari 24/7 | Carro Attrezzi | Road Aid Europe',
			'meta'      => 'Auto in panne a Scutari? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e aiuto per chiavi chiuse a Scutari e Velipojë.',
			'intro'     => array(
				'Scutari (Shkodër) è la città principale dell\'Albania settentrionale e il crocevia per chi arriva dal Montenegro, scende verso Tirana o sale verso le Alpi albanesi. Le sue strade pianeggianti sono piene di biciclette e le vie d\'uscita portano in fretta a code alla frontiera, rive del lago e passi di montagna: per questo qui un guasto può capitare in contesti molto diversi.',
				'Road Aid Europe invia soccorso stradale a Scutari 24 ore su 24. Chiamaci, condividi la posizione e mandiamo il tecnico o il carro attrezzi partner più vicino. Il nostro team parla inglese, così guidatori stranieri, clienti di auto a noleggio e viaggiatori diretti a Theth o in Montenegro ricevono risposte e aggiornamenti chiari.',
			),
			'local_title' => 'Dove interveniamo a Scutari e dintorni',
			'local'     => array(
				'Il centro di Scutari, la zona pedonale intorno a Rruga Kolë Idromeno e i quartieri residenziali',
				'La strada per il castello di Rozafa e i ponti sul Buna e sul Drin',
				'La SH1 a nord verso Koplik e il valico di Hani i Hotit con il Montenegro',
				'La strada del lago verso Shirokë e Zogaj e il valico di Muriqan',
				'La strada per la spiaggia di Velipojë e la SH1 a sud verso Lezhë e Tirana',
			),
			'scenarios_title' => 'I guasti più comuni a Scutari',
			'scenarios' => array(
				'Auto che si surriscaldano o non ripartono nelle lunghe code estive alla frontiera',
				'Problemi a freni e frizione dopo la strada di montagna di ritorno da Theth',
				'Forature sulle strade di campagna intorno al lago e verso Velipojë',
				'Allagamenti invernali sulle strade basse che lasciano le auto bloccate',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 a Scutari?',
					'a' => 'Sì. Road Aid Europe risponde 24 ore su 24, 7 giorni su 7, e invia carro attrezzi e soccorso stradale a Scutari e dintorni a qualsiasi ora.',
				),
				array(
					'q' => 'Potete aiutarmi se resto in panne vicino al confine con il Montenegro?',
					'a' => 'Sì. Copriamo le strade verso Hani i Hotit e Muriqan sul lato albanese. Dicci da quale lato del confine ti trovi e a che distanza dal posto di controllo, e mandiamo aiuto o organizziamo il traino fino a Scutari.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Scutari a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina a Scutari oppure organizzare il trasporto a Tirana o in un\'altra città, se è lì che vuoi ripararla.',
				),
				array(
					'q' => 'Aiutate guidatori stranieri e auto a noleggio a Scutari?',
					'a' => 'Sì. Il nostro team parla inglese e aiuta regolarmente turisti, clienti di auto a noleggio e chi è di passaggio verso il Montenegro o le Alpi.',
				),
			),
			'nearby_text' => array( 'Koplik', 'Velipojë', 'Vau i Dejës', 'Hani i Hotit' ),
		),

		'soccorso-stradale-lezhe' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-lezhe',
			'short'     => 'Lezhë',
			'region'    => 'Contea di Lezhë, Albania settentrionale',
			'h1'        => 'Soccorso stradale a Lezhë',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Lezhë, a Shëngjin e all\'incrocio tra SH1 e A1, tra Tirana, Scutari e il Kosovo.',
			'seo_title' => 'Soccorso Stradale Lezhë 24/7 | Carro Attrezzi Shëngjin | Road Aid Europe',
			'meta'      => 'In panne a Lezhë o Shëngjin? Road Aid Europe aiuta 24/7 con carro attrezzi, avviamento batteria, forature, carburante e chiavi chiuse sulla SH1 e verso il Kosovo.',
			'intro'     => array(
				'Lezhë si trova dove la principale strada nord–sud dell\'Albania incontra le vie verso la costa e verso il Kosovo. Il traffico tra Tirana e Scutari, i villeggianti diretti alla spiaggia di Shëngjin e chi imbocca l\'autostrada Rruga e Kombit a Milot passano tutti da qui, e questo ne fa uno dei tratti più trafficati del nord.',
				'Road Aid Europe invia soccorso stradale a Lezhë 24 ore su 24. Che tu abbia la batteria scarica a Shëngjin, una foratura sulla SH1 o ti serva un traino dopo un incidente, chiamaci indicando posizione e direzione di marcia e mandiamo il partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Lezhë e dintorni',
			'local'     => array(
				'Il centro di Lezhë e la zona del Memoriale di Scanderbeg',
				'La SH1 tra Laç, Lezhë e Scutari',
				'Il porto di Shëngjin, la fascia delle spiagge e la strada per Rana e Hedhun',
				'La strada della laguna di Kune–Vain e la spiaggia di Tale',
				'Lo svincolo di Milot e l\'inizio dell\'autostrada A1 verso Kukës e il Kosovo',
			),
			'scenarios_title' => 'Situazioni tipiche a Lezhë',
			'scenarios' => array(
				'Guasti e piccoli incidenti nel traffico intenso sulla SH1',
				'Batteria scarica e chiavi chiuse in auto nei parcheggi della spiaggia di Shëngjin',
				'Surriscaldamento all\'inizio della lunga salita sulla A1 verso Kukës',
				'Forature sulle strade di accesso alle spiagge e sulle stradine di campagna',
			),
			'faq'       => array(
				array(
					'q' => 'Il soccorso stradale è disponibile 24/7 a Lezhë?',
					'a' => 'Sì. Puoi chiamare Road Aid Europe a qualsiasi ora. Inviamo soccorso a Lezhë, Shëngjin e sulle strade principali intorno giorno e notte.',
				),
				array(
					'q' => 'Cosa devo fare se resto in panne sulla SH1 vicino a Lezhë?',
					'a' => 'Accosta il più possibile in sicurezza, accendi le quattro frecce, indossa il giubbotto catarifrangente, posiziona il triangolo e chiamaci indicando la direzione di marcia e la località o il punto di riferimento più vicino.',
				),
				array(
					'q' => 'Coprite la spiaggia di Shëngjin?',
					'a' => 'Sì. Shëngjin e le spiagge vicine fanno parte della nostra zona di servizio di Lezhë, compresi il porto e i parcheggi delle spiagge.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Lezhë a Tirana o Scutari?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale oppure organizzare il trasporto a Tirana, Scutari o in un\'altra città a tua scelta.',
				),
			),
			'nearby_text' => array( 'Shëngjin', 'Milot', 'Laç', 'Rubik' ),
		),

		'soccorso-stradale-theth' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-theth',
			'short'     => 'Theth',
			'region'    => 'Alpi albanesi, contea di Scutari',
			'h1'        => 'Soccorso stradale a Theth',
			'lead'      => 'Assistenza guasti e carro attrezzi sulla strada di montagna verso il Parco Nazionale di Theth, da Koplik e Boga attraverso il passo di Qafa e Thorës.',
			'seo_title' => 'Soccorso Stradale Theth | Carro Attrezzi Alpi Albanesi | Road Aid Europe',
			'meta'      => 'Problemi con l\'auto sulla strada per Theth? Road Aid Europe interviene 24/7 con traino, forature, batteria scarica e recupero tra Scutari, Boga e il parco di Theth.',
			'intro'     => array(
				'Theth è una delle mete più visitate delle Alpi albanesi, e il viaggio per arrivarci fa parte dell\'avventura. La strada sale dalla pianura di Scutari attraverso Koplik e Boga fino al passo di Qafa e Thorës, poi scende a tornanti stretti nella valle. Oggi è asfaltata, ma è ripida, stretta in alcuni punti e lontana dall\'officina più vicina.',
				'Road Aid Europe invia mezzi di recupero sulla strada per Theth e nella zona del parco nazionale. Viste le distanze, i soccorsi impiegano più tempo che in città: chiamaci il prima possibile e condividi la posizione finché hai segnale. Mandiamo il mezzo adatto più vicino e organizziamo il traino fino a Scutari se l\'auto non si ripara sul posto.',
			),
			'local_title' => 'Dove interveniamo sul percorso per Theth',
			'local'     => array(
				'La SH1 da Scutari a Koplik e la deviazione verso Boga',
				'Il villaggio di Boga e la salita al passo di Qafa e Thorës',
				'La discesa a tornanti nella valle di Theth',
				'Il villaggio di Theth, i parcheggi delle guesthouse e le strade verso il sentiero dell\'Occhio Azzurro e Grunas',
				'Il tratto lungo la riva del lago di Scutari all\'inizio del percorso',
			),
			'scenarios_title' => 'I problemi più comuni sulla strada per Theth',
			'scenarios' => array(
				'Freni surriscaldati o frizione bruciata nella lunga discesa e in salita',
				'Forature e cerchi danneggiati da sassi e bordi della strada',
				'Auto basse che strisciano o restano bloccate su parcheggi sconnessi e sterrati',
				'Neve, ghiaccio e caduta massi fuori stagione, quando il passo può chiudere',
			),
			'faq'       => array(
				array(
					'q' => 'Un carro attrezzi può arrivare a Theth?',
					'a' => 'Sì. La strada per Theth è asfaltata e i mezzi di recupero possono raggiungere la valle. L\'arrivo richiede più tempo che in città per la distanza e la strada di montagna, e quando chiami ti diamo un tempo stimato.',
				),
				array(
					'q' => 'Vicino a Theth il segnale è scarso. Cosa devo fare?',
					'a' => 'Se noti un problema, chiamaci prima di perdere il segnale e inviaci la posizione. Se sei già senza segnale, raggiungi a piedi il punto più vicino con copertura o chiedi a una guesthouse di chiamarci per te.',
				),
				array(
					'q' => 'La strada per Theth è aperta tutto l\'anno?',
					'a' => 'In inverno e all\'inizio della primavera il passo di Qafa e Thorës può essere chiuso o pericoloso per neve e ghiaccio. Controlla le condizioni prima di partire e usa gomme invernali o catene quando richiesto.',
				),
				array(
					'q' => 'Dove viene riparata l\'auto se si guasta a Theth?',
					'a' => 'A Theth non ci sono officine attrezzate, quindi le auto che non si riparano sul posto vengono di solito trainate in un\'officina di fiducia a Scutari.',
				),
			),
			'nearby_text' => array( 'Boga', 'Koplik', 'Razëm' ),
		),

		'soccorso-stradale-kukes' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-kukes',
			'short'     => 'Kukës',
			'region'    => 'Contea di Kukës, Albania nord-orientale',
			'h1'        => 'Soccorso stradale a Kukës',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Kukës e sull\'autostrada A1 Rruga e Kombit tra Durazzo e il valico di Morinë con il Kosovo.',
			'seo_title' => 'Soccorso Stradale Kukës 24/7 | Carro Attrezzi A1 | Road Aid Europe',
			'meta'      => 'In panne a Kukës o sulla A1 verso il Kosovo? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma e carburante a Kukës, Kalimash e Morinë.',
			'intro'     => array(
				'Kukës è la porta tra l\'Albania e il Kosovo. L\'autostrada A1, conosciuta come Rruga e Kombit, collega la costa al valico di Morinë con lunghe salite, gallerie e tratti di montagna isolati. In estate è molto trafficata da emigrati in visita e vacanzieri, e in inverno può essere fredda e innevata.',
				'Road Aid Europe invia soccorso stradale a Kukës e sulla A1 24 ore su 24. Se resti in panne in autostrada, chiamaci indicando la direzione di marcia e la galleria, l\'uscita o il cartello chilometrico più vicino, e mandiamo il carro attrezzi o il tecnico partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Kukës e dintorni',
			'local'     => array(
				'La città di Kukës, la riva del lago e la zona dei ponti sul Drin',
				'L\'autostrada A1 tra Milot, Rrëshen, Kalimash e Kukës',
				'La galleria di Kalimash e i tratti di montagna della Rruga e Kombit',
				'Il valico di Morinë con il Kosovo',
				'Le strade verso Has, Krumë e Tropojë',
			),
			'scenarios_title' => 'I guasti più comuni intorno a Kukës',
			'scenarios' => array(
				'Surriscaldamento nelle lunghe salite della A1 d\'estate',
				'Auto che si spengono in coda al valico di Morinë',
				'Batteria scarica e problemi al diesel nelle fredde mattine d\'inverno',
				'Viaggi lunghi in cui l\'auto va trainata fino a un\'officina in città',
			),
			'faq'       => array(
				array(
					'q' => 'Coprite l\'autostrada A1 (Rruga e Kombit) verso il Kosovo?',
					'a' => 'Sì. Inviamo soccorso lungo la A1 tra Milot e il valico di Morinë, compresi la galleria e i tratti di montagna intorno a Kalimash.',
				),
				array(
					'q' => 'Cosa devo comunicarvi se resto in panne sulla A1?',
					'a' => 'Indicaci la direzione di marcia, l\'uscita, la galleria o il cippo chilometrico più vicino e il tipo di auto. Se puoi, inviaci la posizione dal telefono. Mentre aspetti, resta dietro il guardrail.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Kukës a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina a Kukës oppure organizzare un trasporto più lungo verso Tirana, Durazzo o un\'altra città.',
				),
				array(
					'q' => 'Il vostro servizio a Kukës è attivo di notte e in inverno?',
					'a' => 'Sì. Rispondiamo 24/7 tutto l\'anno. Con neve o ghiaccio i tempi di arrivo possono allungarsi, e ti teniamo aggiornato mentre i soccorsi sono in viaggio.',
				),
			),
			'nearby_text' => array( 'Morinë', 'Kalimash', 'Krumë', 'Tropojë' ),
		),

		'soccorso-stradale-elbasan' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-elbasan',
			'short'     => 'Elbasan',
			'region'    => 'Contea di Elbasan, Albania centrale',
			'h1'        => 'Soccorso stradale a Elbasan',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Elbasan, sulla strada Tirana–Elbasan e sul percorso verso est fino al lago di Ocrida e alla Macedonia del Nord.',
			'seo_title' => 'Soccorso Stradale Elbasan 24/7 | Carro Attrezzi | Road Aid Europe',
			'meta'      => 'Ti serve un carro attrezzi a Elbasan? Road Aid Europe interviene 24/7 con traino, avviamento batteria, cambio gomma, carburante e chiavi chiuse a Elbasan e dintorni.',
			'intro'     => array(
				'Elbasan è una delle principali città dell\'Albania centrale e una tappa chiave sull\'antica Via Egnatia. Ci passa chi va da Tirana verso il lago di Ocrida, Pogradec, Coriza e il valico di Qafë Thanë con la Macedonia del Nord, e la città stessa ha strade trafficate e una grande zona industriale con un intenso traffico di camion.',
				'Road Aid Europe invia soccorso stradale a Elbasan 24 ore su 24. Chiamaci con la tua posizione e mandiamo il carro attrezzi o il tecnico partner più vicino, che tu sia in centro, sulla strada per Tirana o in viaggio verso est lungo la valle dello Shkumbin.',
			),
			'local_title' => 'Dove interveniamo a Elbasan e dintorni',
			'local'     => array(
				'Il centro di Elbasan, la zona del castello e i quartieri residenziali',
				'La strada Tirana–Elbasan, compreso il tratto in galleria',
				'La strada della valle dello Shkumbin verso est fino a Librazhd e al valico di Qafë Thanë',
				'La zona industriale e la strada per Cërrik e Gramsh',
				'La strada verso ovest per Peqin e la costa',
			),
			'scenarios_title' => 'I guasti più comuni a Elbasan',
			'scenarios' => array(
				'Surriscaldamento in salita tra Tirana ed Elbasan',
				'Forature e cerchi danneggiati su strade trafficate con molti camion',
				'Auto che non partono dopo una sosta sotto il sole estivo',
				'Incidenti sulle strade principali dopo i quali l\'auto non può circolare',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 a Elbasan?',
					'a' => 'Sì. Road Aid Europe risponde 24 ore su 24 e invia soccorso a Elbasan e sulle strade circostanti a qualsiasi ora.',
				),
				array(
					'q' => 'Coprite la strada tra Tirana ed Elbasan?',
					'a' => 'Sì. La strada Tirana–Elbasan è uno dei percorsi su cui interveniamo più spesso, in entrambe le direzioni.',
				),
				array(
					'q' => 'Potete aiutarmi lungo la strada per il lago di Ocrida o la Macedonia del Nord?',
					'a' => 'Sì. Copriamo la strada verso est attraverso Librazhd fino al valico di Qafë Thanë e poi fino a Pogradec, sul lato albanese.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Elbasan a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale a Elbasan oppure organizzare il trasporto a Tirana o in un\'altra città.',
				),
			),
			'nearby_text' => array( 'Librazhd', 'Cërrik', 'Gramsh', 'Peqin' ),
		),

		'soccorso-stradale-korce' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-korce',
			'short'     => 'Coriza',
			'region'    => 'Contea di Coriza, Albania sud-orientale',
			'h1'        => 'Soccorso stradale a Coriza',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Coriza (Korçë), Voskopojë e Dardhë, e sulle strade verso il valico di Kapshticë con la Grecia.',
			'seo_title' => 'Soccorso Stradale Coriza 24/7 | Carro Attrezzi Coriza | Road Aid Europe',
			'meta'      => 'In panne a Coriza? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e chiavi chiuse a Coriza, Voskopojë, Dardhë e Kapshticë.',
			'intro'     => array(
				'Coriza è la città principale dell\'Albania sud-orientale, su un altopiano circondato dalle montagne. È una meta molto amata per il fine settimana e per l\'inverno, con villaggi di montagna come Voskopojë e Dardhë a poca distanza, ed è la prima grande città albanese per molti di quelli che entrano dalla Grecia a Kapshticë.',
				'Road Aid Europe invia soccorso stradale a Coriza 24 ore su 24. Qui gli inverni sono freddi e nevosi, quindi batterie scariche, auto che non partono e strade di montagna scivolose sono frequenti. Chiamaci con la tua posizione e mandiamo il tecnico o il carro attrezzi partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Coriza e dintorni',
			'local'     => array(
				'Il centro di Coriza, la zona del Vecchio Bazar e i quartieri residenziali',
				'Le strade di montagna verso Voskopojë e Dardhë',
				'La strada per Bilisht e il valico di Kapshticë con la Grecia',
				'La SH3 a nord verso Maliq e Pogradec',
				'La SH75 a sud verso Ersekë e Leskovik',
			),
			'scenarios_title' => 'I guasti più comuni a Coriza',
			'scenarios' => array(
				'Batteria scarica e auto che non partono nelle fredde mattine d\'inverno',
				'Auto bloccate o che slittano sulle strade innevate verso Voskopojë e Dardhë',
				'Forature sulle strade di montagna e di paese',
				'Guasti dopo lunghi viaggi dalla Grecia o da Tirana',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale a Coriza in inverno?',
					'a' => 'Sì. Lavoriamo 24/7 tutto l\'anno. Con neve e ghiaccio l\'arrivo può richiedere più tempo, soprattutto nei villaggi di montagna, e ti teniamo aggiornato mentre i soccorsi sono in viaggio.',
				),
				array(
					'q' => 'Potete aiutarmi sulla strada per Voskopojë o Dardhë?',
					'a' => 'Sì. Entrambi i villaggi fanno parte della nostra zona di servizio di Coriza. Condividi la posizione esatta, perché su alcune strade la segnaletica è scarsa.',
				),
				array(
					'q' => 'Coprite il valico di Kapshticë con la Grecia?',
					'a' => 'Sì. Copriamo la strada che passa per Bilisht fino al valico di Kapshticë, sul lato albanese.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Coriza a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina a Coriza oppure organizzare un trasporto più lungo verso Tirana o un\'altra città.',
				),
			),
			'nearby_text' => array( 'Voskopojë', 'Dardhë', 'Bilisht', 'Ersekë' ),
		),

		'soccorso-stradale-pogradec' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-pogradec',
			'short'     => 'Pogradec',
			'region'    => 'Lago di Ocrida, contea di Coriza',
			'h1'        => 'Soccorso stradale a Pogradec',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Pogradec, lungo la riva del lago di Ocrida e sulle strade verso la Macedonia del Nord e Coriza.',
			'seo_title' => 'Soccorso Stradale Pogradec 24/7 | Carro Attrezzi | Road Aid Europe',
			'meta'      => 'Auto in panne a Pogradec? Road Aid Europe offre 24/7 carro attrezzi, avviamento batteria, forature, carburante e chiavi chiuse sul lago di Ocrida e Qafë Thanë.',
			'intro'     => array(
				'Pogradec si affaccia sulla riva meridionale del lago di Ocrida ed è una delle mete lacustri preferite dagli albanesi. In estate il lungolago, Drilon e Tushemisht si riempiono di visitatori, e la città è un punto di passaggio per chi va o torna dalla Macedonia del Nord.',
				'Road Aid Europe invia soccorso stradale a Pogradec 24 ore su 24. Che l\'auto non parta davanti a un ristorante sul lago, che tu abbia forato sulla strada per Tushemisht o che ti serva un traino lungo la strada per Coriza, chiamaci e mandiamo il partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Pogradec e dintorni',
			'local'     => array(
				'Il centro di Pogradec e il lungolago',
				'La strada del lago verso Drilon, Tushemisht e il confine con la Macedonia del Nord vicino a San Naum',
				'La SH3 a nord lungo il lago fino a Lin e al valico di Qafë Thanë',
				'La SH3 a sud verso Maliq e Coriza',
				'Villaggi e case vacanza lungo la riva del lago',
			),
			'scenarios_title' => 'Situazioni tipiche a Pogradec',
			'scenarios' => array(
				'Batteria scarica e chiavi chiuse in auto nei parcheggi sul lago',
				'Guasti nel traffico estivo verso la frontiera con la Macedonia del Nord',
				'Forature sulle strade di paese intorno al lago',
				'Problemi di avviamento a freddo in inverno',
			),
			'faq'       => array(
				array(
					'q' => 'Il soccorso stradale è disponibile 24/7 a Pogradec?',
					'a' => 'Sì. Puoi chiamare Road Aid Europe a qualsiasi ora e inviamo soccorso a Pogradec e lungo la riva del lago giorno e notte.',
				),
				array(
					'q' => 'Coprite i valichi di frontiera con la Macedonia del Nord?',
					'a' => 'Sì. Copriamo il lato albanese delle strade verso Qafë Thanë e Tushemisht.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Pogradec a Coriza o Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale oppure organizzare il trasporto a Coriza, Tirana o in un\'altra città.',
				),
				array(
					'q' => 'Aiutate i turisti a Pogradec?',
					'a' => 'Sì. Il nostro team parla inglese e aiuta visitatori, clienti di auto a noleggio e guidatori provenienti dall\'estero.',
				),
			),
			'nearby_text' => array( 'Tushemisht', 'Drilon', 'Lin', 'Qafë Thanë' ),
		),

		'soccorso-stradale-berat' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-berat',
			'short'     => 'Berat',
			'region'    => 'Contea di Berat, Albania centrale',
			'h1'        => 'Soccorso stradale a Berat',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Berat, sulla strada del castello e sui percorsi verso Fier, Kuçovë e il canyon dell\'Osum.',
			'seo_title' => 'Soccorso Stradale Berat 24/7 | Carro Attrezzi Berat | Road Aid Europe',
			'meta'      => 'In panne a Berat? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e chiavi chiuse a Berat, al castello e verso l\'Osum.',
			'intro'     => array(
				'Berat, la "città dalle mille finestre" patrimonio UNESCO, è una delle località più visitate dell\'Albania. I suoi quartieri storici di Mangalem e Gorica sorgono su pendii ripidi, e la strada acciottolata che sale al castello è una vera prova per frizione e freni. Molti visitatori proseguono poi verso il canyon dell\'Osum o il monte Tomorr su strade più strette.',
				'Road Aid Europe invia soccorso stradale a Berat 24 ore su 24. Chiamaci con la tua posizione, che tu sia sotto il castello, nel parcheggio di un hotel o sulla strada per Çorovodë, e mandiamo il tecnico o il carro attrezzi partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Berat e dintorni',
			'local'     => array(
				'Il centro di Berat, Mangalem, Gorica e il viale lungo il fiume',
				'La ripida strada acciottolata che sale al castello di Berat',
				'La strada per Ura Vajgurore, Kuçovë e Lushnjë',
				'La SH72 verso Fier e la costa',
				'La strada verso sud-est per Çorovodë e il canyon dell\'Osum',
			),
			'scenarios_title' => 'I guasti più comuni a Berat',
			'scenarios' => array(
				'Problemi a frizione e freni sulla ripida strada del castello',
				'Auto che si surriscaldano nel traffico e nel caldo estivo',
				'Forature sulle strade dissestate verso il canyon dell\'Osum e il monte Tomorr',
				'Piccoli urti e chiavi chiuse in auto nelle vie strette e nei parcheggi angusti',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 a Berat?',
					'a' => 'Sì. Road Aid Europe risponde 24/7 e invia soccorso a Berat e dintorni a qualsiasi ora.',
				),
				array(
					'q' => 'Potete aiutarmi sulla strada che sale al castello di Berat?',
					'a' => 'Sì. Dicci in che punto della strada del castello ti trovi. Se l\'auto non può circolare in sicurezza, organizziamo un recupero adatto per riportarla a valle.',
				),
				array(
					'q' => 'Coprite la zona del canyon dell\'Osum?',
					'a' => 'Sì. Inviamo soccorso sulla strada per Çorovodë e il canyon. L\'arrivo richiede più tempo che in città per via della distanza.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Berat a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale a Berat oppure organizzare il trasporto a Tirana, Fier o in un\'altra città.',
				),
			),
			'nearby_text' => array( 'Kuçovë', 'Ura Vajgurore', 'Çorovodë', 'Lushnjë' ),
		),

		'soccorso-stradale-fier' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-fier',
			'short'     => 'Fier',
			'region'    => 'Contea di Fier, Albania sud-occidentale',
			'h1'        => 'Soccorso stradale a Fier',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 a Fier e sulle strade principali verso Valona, Tirana, Berat e il sud.',
			'seo_title' => 'Soccorso Stradale Fier 24/7 | Carro Attrezzi Fier | Road Aid Europe',
			'meta'      => 'Ti serve un carro attrezzi a Fier? Road Aid Europe interviene 24/7 con traino, avviamento batteria, cambio gomma, carburante e chiavi chiuse a Fier, Lushnjë e Patos.',
			'intro'     => array(
				'Fier è il principale nodo stradale dell\'Albania sud-occidentale. Qui il traffico da Tirana e Durazzo si divide verso Valona e la Riviera, verso Berat e verso il sud passando per Tepelenë e Argirocastro. La città è anche vicina all\'antica Apollonia e alle spiagge di Seman e Divjakë.',
				'Road Aid Europe invia soccorso stradale a Fier 24 ore su 24. Se resti in panne in città, sulla circonvallazione o su una delle strade principali in uscita da Fier, chiamaci indicando posizione e direzione di marcia e mandiamo il carro attrezzi o il tecnico partner più vicino.',
			),
			'local_title' => 'Dove interveniamo a Fier e dintorni',
			'local'     => array(
				'Il centro di Fier e la circonvallazione',
				'La strada a nord verso Lushnjë, Rrogozhinë, Durazzo e Tirana',
				'La strada Fier–Valona',
				'Le strade verso Patos, Roskovec, Ballsh e Berat',
				'Apollonia, la spiaggia di Seman e la zona di Divjakë–Karavasta',
			),
			'scenarios_title' => 'I guasti più comuni intorno a Fier',
			'scenarios' => array(
				'Guasti e incidenti a incroci e rotatorie trafficati',
				'Surriscaldamento nel traffico estivo diretto verso la costa',
				'Forature sulle strade di campagna e sugli sterrati di accesso alle spiagge',
				'Viaggi lunghi in cui l\'auto va trainata fino a un\'officina',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 a Fier?',
					'a' => 'Sì. Rispondiamo 24 ore su 24 e inviamo soccorso a Fier e sulle strade circostanti a qualsiasi ora.',
				),
				array(
					'q' => 'Coprite la strada tra Fier e Valona?',
					'a' => 'Sì. La strada Fier–Valona fa parte della nostra copertura abituale, in entrambe le direzioni.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Fier a Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale a Fier oppure organizzare il trasporto a Tirana, Durazzo o in un\'altra città.',
				),
				array(
					'q' => 'Aiutate i guidatori stranieri a Fier?',
					'a' => 'Sì. Il nostro team parla inglese e aiuta regolarmente turisti e clienti di auto a noleggio di passaggio a Fier.',
				),
			),
			'nearby_text' => array( 'Lushnjë', 'Patos', 'Ballsh', 'Divjakë' ),
		),

		'soccorso-stradale-argirocastro' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-gjirokaster',
			'short'     => 'Argirocastro',
			'region'    => 'Contea di Argirocastro, Albania meridionale',
			'h1'        => 'Soccorso stradale ad Argirocastro',
			'lead'      => 'Carro attrezzi e assistenza guasti 24/7 ad Argirocastro (Gjirokastër), nella valle del Drino e sulla strada verso il valico di Kakavijë con la Grecia.',
			'seo_title' => 'Soccorso Stradale Argirocastro 24/7 | Carro Attrezzi | Road Aid Europe',
			'meta'      => 'In panne ad Argirocastro? Road Aid Europe invia 24/7 carro attrezzi, avviamento batteria, cambio gomma, carburante e chiavi chiuse in città, a Kakavijë e sul Drino.',
			'intro'     => array(
				'Argirocastro è una città di pietra patrimonio UNESCO, sui pendii che dominano la valle del Drino. I suoi vicoli ripidi e acciottolati salgono al castello e al vecchio bazar, mentre la strada principale più in basso porta al valico di Kakavijë, la frontiera più trafficata tra Albania e Grecia. Molti automobilisti la attraversano anche diretti a Saranda e all\'Occhio Azzurro.',
				'Road Aid Europe invia soccorso stradale ad Argirocastro 24 ore su 24. Chiamaci con la tua posizione, che tu sia nella città vecchia, sulla SH4 o in coda alla frontiera, e mandiamo il carro attrezzi o il tecnico partner più vicino.',
			),
			'local_title' => 'Dove interveniamo ad Argirocastro e dintorni',
			'local'     => array(
				'La città vecchia, il bazar e la strada che sale al castello di Argirocastro',
				'La città nuova e la SH4 lungo la valle del Drino',
				'Il valico di Kakavijë con la Grecia',
				'La strada a nord verso Tepelenë e la valle della Vjosa',
				'La strada del passo di Muzinë verso l\'Occhio Azzurro e Saranda, e la strada per Libohovë',
			),
			'scenarios_title' => 'I guasti più comuni ad Argirocastro',
			'scenarios' => array(
				'Problemi a frizione e freni sulle ripide strade acciottolate',
				'Auto che slittano sulla pietra bagnata o faticano nelle curve strette della città vecchia',
				'Auto che si surriscaldano o non ripartono in coda alla frontiera di Kakavijë',
				'Forature e guasti sulla lunga strada che percorre la valle',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale 24/7 ad Argirocastro?',
					'a' => 'Sì. Road Aid Europe risponde 24/7 e invia soccorso ad Argirocastro e nella valle del Drino a qualsiasi ora.',
				),
				array(
					'q' => 'Potete aiutarmi vicino al valico di Kakavijë?',
					'a' => 'Sì. Copriamo il lato albanese della strada verso Kakavijë. Dicci da quale lato del posto di controllo ti trovi, così possiamo mandare aiuto nel punto giusto.',
				),
				array(
					'q' => 'Potete aiutarmi nei vicoli stretti della città vecchia?',
					'a' => 'Sì. Indicaci la via esatta o il punto di riferimento più vicino. Se un carro attrezzi grande non riesce a raggiungerti, mandiamo un mezzo più piccolo o spostiamo l\'auto in un punto dove può essere recuperata.',
				),
				array(
					'q' => 'Potete trainare l\'auto da Argirocastro a Saranda o Tirana?',
					'a' => 'Sì. Possiamo portarla in un\'officina locale oppure organizzare il trasporto a Saranda, Tirana o in un\'altra città.',
				),
			),
			'nearby_text' => array( 'Tepelenë', 'Kakavijë', 'Libohovë', 'Delvina' ),
		),

		'soccorso-stradale-permet' => array(
			'lang'      => 'it',
			'source'    => 'roadside-assistance-permet',
			'short'     => 'Përmet',
			'region'    => 'Valle della Vjosa, contea di Argirocastro',
			'h1'        => 'Soccorso stradale a Përmet',
			'lead'      => 'Carro attrezzi e assistenza guasti a Përmet, nella valle della Vjosa e sulla strada di montagna tra Tepelenë, Leskovik e Coriza.',
			'seo_title' => 'Soccorso Stradale Përmet 24/7 | Carro Attrezzi Vjosa | Road Aid Europe',
			'meta'      => 'In panne a Përmet o nella valle della Vjosa? Road Aid Europe interviene 24/7 con traino, forature, batteria scarica e carburante verso Bënjë, Leskovik e Coriza.',
			'intro'     => array(
				'Përmet è una piccola città sul fiume Vjosa, nota per le terme di Bënjë, il rafting e i paesaggi montani della catena del Nemërçka. La strada segue il fiume attraverso la gola di Këlcyrë e prosegue come strada di montagna tortuosa verso Leskovik, Ersekë e Coriza, con lunghi tratti tra un centro abitato e l\'altro.',
				'Road Aid Europe invia soccorso stradale a Përmet e nella valle della Vjosa. Viste le distanze, l\'arrivo richiede più tempo che in città: chiamaci presto e condividi la posizione. Se l\'auto non si ripara sul posto, organizziamo il traino fino a un\'officina in una città più grande.',
			),
			'local_title' => 'Dove interveniamo a Përmet e dintorni',
			'local'     => array(
				'Il centro di Përmet e il lungofiume',
				'La strada da Tepelenë attraverso la gola di Këlcyrë',
				'La strada per le terme di Bënjë e il canyon di Lengarica',
				'La strada di montagna verso sud-est per Leskovik e il valico di Çarshovë con la Grecia',
				'La SH75 proseguendo verso Ersekë e Coriza',
			),
			'scenarios_title' => 'I problemi più comuni intorno a Përmet',
			'scenarios' => array(
				'Forature sugli sterrati verso Bënjë e gli accessi al fiume',
				'Surriscaldamento e usura dei freni sulla strada di montagna verso Leskovik',
				'Guasti lontano dall\'officina più vicina che richiedono il traino',
				'Carburante agli sgoccioli su lunghi tratti senza distributori',
			),
			'faq'       => array(
				array(
					'q' => 'Offrite soccorso stradale a Përmet?',
					'a' => 'Sì. Rispondiamo 24/7 e inviamo soccorso a Përmet e nella valle della Vjosa. L\'arrivo richiede più tempo che in città, e quando chiami ti diamo una stima.',
				),
				array(
					'q' => 'Potete aiutarmi sulla strada per le terme di Bënjë?',
					'a' => 'Sì. Condividi la posizione esatta, perché l\'ultimo tratto di strada è stretto e in parte sterrato.',
				),
				array(
					'q' => 'Coprite la strada di montagna tra Përmet e Coriza?',
					'a' => 'Sì. Copriamo la SH75 passando per Leskovik ed Ersekë fino a Coriza.',
				),
				array(
					'q' => 'Dove viene riparata l\'auto se si guasta vicino a Përmet?',
					'a' => 'Le piccole riparazioni si possono fare sul posto. Per riparazioni più importanti trainiamo l\'auto in un\'officina ad Argirocastro, a Coriza o in un\'altra città a tua scelta.',
				),
			),
			'nearby_text' => array( 'Këlcyrë', 'Bënjë', 'Leskovik', 'Tepelenë' ),
		),
	);
}
