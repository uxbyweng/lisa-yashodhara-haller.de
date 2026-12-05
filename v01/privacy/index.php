<?php
// Relaunch v01 – Datenschutzerklärung. Neu gefasst am 05.12.2026 nach dem, was die v01-Seite technisch tut
// (Hosting STRATO, Server-Logs, ein technisch nötiges Cookie, Kontaktformular mit Bestätigungsmail, Postfach bei GMX, YouTube nur nach Klick).
// Lisa lässt den Text von ihrem Rechtsanwalt prüfen. OFFEN (docs/todo-gesamtliste.md, Abschnitt 11): vollständige Anschrift der Verantwortlichen,
// Firmierung/Anschrift STRATO und GMX mit den AV-Verträgen abgleichen, Speicherdauer der Server-Logs bei STRATO, ggf. BCC-Empfänger des Formulars nennen.
$metaTitle = 'Datenschutz | Prof. Dr. Lisa Yashodhara Haller';
$metaDesc  = 'Datenschutzerklärung: welche Daten beim Besuch dieser Website und bei der Kontaktaufnahme verarbeitet werden und welche Rechte Sie haben.';
$navActive = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="v01-pagehead v01-pagehead--simple v01-pagehead--legal">
    <div class="v01-container v01-pagehead__inner v01-pagehead__inner--simple">
        <?= v01_breadcrumb([['Datenschutz']]) ?>
        <p class="v01-eyebrow">Rechtliches</p>
        <h1 class="v01-h1 v01-h1--page">Datenschutzerklärung</h1>
    </div>
</section>

