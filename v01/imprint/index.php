<?php
// Relaunch v01 – Impressum. Neu gefasst am 05.12.2026 (§ 5 DDG, § 18 Abs. 2 MStV), Lisa lässt es von ihrem Rechtsanwalt prüfen.
// OFFEN (docs/todo-gesamtliste.md, Abschnitt 11): vollständige ladungsfähige Anschrift (Straße, Hausnummer, PLZ, Ort) fehlt noch,
// „Berlin“ allein genügt § 5 Abs. 1 Nr. 1 DDG nicht. Lisa will die private Anschrift vorerst nicht angeben (05.12.2026).
$metaTitle = 'Impressum | Prof. Dr. Lisa Yashodhara Haller';
$metaDesc  = 'Impressum von Prof. Dr. Lisa Yashodhara Haller: Angaben zur Anbieterin, inhaltliche Verantwortung, Haftung und Urheberrecht.';
$navActive = '';
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="v01-pagehead v01-pagehead--simple v01-pagehead--legal">
    <div class="v01-container v01-pagehead__inner v01-pagehead__inner--simple">
        <?= v01_breadcrumb([['Impressum']]) ?>
        <p class="v01-eyebrow">Rechtliches</p>
        <h1 class="v01-h1 v01-h1--page">Impressum</h1>
    </div>
</section>

<section class="v01-section v01-section--lined-top v01-section--legal">
    <div class="v01-container">
        <article class="v01-legal">
            <h2>Angaben gemäß § 5 Digitale-Dienste-Gesetz (DDG)</h2>
            <p>
                <strong>Prof. Dr. Lisa Yashodhara Haller</strong><br>
                Berlin<br>
                Deutschland
            </p>

            <h2>Kontakt</h2>
            <p>
                E-Mail: <a class="mailaddress" href="#" data-name="yashodhara" data-domain="gmx" data-tld="de"><noscript>yashodhara [at] gmx [dot] de</noscript></a><br>
                Kontaktformular: <a href="<?= v01_url('kontakt') ?>">Schreiben Sie mir</a>
            </p>

            <h2>Verantwortlich für den Inhalt nach § 18 Abs. 2 Medienstaatsvertrag (MStV)</h2>
            <p>Prof. Dr. Lisa Yashodhara Haller, Anschrift wie oben</p>

            <h2>Private Website</h2>
            <p>Diese Website ist ein privates Angebot von Lisa Yashodhara Haller. Sie ist kein Angebot der Hochschule Neubrandenburg, an der sie als Professorin tätig ist. Die Hochschule ist für die Inhalte dieser Website nicht verantwortlich.</p>

            <h2>Haftung für Inhalte</h2>
            <p>Die Inhalte dieser Website werden mit großer Sorgfalt erstellt. Für ihre Richtigkeit, Vollständigkeit und Aktualität kann ich jedoch keine Gewähr übernehmen. Als Diensteanbieterin bin ich für eigene Inhalte auf diesen Seiten nach den allgemeinen Gesetzen verantwortlich. Für fremde Informationen, die ich übermittle oder speichere, gelten die Haftungsbeschränkungen der §§ 7 bis 10 DDG. Sobald mir eine konkrete Rechtsverletzung bekannt wird, entferne ich die betroffenen Inhalte umgehend.</p>

            <h2>Haftung für Links</h2>
            <p>Diese Website enthält Links zu Websites Dritter, auf deren Inhalte ich keinen Einfluss habe. Für die Inhalte der verlinkten Seiten ist stets die jeweilige Anbieterin oder der jeweilige Anbieter verantwortlich. Die verlinkten Seiten habe ich zum Zeitpunkt der Verlinkung auf mögliche Rechtsverstöße geprüft; rechtswidrige Inhalte waren nicht erkennbar. Eine ständige Kontrolle der verlinkten Seiten ist ohne konkrete Anhaltspunkte für eine Rechtsverletzung nicht zumutbar. Sobald mir Rechtsverletzungen bekannt werden, entferne ich solche Links umgehend.</p>

            <h2>Urheberrecht</h2>
            <p>Die Texte, Fotos und Grafiken dieser Website unterliegen dem deutschen Urheberrecht. Vervielfältigung, Bearbeitung, Verbreitung und jede Art der Verwertung außerhalb der Grenzen des Urheberrechts bedürfen der vorherigen schriftlichen Zustimmung der Autorin oder der jeweiligen Rechteinhaber. Buchcover, Pressefotos und Bilder aus Medienbeiträgen werden mit Erlaubnis der jeweiligen Verlage, Medien und Fotografinnen und Fotografen verwendet; die Rechte bleiben bei ihnen.</p>

            <h2>Webdesign &amp; Webentwicklung</h2>
            <p>Karsten Weng, <a href="https://www.weng.eu" target="_blank" rel="noopener noreferrer">WENG.EU<span class="v01-sr"> (öffnet in neuem Tab)</span></a></p>

            <p>Stand: Dezember 2026</p>
        </article>
    </div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
