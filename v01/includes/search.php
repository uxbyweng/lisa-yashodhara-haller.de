<?php
/**
 * Relaunch v01 – Website-Suche: serverseitig, ohne Datenbank, ohne externe Dienste, ohne JavaScript.
 * Durchsucht die Datendateien (v01/data/*.php) und die festen Texte der Seiten (aus dem PHP-Quelltext).
 *
 * Pflege:
 * - Neue Seite mit festem Text: in v01_search_pages() eintragen.
 * - Neue Datendatei: in v01_search_index() eintragen.
 * Benötigt v01_url() aus v01/includes/header.php.
 */

/** Gruppen in Anzeigereihenfolge: Schlüssel => Überschrift. */
const V01_SEARCH_GROUPS = [
    'seiten'        => 'Seiten',
    'forschung'     => 'Projekte',
    'publikationen' => 'Publikationen',
    'lehre'         => 'Lehre',
    'vortraege'     => 'Vorträge und Workshops',
    'medien'        => 'Presse und Medien',
];

/**
 * Kleinschreibung, Umlaute und ß vereinfacht („Vortrage“ findet „Vorträge“).
 * Jedes Zeichen bleibt genau ein Zeichen, damit Trefferpositionen auf den Originaltext passen (Hervorhebung).
 */
function v01_search_fold(string $s): string {
    return strtr(mb_strtolower($s, 'UTF-8'), [
        'ä' => 'a', 'ö' => 'o', 'ü' => 'u', 'ß' => 's',
        'á' => 'a', 'à' => 'a', 'é' => 'e', 'è' => 'e', 'ç' => 'c',
    ]);
}

/** HTML zu einfachem Text: Blockgrenzen werden zu Leerzeichen, Entities aufgelöst, Leerraum zusammengefasst. */
function v01_search_clean(string $html): string {
    $html = preg_replace('/<(?:br|\/?(?:p|li|ul|ol|dl|dt|dd|h[1-6]|div|section|article|aside|figure|figcaption|blockquote|table|tr|td|th|header|footer|nav|form|label|option|button))\b[^>]*>/i', ' ', $html);
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text));
}

/** Sichtbarer Text einer Seite aus ihrem Quelltext (ohne PHP, Skripte, Icons und Screenreader-Zusätze). */
function v01_search_page_body(string $file): string {
    $src = is_file($file) ? (string) file_get_contents($file) : '';
    $src = preg_replace([
        '/<\?(?:php|=).*?(?:\?>|$)/s',             // PHP-Blöcke und Ausgaben
        '/<(script|style|svg|noscript)\b.*?<\/\1>/is',
        '/<span class="v01-sr">.*?<\/span>/s',       // „(öffnet in neuem Tab)“ u. ä.
        '/<!--.*?-->/s',
    ], ' ', $src);
    return v01_search_clean($src);
}

/** Alle Texte einer verschachtelten Liste (z. B. Projekt-Fakten) zu einem String. */
function v01_search_flatten($value): string {
    if (is_array($value)) {
        return implode(' ', array_map('v01_search_flatten', $value));
    }
    return is_string($value) ? v01_search_clean($value) : '';
}

/** Seiten mit festem Text: [Titel, v01_url()-Schlüssel, Datei relativ zu v01/]. */
function v01_search_pages(): array {
    return [
        ['Startseite',             'home',          'index.php'],
        ['About',                  'profil',        'about/index.php'],
        ['Projekte',               'forschung',     'projects/index.php'],
        ['Publikationen',          'publikationen', 'publications/index.php'],
        ['Lehre',                  'lehre',         'courses/index.php'],
        ['Vorträge und Workshops', 'vortraege',     'talks-and-workshops/index.php'],
        ['Presse und Medien',      'medien',        'press-media/index.php'],
        ['Kontakt',                'kontakt',       'contact/index.php'],
        ['Impressum',              'impressum',     'imprint/index.php'],
        ['Datenschutz',            'datenschutz',   'privacy/index.php'],
    ];
}

/**
 * Suchbestand: Liste von Einträgen
 * ['group', 'title', 'text', 'meta' (Kurzangabe über dem Titel), 'url' (Seite im Auftritt), 'ext' (externe Quelle oder '')].
 */