<section class="v01-section v01-section--lined-top v01-section--legal">
    <div class="v01-container">
        <article class="v01-legal">
            <p>Mit dieser Datenschutzerklärung informiere ich Sie nach Art. 13 der Datenschutz-Grundverordnung (DSGVO) darüber, welche personenbezogenen Daten beim Besuch dieser Website und bei einer Kontaktaufnahme verarbeitet werden, zu welchen Zwecken das geschieht und welche Rechte Sie haben. Diese Website verwendet keine Analyse- oder Tracking-Werkzeuge, keine Werbung und keine Social-Media-Plugins. Schriften und Bilder werden vom eigenen Server geladen.</p>

            <h2>1. Verantwortliche</h2>
            <p>
                Prof. Dr. Lisa Yashodhara Haller<br>
                Berlin, Deutschland<br>
                E-Mail: <a class="mailaddress" href="#" data-name="yashodhara" data-domain="gmx" data-tld="de"><noscript>yashodhara [at] gmx [dot] de</noscript></a>
            </p>
            <p>Eine Datenschutzbeauftragte oder ein Datenschutzbeauftragter ist nicht benannt, da hierzu keine gesetzliche Pflicht besteht.</p>

            <h2>2. Hosting</h2>
            <p>Diese Website liegt bei der STRATO GmbH, Otto-Ostrowski-Straße 7, 10249 Berlin. Der Server steht in Deutschland. STRATO verarbeitet die beim Aufruf der Website anfallenden Daten (siehe Abschnitt 3) in meinem Auftrag. Mit STRATO besteht ein Vertrag zur Auftragsverarbeitung nach Art. 28 DSGVO.</p>
            <p>Rechtsgrundlage ist mein berechtigtes Interesse an einer sicheren und zuverlässigen Bereitstellung der Website (Art. 6 Abs. 1 lit. f DSGVO).</p>

            <h2>3. Aufruf der Website und Server-Logdateien</h2>
            <p>Beim Aufruf einer Seite übermittelt Ihr Browser automatisch Daten an den Server. Gespeichert werden in Logdateien:</p>
            <ul class="v01-legal__list">
                <li>IP-Adresse des anfragenden Geräts</li>
                <li>Datum und Uhrzeit des Zugriffs</li>
                <li>aufgerufene Seite oder Datei, Statuscode und übertragene Datenmenge</li>
                <li>Website, von der aus Sie die Seite aufgerufen haben (Referrer), sofern Ihr Browser sie übermittelt</li>
                <li>Browsertyp und -version sowie Betriebssystem</li>
            </ul>
            <p>Diese Daten werden benötigt, um die Website auszuliefern, ihre Stabilität und Sicherheit zu gewährleisten und Angriffe oder Missbrauch erkennen und abwehren zu können. Sie werden nicht mit anderen Daten zusammengeführt und nicht zur Bildung von Nutzungsprofilen verwendet. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO. Die Logdateien werden gelöscht, sobald sie für diese Zwecke nicht mehr erforderlich sind, es sei denn, ein konkreter Sicherheitsvorfall muss aufgeklärt werden.</p>

            <h2>4. Cookies</h2>
            <p>Diese Website setzt nur ein einziges Cookie, und zwar ausschließlich auf der Kontaktseite: Das Cookie <code>csrf_token</code> enthält eine Zufallszeichenfolge, mit der geprüft wird, dass eine Nachricht tatsächlich über das Formular dieser Website abgeschickt wurde (Schutz vor missbräuchlichen Formularübermittlungen). Es wird gelöscht, wenn Sie Ihren Browser schließen. Das Cookie ist für den von Ihnen gewünschten Versand einer Nachricht unbedingt erforderlich; eine Einwilligung ist dafür nicht nötig (§ 25 Abs. 2 Nr. 2 Telekommunikation-Digitale-Dienste-Datenschutz-Gesetz, TDDDG). Rechtsgrundlage für die damit verbundene Verarbeitung ist Art. 6 Abs. 1 lit. f DSGVO.</p>
            <p>Sie können Cookies in Ihrem Browser jederzeit löschen oder blockieren. Ohne dieses Cookie lässt sich das Kontaktformular jedoch nicht absenden; Sie können mir dann per E-Mail schreiben.</p>

            <h2>5. Kontaktformular</h2>
            <p>Wenn Sie mir über das Kontaktformular schreiben, verarbeite ich die Angaben, die Sie dort machen: Name, E-Mail-Adresse und Nachricht (Pflichtangaben) sowie, falls angegeben, Ihr Anliegen und Ihre Organisation. Die Angaben werden per E-Mail an mein Postfach übermittelt (siehe Abschnitt 6). An die von Ihnen angegebene E-Mail-Adresse wird automatisch eine Eingangsbestätigung geschickt.</p>
            <p>Zum Schutz vor massenhaft versendeten Nachrichten (Spam) wird Ihre IP-Adresse beim Absenden kurz verarbeitet: Gespeichert wird nur ein daraus berechneter Hashwert zusammen mit einem Zähler, damit von einem Anschluss höchstens fünf Nachrichten pro Stunde verschickt werden können. Der Zähler wird nach einer Stunde zurückgesetzt. Außerdem enthält das Formular für Menschen unsichtbare Felder, an denen automatisierte Programme erkannt werden.</p>
            <p>Rechtsgrundlage für die Bearbeitung Ihrer Anfrage ist Ihre Einwilligung, die Sie mit dem Ankreuzen des Datenschutz-Hinweises erteilen (Art. 6 Abs. 1 lit. a DSGVO). Sie können sie jederzeit mit Wirkung für die Zukunft widerrufen, etwa per E-Mail. Zielt Ihre Anfrage auf eine Zusammenarbeit oder einen Vertrag, etwa einen Vortrag, ist Rechtsgrundlage zusätzlich Art. 6 Abs. 1 lit. b DSGVO. Für den Spam-Schutz ist es mein berechtigtes Interesse an einem funktionsfähigen, nicht missbrauchten Kontaktweg (Art. 6 Abs. 1 lit. f DSGVO).</p>
            <p>Die Angaben sind freiwillig. Ohne Name, E-Mail-Adresse und Nachricht kann ich Ihre Anfrage jedoch nicht beantworten.</p>

            <h2>6. Kontakt per E-Mail</h2>
            <p>Wenn Sie mir eine E-Mail schreiben oder das Kontaktformular nutzen, verarbeite ich Ihre E-Mail-Adresse, Ihren Namen und den Inhalt Ihrer Nachricht, um Ihre Anfrage zu beantworten. Mein E-Mail-Postfach liegt bei GMX, betrieben von der 1&amp;1 Mail &amp; Media GmbH, Brauerstraße 48, 76135 Karlsruhe. Der Anbieter verarbeitet die Nachrichten in meinem Auftrag. Rechtsgrundlagen sind Art. 6 Abs. 1 lit. b DSGVO (Anfragen mit Bezug zu einer Zusammenarbeit) und im Übrigen Art. 6 Abs. 1 lit. f DSGVO (mein berechtigtes Interesse, Anfragen zu beantworten).</p>
            <p>Bitte beachten Sie, dass E-Mails auf dem Übertragungsweg nicht durchgehend verschlüsselt sein müssen. Vertrauliche Informationen sollten Sie daher nicht unverschlüsselt per E-Mail senden.</p>

            <h2>7. Videos von YouTube</h2>
            <p>Auf einigen Seiten (zum Beispiel Presse und Medien) können Sie Videos direkt abspielen. Die Videos werden erst geladen, wenn Sie auf ein Video klicken und dem Abspielen im eingeblendeten Hinweis ausdrücklich zustimmen. Vorher werden keine Daten an YouTube übertragen; die Vorschaubilder liegen auf dem eigenen Server.</p>
            <p>Nach Ihrer Zustimmung wird das Video über den Dienst youtube-nocookie.com der Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland, eingebunden. Dabei werden insbesondere Ihre IP-Adresse, die aufgerufene Seite und technische Angaben zu Ihrem Browser an YouTube und Google übertragen; YouTube kann außerdem Cookies oder ähnliche Techniken auf Ihrem Gerät einsetzen. Eine Übermittlung in die USA ist möglich. Google ist unter dem EU-US Data Privacy Framework zertifiziert, für das die EU-Kommission einen Angemessenheitsbeschluss erlassen hat (Art. 45 DSGVO).</p>
            <p>Rechtsgrundlage ist Ihre Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Sie gilt jeweils nur für das einzelne Video und den aktuellen Seitenaufruf; beim nächsten Aufruf werden Sie erneut gefragt. Weitere Informationen finden Sie in der Datenschutzerklärung von Google: <a href="https://policies.google.com/privacy?hl=de" target="_blank" rel="noopener noreferrer">policies.google.com/privacy<span class="v01-sr"> (öffnet in neuem Tab)</span></a>.</p>

            <h2>8. Links zu anderen Websites</h2>
            <p>Diese Website enthält Links zu anderen Angeboten, etwa zu Verlagen, Medien, YouTube, ORCID, ResearchGate oder LinkedIn. Erst wenn Sie einem solchen Link folgen, verlassen Sie diese Website; ab dann gelten die Datenschutzbestimmungen des jeweiligen Anbieters. Beim bloßen Anzeigen der Links werden keine Daten an diese Anbieter übertragen.</p>

            <h2>9. Speicherdauer</h2>
            <p>Ich speichere personenbezogene Daten nur so lange, wie es für den jeweiligen Zweck erforderlich ist. Nachrichten aus dem Kontaktformular und E-Mails lösche ich, sobald Ihr Anliegen abschließend bearbeitet ist und keine gesetzlichen Aufbewahrungspflichten (zum Beispiel aus dem Steuer- oder Handelsrecht bei Aufträgen) entgegenstehen.</p>

            <h2>10. Empfänger und Übermittlung in Drittländer</h2>
            <p>Ihre Daten gebe ich nicht an Dritte weiter und verkaufe sie nicht. Empfänger sind nur die oben genannten Dienstleister, die in meinem Auftrag tätig sind (STRATO für das Hosting, GMX für das E-Mail-Postfach), sowie YouTube, falls Sie einem Video zustimmen. Eine Übermittlung in Länder außerhalb der EU findet nur im Fall von YouTube statt (siehe Abschnitt 7).</p>

            <h2>11. Ihre Rechte</h2>
            <p>Sie haben gegenüber mir folgende Rechte hinsichtlich der Sie betreffenden personenbezogenen Daten:</p>
            <ul class="v01-legal__list">
                <li>Auskunft über die gespeicherten Daten (Art. 15 DSGVO)</li>
                <li>Berichtigung unrichtiger Daten (Art. 16 DSGVO)</li>
                <li>Löschung (Art. 17 DSGVO)</li>
                <li>Einschränkung der Verarbeitung (Art. 18 DSGVO)</li>
                <li>Datenübertragbarkeit (Art. 20 DSGVO)</li>
                <li>Widerruf einer erteilten Einwilligung mit Wirkung für die Zukunft (Art. 7 Abs. 3 DSGVO)</li>
                <li>Widerspruch gegen die Verarbeitung (Art. 21 DSGVO, siehe unten)</li>
            </ul>
            <p>Für all diese Anliegen genügt eine formlose Nachricht an die oben genannte E-Mail-Adresse.</p>

            <h3>Widerspruchsrecht</h3>
            <p><strong>Verarbeite ich Ihre Daten auf Grundlage meines berechtigten Interesses (Art. 6 Abs. 1 lit. f DSGVO), können Sie dieser Verarbeitung aus Gründen, die sich aus Ihrer besonderen Situation ergeben, jederzeit widersprechen (Art. 21 Abs. 1 DSGVO). Ich verarbeite die Daten dann nicht mehr, es sei denn, ich kann zwingende schutzwürdige Gründe nachweisen, die Ihre Interessen, Rechte und Freiheiten überwiegen, oder die Verarbeitung dient der Geltendmachung, Ausübung oder Verteidigung von Rechtsansprüchen.</strong></p>

            <h3>Beschwerderecht</h3>
            <p>Sie haben das Recht, sich bei einer Datenschutz-Aufsichtsbehörde zu beschweren (Art. 77 DSGVO), insbesondere in dem Mitgliedstaat Ihres Aufenthaltsorts, Ihres Arbeitsplatzes oder des mutmaßlichen Verstoßes. Für mich zuständig ist die Berliner Beauftragte für Datenschutz und Informationsfreiheit, Alt-Moabit 59–61, 10555 Berlin, <a href="https://www.datenschutz-berlin.de" target="_blank" rel="noopener noreferrer">www.datenschutz-berlin.de<span class="v01-sr"> (öffnet in neuem Tab)</span></a>.</p>

            <h2>12. Keine automatisierten Entscheidungen</h2>
            <p>Es finden keine automatisierten Entscheidungen im Einzelfall und kein Profiling statt (Art. 22 DSGVO).</p>

            <h2>13. Verschlüsselung</h2>
            <p>Diese Website wird ausschließlich über eine verschlüsselte Verbindung (HTTPS/TLS) ausgeliefert. Daten, die Sie über das Kontaktformular senden, können daher auf dem Weg zum Server nicht von Dritten mitgelesen werden.</p>

            <h2>14. Änderungen</h2>
            <p>Ich passe diese Datenschutzerklärung an, wenn sich die Website oder die Rechtslage ändert. Es gilt die jeweils hier veröffentlichte Fassung.</p>

            <p>Stand: Dezember 2026</p>
        </article>
    </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
