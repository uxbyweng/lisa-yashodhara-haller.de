<?php
/**
 * Publikationsliste (Relaunch v01). Quelle: publications/index.php (alte Seite), Stand 27.11.2026.
 * type: buch | beitrag | transfer | rezension | bericht. Reihenfolge = Anzeigereihenfolge (Jahre absteigend).
 * Pflege: neue Einträge oben im jeweiligen Jahr einfügen. 'oa' => true markiert Open Access.
 * 'cover' = Dateiname ohne Endung in images/v01/publications/ (WebP, 208 × 294 px, Seitenverhältnis 48:68); fehlt er, zeigt die Seite default.svg.
 * Beiträge in Sammelbänden tragen das Cover des Bandes. Cover von den Verlagsseiten bzw. der DNB (Stand 05.12.2026).
 * 'id' = feste Sprungadresse (/v01/publications/#<id>), auf die Startseite und Bücher-Kacheln verlinken; nicht ändern, sonst brechen Links.
 */
return array (
  0 => 
  array (
    'y' => 2026,
    'id' => 'familie-sorge-und-recht',
    'type' => 'buch',
    'authors' => 'Felix Gallinger, Julia Böcker, Manuel Bolz, Maya Halatcheva-Trapp, Lisa Yashodhara Haller (Hrsg.)',
    'title' => 'Familie, Sorge und Recht. Theoretische und empirische Verhältnisbestimmungen',
    'source' => 'Bielefeld: transcript',
    'href' => 'https://doi.org/10.14361/9783839473696',
    'cover' => 'familie-sorge-und-recht',
    'oa' => true,
  ),
  1 => 
  array (
    'y' => 2026,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Geld, Geschlecht und soziale Sicherung: Selektive Emanzipation in der Familienpolitik seit dem Siebten Familienbericht',
    'source' => 'In: Archiv für Wissenschaft und Praxis der Sozialen Arbeit, Heft 4/2026',
    'href' => 'https://www.deutscher-verein.de/shop/produktdetail/archiv-42026-20-jahre-siebter-familienbericht-familienpolitik-auf-dem-pruefstand/',
    'cover' => 'dv-archiv-4-2026',
  ),
  2 => 
  array (
    'y' => 2026,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Wenn Recht Mütter adressiert. Zur sozialen Herstellung von Geschlecht in elternbezogenen Beratungskontexten',
    'source' => 'In: Sozial Extra, 50 (4)',
    'href' => 'https://doi.org/10.1007/s12054-026-00890-9',
    'cover' => 'sozial-extra',
  ),
  3 => 
  array (
    'y' => 2026,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Wie Recht zur Praxis wird. Eine Problemskizze zur geschlechtlichen Übersetzung von Recht in der Kinder- und Jugendhilfe',
    'source' => 'In: Gallinger, Felix; Böcker, Julia; Bolz, Manuel; Halatcheva-Trapp, Maya; Haller, Lisa Yashodhara (Hrsg.): Familie, Sorge und Recht. Theoretische und empirische Verhältnisbestimmungen. Bielefeld: transcript',
    'href' => 'https://doi.org/10.14361/9783839473696',
    'cover' => 'familie-sorge-und-recht',
  ),
  // 4: Kahlert-Beitrag „Paradoxien staatlicher Gleichstellung …“ (Springer VS, im Erscheinen) am 01.12.2026
  // auf Wunsch von Lisa entfernt, noch nicht erschienen. Wieder aufnehmen, sobald erschienen (Daten in der Git-Historie).
  5 => 
  array (
    'y' => 2024,
    'id' => 'materialistischer-feminismus',
    'type' => 'buch',
    'authors' => 'Christina Engelmann, Lisa Yashodhara Haller (Hrsg.)',
    'title' => 'Materialistischer Feminismus – Gegenwartsanalysen zu Geschlecht im Kapitalismus',
    'source' => 'Frankfurt am Main/New York: Campus',
    'href' => 'https://www.campus.de/e-books/wissenschaft/soziologie/materialistischer_feminismus-18348.html',
    'cover' => 'materialistischer-feminismus',
  ),
  6 => 
  array (
    'y' => 2024,
    'type' => 'beitrag',
    'authors' => 'Beier, Friederike; Haller, Lisa Yashodhara',
    'title' => 'Feministischer Materialismus',
    'source' => 'In: Christine Klapeer, Johanna Leinius, Franziska Martinsen, Heike Mauer, Inga Nüthen (Hrsg.): Living Handbook Politik und Geschlecht – Politiken der Geschlechter. Opladen, Berlin, Toronto: Verlag Barbara Budrich, 109-119',
    'href' => 'https://shop.budrich.de/wp-content/uploads/2024/05/Politik%20und%20Geschlecht/PDFs/pg.2024.mffblyh.1-o.pdf',
  ),
  7 => 
  array (
    'y' => 2024,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Wenn die Verhältnisse unantastbar erscheinen - Familie als Ort von Selbstermächtigung und kollektiver Praxis',
    'source' => 'In: Broll, Mirko, Fleischmann (Hrsg.) Handeln in einer schlechten Welt. Zur Praxis der Kritik. Bertz+Fischer. S185-206',
    'href' => 'https://www.bertz-fischer.de/handeln',
    'cover' => 'handeln-schlechte-welt',
  ),
  8 => 
  array (
    'y' => 2024,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Die soziale Ungleichheit der Geschlechter: Zum Nutzen der Marx’schen Methode für die aktuelle Geschlechterforschung',
    'source' => 'In: Engelmann, Christina; Haller, Lisa Yashodhara (Hrsg.): Materialistischer Feminismus – Gegenwartsanalysen zu Geschlecht im Kapitalismus. Frankfurt am Main/New York: Campus, 103-120',
    'href' => 'https://www.campus.de/e-books/wissenschaft/soziologie/materialistischer_feminismus-18348.html',
    'cover' => 'materialistischer-feminismus',
  ),
  9 => 
  array (
    'y' => 2024,
    'type' => 'beitrag',
    'authors' => 'Engelmann, Christina, Haller, Lisa Yashodhara, Haug, Franziska, Jansen, Max',
    'title' => 'Geschlecht im Krisenhaften Kapitalismus der Gegenwart. Zur Einleitung',
    'source' => 'In: Engelmann, Christina; Haller, Lisa Yashodhara (Hrsg.): Materialistischer Feminismus – Gegenwartsanalysen zu Geschlecht im Kapitalismus. Frankfurt am Main/New York: Campus. 07-23',
    'href' => 'https://www.campus.de/e-books/wissenschaft/soziologie/materialistischer_feminismus-18348.html',
    'cover' => 'materialistischer-feminismus',
  ),
  10 => 
  array (
    'y' => 2024,
    'type' => 'beitrag',
    'authors' => 'Speck, Sarah, Haller, Lisa Yashodhara, Engelmann, Christina',
    'title' => 'Zur Aktualität Materialistischer Feminismen',
    'source' => 'In: Engelmann, Christina; Haller, Lisa Yashodhara (Hrsg.): Materialistischer Feminismus – Gegenwartsanalysen zu Geschlecht im Kapitalismus. Frankfurt am Main/New York: Campus',
    'href' => 'https://www.campus.de/e-books/wissenschaft/soziologie/materialistischer_feminismus-18348.html',
    'cover' => 'materialistischer-feminismus',
  ),
  11 => 
  array (
    'y' => 2023,
    'id' => 'materializing-feminism',
    'type' => 'buch',
    'authors' => 'Friederike Beier, Lisa Yashodhara Haller, Lea Haneberg (Hrsg.)',
    'title' => 'materializing feminism. Positionierungen zu Ökonomie, Staat und Identität',
    'source' => '3. aktualisierte Auflage, Münster: Unrast Verlag',
    'href' => 'https://unrast-verlag.de/produkt/materializing-feminism/',
    'cover' => 'materializing-feminism',
  ),
  12 => 
  array (
    'y' => 2023,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara und Amina Nolte',
    'title' => 'Reproduktionsmedizin neu denken: In-Vitro-Fertilisation und Präimplantationsdiagnostik',
    'source' => 'In: PRiNa Politiken der Reproduktion (Hrsg.): Körper, Kinder, Kassensturz. Handlungsempfehlungen für die Umsetzung des Koalitionsvertrags. Policy-Paper-Reihe des Gunda-Werner-Institut der Heinrich-Böll-Stiftung',
    'href' => 'https://www.boell.de/de/2023/09/06/reproduktionsmedizin-neu-denken',
    'cover' => 'koerper-kinder-kassensturz',
  ),
  13 => 
  array (
    'y' => 2023,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara und Katharina Wolf',
    'title' => 'Finanzierung von Familien neu denken: Kindergrundsicherung und Elterngeld',
    'source' => 'In: PRiNa Politiken der Reproduktion (Hrsg.): Körper, Kinder, Kassensturz. Handlungsempfehlungen für die Umsetzung des Koalitionsvertrags. Policy-Paper-Reihe des Gunda-Werner-Institut der Heinrich-Böll-Stiftung',
    'href' => 'https://www.gwi-boell.de/sites/default/files/2023-07/finanzierung-v-familien-neu-denken_kindergrundsicherung-u-elterngeld_vorab-21-07-2023.pdf',
  ),
  14 => 
  array (
    'y' => 2023,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara und Katharina Wolf',
    'title' => 'Elterngeld: Fehlanreiz zur Verschiebung des Kinderwunsches – Die Lohnersatzleistung in der Kritik',
    'source' => 'Gunda-Werner-Institut der Heinrich-Böll-Stiftung',
    'href' => 'https://www.gwi-boell.de/de/2023/07/21/elterngeld-fehlanreiz-zur-verschiebung-des-kinderwunsches-die-lohnersatzleistung-der',
  ),
  15 => 
  array (
    'y' => 2023,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara und Katharina Wolf',
    'title' => 'Der Mehraufwand von Familien - Kompensation und Fehlanreize der deutschen Familienpolitik',
    'source' => 'Gunda-Werner-Institut der Heinrich-Böll-Stiftung',
    'href' => 'https://gwi-boell.de/de/2023/07/21/der-mehraufwand-von-familien-kompensation-und-fehlanreize-der-deutschen-familienpolitik',
  ),
  16 => 
  array (
    'y' => 2023,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Feminismus – Frage und Antworten',
    'source' => 'Broschüre: Berliner Landeszentrale für politische Bildung',
    'href' => '/downloads/2023-05_lpb_feminismus_bf.pdf',
  ),
  17 => 
  array (
    'y' => 2023,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Kapital – Staat – Geschlecht. Eine theoretische Analyse der Vermittlungszusammenhänge',
    'source' => 'In: Friederike Beier, Lisa Yashodhara Haller, Lea Haneberg (Hrsg.): materializing feminism. Positionierungen zu Ökonomie, Staat und Identität. 3. aktualisierte Auflage, Münster: Unrast Verlag. S.61-84',
    'href' => 'https://www.researchgate.net/publication/335528968_Kapital_-_Staat_-_Geschlecht_Eine_theoretische_Analyse_der_Vermittlungszusammenhange',
    'cover' => 'materializing-feminism',
  ),
  18 => 
  array (
    'y' => 2023,
    'type' => 'beitrag',
    'authors' => 'Beier, Friederike; Haller, Lisa Yashodhara; Haneberg, Lea',
    'title' => 'Plädoyer für einen materialistischen Feminismus',
    'source' => 'In: Friederike Beier, Lisa Yashodhara Haller, Lea Haneberg (Hrsg.): materializing feminism. Positionierungen zu Ökonomie, Staat und Identität. 2. aktualisierte Auflage, Münster: Unrast Verlag. S.7-14',
    'href' => '/downloads/plaedoyer_f_einen_materialistischen_feminismus.pdf',
    'cover' => 'materializing-feminism',
  ),
  19 => 
  array (
    'y' => 2022,
    'id' => 'handbuch-feministische-perspektiven-auf-elternschaft',
    'type' => 'buch',
    'authors' => 'Lisa Yashodhara Haller, Alicia Schlender (Hrsg.)',
    'title' => 'Handbuch Feministische Perspektiven auf Elternschaft',
    'source' => 'Opladen: Barbara Budrich Verlag',
    'href' => 'https://shop.budrich.de/produkt/handbuch-feministische-perspektiven-auf-elternschaft/',
    'cover' => 'handbuch-elternschaft',
  ),
  20 => 
  array (
    'y' => 2022,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara und Alicia Schlender',
    'title' => 'Online Dossier Selbstbestimmte Elternschaft',
    'source' => 'Gunda-Werner-Institut der Heinrich-Böll-Stiftung',
    'href' => 'https://www.gwi-boell.de/de/feministische-elternschaft',
  ),
  21 => 
  array (
    'y' => 2022,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara und Alicia Schlender',
    'title' => 'Feminismus und Elternschaft: wie geht das zusammen? Genderblog des ZtG – Zentrum für transdisziplinäre Geschlechterstudien – Ergebnisse, Projekte und Debatten aus Forschung und Lehre der Gender Studies',
    'source' => 'Humboldt-Universität zu Berlin',
    'href' => 'https://genderblog.hu-berlin.de/feminismus-und-elternschaft-wie-geht-das-zusammen-ein-handbuch-versammelt-50-beitraege-zu-diesem-thema/',
  ),
  22 => 
  array (
    'y' => 2022,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Politiken der Reproduktionssicherung. Die Funktion staatlicher Interventionen für die Entstehung und Erhaltung menschlichen Lebens',
    'source' => 'In: Fröhlich, Marie; Schulz, Ronja; Wolf, Katharina (Hrsg.): Politiken der Reproduktion. Umkämpfte Forschungsperspektiven und Praxisfelder. Bielefeld: transcript, S. 83–97',
    'href' => 'https://doi.org/10.14361/9783839452721',
    'cover' => 'politiken-der-reproduktion',
  ),
  23 => 
  array (
    'y' => 2022,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara; Hefel, Johanna M.',
    'title' => 'Gleichstellung als soziale Innovation. Das familienpolitische Brettspiel als Werkzeug der Beratung',
    'source' => 'In: Soziales Kapital, 60-75',
    'href' => 'https://soziales-kapital.at/index.php/sozialeskapital/article/view/750',
  ),
  24 => 
  array (
    'y' => 2022,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara; Hefel, Johanna M.',
    'title' => 'Gleichstellung als professionelles Mandat der Sozialen Arbeit. Als zentraler gleichstellungspolitischer Akteur stehen Sozialarbeiter*innen vor besonderen Herausforderungen der Selbstreflexion',
    'source' => 'SIÖ – Fachzeitschrift für Soziale Arbeit in Österreich. Themenschwerpunkt. Professionalisierung Sozialer Arbeit, S.8-18',
    'href' => 'https://obds.at/dokumente/berufliche-identitaet-sioe-1-2022/',
    'cover' => 'sioe',
  ),
  25 => 
  array (
    'y' => 2022,
    'type' => 'beitrag',
    'authors' => 'Buschmeyer, Anna; Haller, Lisa Yashodhara',
    'title' => 'Doing Family by Doing Gender',
    'source' => 'In: Lisa Yashodhara Haller, Alicia Schlender (Hrsg.) Handbuch Feministische Perspektiven auf Elternschaft. Opladen: Barbara Budrich Verlag, 101-112',
    'href' => 'https://feministische-eltern.de/einblicke/anna-buschmeyer-lisa-yashodhara-haller-doing-family-by-doing-gender/',
    'cover' => 'handbuch-elternschaft',
  ),
  26 => 
  array (
    'y' => 2022,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Unterhalt',
    'source' => 'In: Lisa Yashodhara Haller, Alicia Schlender (Hrsg.) Handbuch Feministische Perspektiven auf Elternschaft. Opladen: Barbara Budrich Verlag, S.149-162',
    'href' => 'https://feministische-eltern.de/einblicke/lisa-yashodhara-haller-unterhalt/',
    'cover' => 'handbuch-elternschaft',
  ),
  27 => 
  array (
    'y' => 2022,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Eltern-Kind-Zuordnung',
    'source' => 'In: Lisa Yashodhara Haller, Alicia Schlender (Hrsg.) Handbuch Feministische Perspektiven auf Elternschaft. Opladen: Barbara Budrich Verlag, 127-139',
    'href' => 'https://feministische-eltern.de/einblicke/lisa-yashodhara-haller-eltern-kind-zuordnung/',
    'cover' => 'handbuch-elternschaft',
  ),
  28 => 
  array (
    'y' => 2021,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Wirkung, Einfluss und Folgen im Mehrebenendesign – Steuerungsstrategien zur elterlichen Arbeitsteilung und ihre Übersetzung',
    'source' => 'In: Femina Politica. Zeitschrift für feministische Politikwissenschaft. Heft 1/2021, S.29-42',
    'href' => 'https://www.budrich-journals.de/index.php/feminapolitica/article/view/37399',
  ),
  29 => 
  array (
    'y' => 2021,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => '„Elternzeit … das gönn ich mir!“ Wie junge Mütter fürsorgebedingte Arbeitsmarktaktivierung vor dem Hintergrund einer aktivierenden Arbeitsmarktpolitik verarbeiten',
    'source' => 'In: Helga Krüger-Kirn, Leila Zoe Tichy (Hrsg): Elternschaft und Gender Trouble. Geschlechterkritische Perspektiven auf den Wandel von Familie. Opladen: Barbara Budrich Verlag, S. 40-58',
    'href' => 'https://shop.budrich.de/produkt/elternschaft-und-gender-trouble/',
    'cover' => 'elternschaft-gender-trouble',
  ),
  30 => 
  array (
    'y' => 2019,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Wie kommt die Politik zu den Eltern? Staatliche Einflussfaktoren auf die familiale Arbeitsteilung und Geschlechterdifferenz',
    'source' => 'DVPW-Blog',
    'href' => 'https://www.dvpw.de/blog/blog-beitraege/2019/wie-kommt-die-politik-zu-den-eltern-staatliche-einflussfaktoren-auf-die-familiale-arbeitsteilung-und-die-geschlechterdifferenz-ein-beitrag-von-lisa-yashodhara-haller',
  ),
  31 => 
  array (
    'y' => 2018,
    'id' => 'elternschaft-im-kapitalismus',
    'type' => 'buch',
    'authors' => 'Lisa Yashodhara Haller',
    'title' => 'Elternschaft im Kapitalismus – Staatliche Einflussfaktoren auf die Arbeitsteilung junger Eltern',
    'source' => 'Frankfurt am Main/New York: Campus',
    'href' => 'https://www.campus.de/buecher-campus-verlag/wissenschaft/soziologie/elternschaft_im_kapitalismus-14263.html',
    'cover' => 'elternschaft-im-kapitalismus',
  ),
  32 => 
  array (
    'y' => 2017,
    'type' => 'rezension',
    'authors' => 'Haller, Lisa Yashodhara, Fischer, Diana',
    'title' => 'Denn ein Weg entsteht erst, wenn man ihn geht – Leistung als Antwort auf die neue alte Frauenfrage?',
    'source' => 'In: SOZIOPOLIS',
    'href' => 'https://soziopolis.de/lesen/netzwelten/artikel/denn-ein-weg-entsteht-erst-wenn-man-ihn-geht/',
  ),
  33 => 
  array (
    'y' => 2017,
    'type' => 'bericht',
    'authors' => 'Haller, Lisa Yashodhara; Markowsky, Eva; Pürckhauer, Andrea und Janina Urban',
    'title' => 'Geschlechteraspekte in der wirtschaftswissenschaftlichen Lehre und Forschung',
    'source' => 'Bericht zur EFAS-Tagung 2016',
    'href' => 'https://efas.htw-berlin.de/index.php/veranstaltungen/fachtagung-2016/',
  ),
  34 => 
  array (
    'y' => 2017,
    'type' => 'bericht',
    'authors' => 'Haller, Lisa Yashodhara; Richarz, Theresa',
    'title' => 'Bericht zum 42. Kongress des djb „Reproduktive Rechte“',
    'source' => 'In: djbZ Zeitschrift des Deutschen Juristinnenbundes, Seite 168 -170, djbz, Jahrgang 20/ Heft 4',
    'href' => 'https://www.nomos-elibrary.de/10.5771/1866-377X-2017-4-168.pdf',
  ),
  35 => 
  array (
    'y' => 2016,
    'type' => 'rezension',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Rezension von Brigitte Aulenbacher; Maria Dammayr (2014): Für sich und andere Sorgen – Krise und Zukunft von Care in der modernen Gesellschaft. Weinheim und Basel: Beltz Juventa',
    'source' => 'In: SOZIOPOLIS',
    'href' => 'https://soziopolis.de/lesen/buecher/artikel/wenn-fuersorge-zu-krisen-fuehrt/',
  ),
  36 => 
  array (
    'y' => 2015,
    'type' => 'beitrag',
    'authors' => 'Figlestahler, Carmen; Haller, Lisa Yashodhara; Perels, Marko; Weber, Julia; Zahradnik, Franz',
    'title' => 'Subjektive Verarbeitungen von Aktivierung in prekären Lebenslagen',
    'source' => 'In: SOZIALE PASSAGEN. Journal für Empirie und Theorie Sozialer Arbeit. Wiesbaden: Springer Fachmedien. S. 370-377',
    'href' => 'https://link.springer.com/article/10.1007/s12592-015-0205-y',
    'cover' => 'soziale-passagen',
  ),
  37 => 
  array (
    'y' => 2013,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara; Chorus, Silke',
    'title' => 'Care, Wert und der Wohlfahrtsstaat. Plädoyer für die Berücksichtigung des Staates als zentraler Akteur der politischen Ökonomie',
    'source' => 'In: Denknetz Jahrbuch 2013. Care statt Cash. S. 65-74',
    'href' => 'https://www.denknetz.ch/wp-content/uploads/2017/07/Haller_Chorus_in_Care_statt_Crash.pdf',
    'cover' => 'denknetz-2013',
  ),
  38 => 
  array (
    'y' => 2013,
    'type' => 'beitrag',
    'authors' => 'Kellermann, Lisa; Haller, Lisa Yashodhara',
    'title' => 'Brüche zwischen Einstellung und Umsetzung der familialen Arbeitsteilung. Zu Erklärungsmustern und der Bedeutung geschlechtsspezifischer Grenzziehungen',
    'source' => 'In: Friederike Kämpfe, Susanne Boehm (Hrsg.): Anecken und weiterdenken. Aktuelle Beiträge zur Geschlechterforschung. Argument-Verlag. S.119-134',
    'href' => 'https://argument.de/produkt/anecken-und-weiterdenken-aktuelle-beitraegezur-geschlechterforschung/',
    'cover' => 'anecken',
  ),
  39 => 
  array (
    'y' => 2012,
    'id' => 'wechselverhaeltnisse-im-wohlfahrtsstaat',
    'type' => 'buch',
    'authors' => 'Mechthild Bereswill, Carmen Figlestahler, Lisa Yashodhara Haller, Marko Perels, Franz Zahradnik (Hrsg.)',
    'title' => 'Wechselverhältnisse im Wohlfahrtsstaat. Dynamiken gesellschaftlicher Justierungsprozesse',
    'source' => 'Münster: Westfälisches Dampfboot',
    'href' => 'https://www.dampfboot-verlag.de/shop/artikel/wechselverhaeltnisse-im-wohlfahrtsstaat',
    'cover' => 'wechselverhaeltnisse',
  ),
  40 => 
  array (
    'y' => 2012,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Alte Wechselverhältnisse vor neuen Herausforderungen – Die Neujustierung der Reproduktionssicherung zwischen Markt, Familien und dem Wohlfahrtsstaat',
    'source' => 'In: Mechthild Bereswill, Carmen Figlestahler, Lisa Yashodhara Haller, Marko Perels und Franz Zahradnik (Hrsg.): Wechselverhältnisse im Wohlfahrtsstaat. Dynamiken gesellschaftlicher Justierungsprozesse. Münster: Westfälisches Dampfboot. S. 81-102',
    'href' => 'https://www.dampfboot-verlag.de/shop/artikel/wechselverhaeltnisse-im-wohlfahrtsstaat',
    'cover' => 'wechselverhaeltnisse',
  ),
  41 => 
  array (
    'y' => 2012,
    'type' => 'beitrag',
    'authors' => 'Bereswill, Mechthild; Figlestahler, Carmen; Haller, Lisa Yashodhara; Perels, Marko; Zahradnik, Franz',
    'title' => 'Wechselverhältnisse im Wohlfahrtsstaat – Eine Einleitung',
    'source' => 'In: Mechthild Bereswill, Carmen Figlestahler, Lisa Yashodhara Haller, Marko Perels und Franz Zahradnik (Hrsg.): Wechselverhältnisse im Wohlfahrtsstaat. Dynamiken gesellschaftlicher Justierungsprozesse. Münster: Westfälisches Dampfboot. S. 8-16',
    'href' => 'https://www.dampfboot-verlag.de/shop/artikel/wechselverhaeltnisse-im-wohlfahrtsstaat',
    'cover' => 'wechselverhaeltnisse',
  ),
  42 => 
  array (
    'y' => 2012,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara; Figlestahler, Carmen',
    'title' => 'Einleitung: Subjektives Handeln im sozialpolitischen Wandel - Ein Plädoyer zur Integration verschiedener gesellschaftlicher Ebenen',
    'source' => 'In: Hans-Georg Soeffner (Hrsg.): Verhandlungen des 35. Kongresses der Deutschen Gesellschaft für Soziologie in Frankfurt am Main. Wiesbaden: VS-Verlag. CD-ROM',
    'href' => 'https://link.springer.com/book/10.1007/978-3-531-18971-0',
    'cover' => 'dgs-2010',
  ),
  43 => 
  array (
    'y' => 2011,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Who cares? Das neue Unterhaltsrecht vor alten Fragen',
    'source' => 'In: Recht der Jugend und des Bildungswesens (RdBJ) Familienrechtliche Entwicklungen, 59 (4). Berlin. Berliner Wissenschafts- Verlag, S. 422-439',
    'href' => 'https://www.nomos-elibrary.de/10.5771/0034-1312-2011-4-422.pdf',
  ),
  44 => 
  array (
    'y' => 2011,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara; Henninger, Annette; Wimbauer, Christine',
    'title' => 'Die Reduzierung der Kinderarmut als Rechentrick? Die Situation Unterhaltsberechtigter nach der Reform des Unterhaltsrechts',
    'source' => 'In: Zeitschrift für Sozialreform (ZSR), 57 (1). Stuttgart. Lucius & Lucius. S. 27-52',
    'href' => 'https://www.degruyter.com/document/doi/10.1515/zsr-2011-0103/html',
    'cover' => 'zsr',
  ),
  45 => 
  array (
    'y' => 2011,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara; Chorus, Silke',
    'title' => 'Die Regulation geschlechtsspezifischer Arbeitsteilung – Auf der Suche nach einer feministischen Kritik der politischen Ökonomie',
    'source' => 'In: Grundrisse – Zeitschrift für linke Theorie & Debatte. Geschlechterverhältnisse und gesellschaftliche Arbeitsteilung, 38 (2). Wien. S.14-24',
    'href' => 'http://www.grundrisse.net/grundrisse38/die_regulation_geschlechtsspezifischer_arbeitsteilung.htm',
  ),
  46 => 
  array (
    'y' => 2011,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Care als zentrales Strukturproblem kapitalistischer Vergesellschaftung und dessen feministische Bearbeitung',
    'source' => 'In: Argumente. Marx heute, 3/2011. Berlin. S. 31-37',
    'href' => 'https://issuu.com/jusos/docs/argumente_3_11_marx_heute',
  ),
  47 => 
  array (
    'y' => 2011,
    'type' => 'rezension',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Geschlechterpolitik und Klassenherrschaft: Rezension von Jörg Nowak (2009): Geschlechterpolitik und Klassenherrschaft. Eine Integration marxistischer und feministischer Staatstheorien',
    'source' => 'In: GENDER. Zeitschrift für Geschlecht, Kultur und Gesellschaft. Gender & Care: Neudefinition von privater und öffentlicher Care-Versorgung – festgefügte Geschlechterbeziehungen? 2 (1). Heft 1, Opladen. Barbara Budrich Verlag. S. 161-163',
    'href' => 'https://www.ssoar.info/ssoar/bitstream/handle/document/39587/ssoar-gender-2011-3-rez-yashodhara_haller.pdf?sequence=1&isAllowed=y&lnkname=ssoar-gender-2011-3-rez-yashodhara_haller.pdf',
  ),
  48 => 
  array (
    'y' => 2010,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Die Reform des Unterhaltsrechts und ihre geschlechterpolitischen Implikationen',
    'source' => 'In: Diana Auth, Eva Buchholz, Stefanie Janczyk (Hrsg.) Selektive Emanzipation. Analysen zur Gleichstellungs- und Familienpolitik. Opladen. Barbara Budrich Verlag. S. 173-194',
    'href' => 'https://shop.budrich.de/produkt/selektive-emanzipation/',
    'cover' => 'selektive-emanzipation',
  ),
  49 => 
  array (
    'y' => 2010,
    'type' => 'beitrag',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Unterm Strich: Die Auswirkungen der Rangfolgenänderung im neuen Unterhaltsrecht',
    'source' => 'In: Kirsten Scheiwe, Maria Wersig (Hrsg.) Einer zahlt und eine betreut? Rollenbilder im Kindesunterhaltsrecht im Wandel. Schriften zum Familien- und Erbrecht. Bd. 1. Baden-Baden: Nomos. S. 215-234',
    'href' => 'http://d-nb.info/1001213920/04',
    'cover' => 'einer-zahlt',
  ),
  50 => 
  array (
    'y' => 2009,
    'type' => 'transfer',
    'authors' => 'Haller, Lisa Yashodhara',
    'title' => 'Die Reform des Unterhaltsrechts - Ein Paradigmenwechsel in der deutschen Existenzsicherung vom Familienernährer zum adult worker model? Berlin (Arbeitspapier 18)',
    'source' => 'Wissenschaftszentrum Berlin für Sozialforschung (WZB). DFG-Projekt WI 214/2-1',
    'href' => '/downloads/ap_18.reform_des_unterhaltsrechts_doc.pdf',
  ),
);