function v01_search_index(): array {
    $dir  = dirname(__DIR__);
    $data = static fn(string $f): array => require $dir . '/data/' . $f;
    $items = [];
    $add = static function (string $group, string $title, string $text, string $meta, string $url, string $ext = '') use (&$items): void {
        $items[] = ['group' => $group, 'title' => $title, 'text' => $text, 'meta' => $meta, 'url' => $url, 'ext' => $ext];
    };

    foreach (v01_search_pages() as [$title, $key, $file]) {
        $add('seiten', $title, v01_search_page_body($dir . '/' . $file), '', v01_url($key));
    }

    // Forschung: Kachel + Detailseite (Daten) bzw. fester Text der eigenen Seite (KKK)
    $details = $data('project-details.php');
    foreach ($data('projects.php') as $p) {
        $d = $details[$p['slug']] ?? null;
        if ($d !== null) {
            $blocks = array_filter($d['blocks'] ?? [], static fn($b) => in_array($b[0] ?? '', ['h2', 'h3', 'p', 'list'], true));
            $text = v01_search_flatten([$d['intro'] ?? '', $d['facts'] ?? [], array_column($blocks, 1)]);
        } else {
            $text = v01_search_page_body($dir . '/projects/' . $p['slug'] . '/index.php');
        }
        $add('forschung', $p['title'], trim($p['sub'] . ' ' . $text), 'Projekt · ' . $p['years'], $p['href']);
    }

    $pubTypes = ['buch' => 'Buch', 'beitrag' => 'Beitrag', 'transfer' => 'Transfer', 'rezension' => 'Rezension', 'bericht' => 'Tagungsbericht'];
    foreach ($data('publications.php') as $p) {
        $add('publikationen', $p['title'], $p['authors'] . '. ' . $p['source'], ($pubTypes[$p['type']] ?? 'Publikation') . ' · ' . $p['y'], v01_url('publikationen'), (string) ($p['href'] ?? ''));
    }

    $courses = $data('courses.php');
    foreach (['wise', 'sose'] as $sem) {
        foreach ($courses[$sem] as $c) {
            $add('lehre', $c['title'], trim($c['meta'] . ' ' . v01_search_flatten($c['desc'])), $c['type'] . ' · HS Neubrandenburg', v01_url('lehre'));
        }
    }
    foreach ($courses['archive'] as [$sem, $title, $desc, $inst, $fmt]) {
        $add('lehre', $title, $desc . ' · ' . $inst . ' · ' . $fmt, 'Lehre vor 2025 · ' . $sem, v01_url('lehre'));
    }
    foreach ($courses['talks'] as [$title, $where]) {
        $add('lehre', $title, $where, 'Gastvortrag / Ringvorlesung', v01_url('lehre'));
    }

    foreach ($data('events.php') as $ev) {
        $add('vortraege', $ev['title'], $ev['org'], ($ev['type'] === 'workshop' ? 'Workshop' : 'Vortrag') . ' · ' . $ev['d'], v01_url('vortraege'));
    }

    foreach ($data('media.php') as $m) {
        $ext = empty($m['gone']) ? (string) ($m['href'] ?? '') : '';
        $add('medien', $m['title'], $m['outlet'] . ' · ' . ($m['desc'] ?? ''), $m['outlet'] . ' · ' . $m['d'], v01_url('medien'), $ext);
    }

    return $items;
}

/** Suchwörter aus der Eingabe: vereinfacht, an Nicht-Buchstaben getrennt, mind. 2 Zeichen, höchstens 8 Wörter. */
function v01_search_terms(string $q): array {
    $parts = preg_split('/[^\p{L}\p{N}]+/u', v01_search_fold($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $parts = array_filter($parts, static fn(string $t): bool => mb_strlen($t) >= 2);
    return array_slice(array_values(array_unique($parts)), 0, 8);
}

/**
 * Treffer nach Gruppen: alle Suchwörter müssen im Titel oder Text vorkommen.
 * Wertung: Wort im Titel 3 Punkte, nur im Text 1 Punkt; bei Gleichstand bleibt die Reihenfolge der Daten (neueste zuerst).
 */
function v01_search_run(array $terms): array {
    $groups = array_fill_keys(array_keys(V01_SEARCH_GROUPS), []);
    foreach (v01_search_index() as $item) {
        $ft = v01_search_fold($item['title']);
        $fx = v01_search_fold($item['text']);
        $score = 0;
        foreach ($terms as $t) {
            if (str_contains($ft, $t)) { $score += 3; }
            elseif (str_contains($fx, $t)) { $score += 1; }
            else { continue 2; }
        }
        $item['score'] = $score;
        $groups[$item['group']][] = $item;
    }
    foreach ($groups as &$hits) {
        usort($hits, static fn(array $a, array $b): int => $b['score'] <=> $a['score']);
    }
    unset($hits);
    return array_filter($groups);
}

/** Text escapen und Suchwörter mit <mark> hervorheben. */
function v01_search_mark(string $s, array $terms): string {
    $f = v01_search_fold($s);
    $n = mb_strlen($s);
    $hit = array_fill(0, max($n, 1), false);
    foreach ($terms as $t) {
        $len = mb_strlen($t);
        $off = 0;
        while (($p = mb_strpos($f, $t, $off)) !== false) {
            for ($i = $p; $i < $p + $len && $i < $n; $i++) { $hit[$i] = true; }
            $off = $p + $len;
        }
    }
    $out = '';
    for ($i = 0; $i < $n; $i = $j) {
        for ($j = $i; $j < $n && $hit[$j] === $hit[$i]; $j++);
        $part = htmlspecialchars(mb_substr($s, $i, $j - $i), ENT_QUOTES, 'UTF-8');
        $out .= $hit[$i] ? '<mark>' . $part . '</mark>' : $part;
    }
    return $out;
}

/** Textausschnitt (ca. $len Zeichen) rund um den ersten Treffer, hervorgehoben und escaped. */
function v01_search_snippet(string $text, array $terms, int $len = 220): string {
    if ($text === '') { return ''; }
    $f = v01_search_fold($text);
    $first = null;
    foreach ($terms as $t) {
        $p = mb_strpos($f, $t);
        if ($p !== false && ($first === null || $p < $first)) { $first = $p; }
    }
    $total = mb_strlen($text);
    $start = 0;
    if ($first !== null && $first > 60) {
        $start = $first - 60;
        $space = mb_strpos($text, ' ', $start);
        if ($space !== false && $space < $first) { $start = $space + 1; }
    }
    $cut = mb_substr($text, $start, $len);
    if ($start + $len < $total) {
        $space = mb_strrpos($cut, ' ');
        if ($space !== false && $space > $len * 0.6) { $cut = mb_substr($cut, 0, $space); }
        $cut .= ' …';
    }
    return ($start > 0 ? '… ' : '') . v01_search_mark($cut, $terms);
}
