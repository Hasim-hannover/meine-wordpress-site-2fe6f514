<?php
/**
 * Meta-Ads-Betreuung für PV-Betriebe: Route-Erkennung und Inhalte.
 *
 * Template (page-meta-ads-solar-betreuung.php), Schema (org-schema.php) und
 * Kontaktseite lesen dieselben Bezeichnungen aus dieser Datei. Zahlen des
 * Referenzfalls kommen ausschließlich aus inc/canon/e3-proof-canon.php,
 * Kontaktwege und Antwortzeit aus inc/canon/messaging-canon.php.
 *
 * Die Seite verkauft laufende Kampagnenbetreuung auf Facebook und Instagram.
 * Sie führt bewusst nicht zum Solar-Marktcheck: Wer schon Anzeigen schaltet,
 * bespricht seine Kampagnen im Kontaktfokus meta_ads_betreuung.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Slug der Route. */
const HU_META_ADS_SOLAR_SLUG = 'meta-ads-solar-betreuung';

/** Kontaktfokus, der nur von dieser Seite aus gesetzt wird. */
const HU_META_ADS_SOLAR_FOCUS = 'meta_ads_betreuung';

/**
 * Whether the current request renders the Meta-Ads page.
 *
 * @return bool
 */
function hu_is_meta_ads_solar_page() {
	return is_page( HU_META_ADS_SOLAR_SLUG ) || is_page_template( 'page-' . HU_META_ADS_SOLAR_SLUG . '.php' );
}

/**
 * Kontakt-URL der Seite: Projektanfrage mit eigenem Fokus.
 *
 * @return string
 */
function hu_meta_ads_solar_contact_url() {
	return hu_get_contact_intake_url( 'project', HU_META_ADS_SOLAR_FOCUS );
}

/**
 * Sechs Fragen des Übergabeprotokolls.
 *
 * Eigentum, Zugriff und Nutzungsrechte bleiben getrennt markiert. Kein Punkt
 * verspricht pauschale Übertragbarkeit oder unterstellt automatischen
 * Datenverlust.
 *
 * @return array<int, array{id: string, question: string, hint: string, tags: string[]}>
 */
function hu_meta_ads_solar_handover_items() {
	return [
		[
			'id'       => 'rechte',
			'question' => 'Wer hat Verwaltungsrechte für Business-Portfolio, Werbekonto, Facebook-Seite und Instagram-Konto?',
			'hint'     => 'Mindestens eine Person aus Ihrem Betrieb sollte überall selbst Admin sein, nicht nur die Agentur.',
			'tags'     => [ 'Eigentum', 'Zugriff' ],
		],
		[
			'id'       => 'zahlung',
			'question' => 'Welche Zahlungsart hängt am Werbekonto, wer bekommt die Rechnungen und wer gibt Budget frei?',
			'hint'     => 'Läuft die Zahlung über die Agentur, klären Sie, ab wann Ihre eigene Zahlungsart hinterlegt ist.',
			'tags'     => [ 'Eigentum' ],
		],
		[
			'id'       => 'daten',
			'question' => 'Welche Datenquellen, Zielgruppen und Kampagnen können Sie mit Ihren eigenen Rechten weiter nutzen?',
			'hint'     => 'Pixel, Datensätze und Zielgruppen liegen manchmal im Business-Portfolio der Agentur. Ob Sie sie weiter nutzen können, hängt davon ab, ob sie mit Ihrem Portfolio geteilt sind.',
			'tags'     => [ 'Zugriff', 'Nutzungsrechte' ],
		],
		[
			'id'       => 'anfragen',
			'question' => 'Wo landen Formularanfragen heute, und wer prüft, dass sie bei Ihrem Vertrieb ankommen?',
			'hint'     => 'Zum Beispiel Meta-Formular, Website-Formular, Postfach oder CRM. Nach der Übergabe sollte eine Testanfrage den ganzen Weg durchlaufen.',
			'tags'     => [ 'Zugriff' ],
		],
		[
			'id'       => 'motive',
			'question' => 'Wo liegen Motive und Quelldateien, und wer hat welche Nutzungsrechte daran?',
			'hint'     => 'Klären Sie getrennt, wer die Fotos gemacht und wer die Grafiken gestaltet hat, und was der Vertrag mit der Agentur dazu sagt.',
			'tags'     => [ 'Eigentum', 'Nutzungsrechte' ],
		],
		[
			'id'       => 'bestaetigung',
			'question' => 'Wer bestätigt die Übergabe, bevor Zugriffe der Agentur entfallen?',
			'hint'     => 'Alte Zugänge sollten erst enden, wenn die neuen funktionieren und eine Testanfrage durchgelaufen ist.',
			'tags'     => [ 'Zugriff' ],
		],
	];
}

/**
 * Technische Herleitung des Monatsberichts: woher die Zahlen kommen.
 *
 * @return array<int, array{label: string, text: string}>
 */
function hu_meta_ads_solar_data_notes() {
	return [
		[
			'label' => 'Datenherkunft',
			'text'  => 'Die Zahlen kommen aus drei Quellen: Werbeanzeigenmanager, Website und Ihrem CRM oder Ihrer Anfrageliste. Im Bericht steht bei jeder Zahl, woher sie stammt.',
		],
		[
			'label' => 'Pixel und Conversions API',
			'text'  => 'Der Meta-Pixel meldet eine Anfrage aus dem Browser, die Conversions API zusätzlich von Ihrem Server. So kommt das Signal auch an, wenn der Browser es nicht zuverlässig sendet. Beide Wege richten sich nach der Einwilligung Ihrer Besucher.',
		],
		[
			'label' => 'Zuordnung zu Kampagnen',
			'text'  => 'Jede Anfrage trägt Kampagne und Motiv mit, aus denen sie kam. Fehlt die Angabe, steht die Anfrage im Bericht als nicht zugeordnet. Geschätzt wird nichts.',
		],
		[
			'label' => 'Rückmeldung aus dem CRM',
			'text'  => 'Ob eine Anfrage ins Gebiet passt und ob ein Termin daraus wurde, weiß nur Ihr Vertrieb. Diese Rückmeldung kommt aus dem CRM oder aus einer einfachen Liste und kann als Signal an Meta zurückgehen.',
		],
		[
			'label' => 'Keine Doppelzählung',
			'text'  => 'Browser und Server melden dieselbe Anfrage mit derselben Ereignis-ID, Meta zählt sie einmal. Im Bericht zählt jede Person einmal, auch wenn sie zweimal schreibt.',
		],
	];
}
