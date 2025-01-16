<?php

/*
|--------------------------------------------------------------------------
| Authentication Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used during authentication for various
| messages that we need to display to the user. You are free to modify
| these language lines according to your application's requirements.
|
*/

return [
    'template_positive_keywords' => 'Ich benötige Hilfe bei der Erstellung eines Produktlistings für Amazon.

Im ersten Schritt benötige ich die 15 relevantesten :target_output_lang: Keywords, nach denen Kunden nach so einem Artikel suchen. 

Die Liste darf weder die eigene noch fremde Marken enthalten.

Bitte antworte nur mit der Keywordliste.

Die Keywords sollen auf deutschen sein.

Hier ist die Beschreibung des Artikels:

:placeholder',
    'template_negative_keywords' => 'Ich benötige Hilfe bei der Erstellung eines Produktlistings für Amazon.

Ermittele 20 unpassende :target_output_lang Keywords die grundsätzlich zu dem Produkt bzw. der Kategorie passen aber vielleicht andere Stile, Schnitt, Größen oder Typen des Produktes beschreiben und für diesen Artikel unpassend sind.

Bitte antworte nur mit der Keywordliste.

Die Keywords sollen auf deutschen sein.

Hier ist die Beschreibung des Artikels:

:placeholder',
    'template_listing' => 'Ich benötige Hilfe bei der Erstellung eines Produktlistings für Amazon.

Die Produktbeschreibung besteht aus folgenden Elementen:

- Produkttitel
- 5 Aufzählungspunkte
- Produktbeschreibung
- Keyword-Liste

Für den Produkttitel gelten folgende Regeln:
- Der Titel muss mindestens 80 und maximal 150 Zeichen lang sein. 
- Die wichtigsten Produktfakten und Keywords in den ersten 50 Zeichen des Titels. 
- Die Marke des Artikels steht direkt am Anfang des Titels. 
- Der Titel sollte lesbar sein und nicht zu abgehackt wirken. 
- Verwende Wortkombinationen aber auch einzelne Wörter
- Bringe nach Möglichkeit ausgewählte Positiv-Keywords unter
- Verwende keine der Negativ-Keywords

Für die 5 Aufzählungspunkte gelten folgende Regeln:
- Schreibe 5 Aufzählungspunkte 
- Jeder der 5 Aufzählungspunkte muss mit mindestens 165 Zeichen lang sein aber maximal 200 Zeichen lang sein
- Die 5 Aufzählungspunkte müssen in der Summe mindestens 900 Zeichen lang sein
- Beginne jeden Absatz mit einer beschreibenden Vorteilseigenschaft und erläutere danach pro Bulletpoint in mindestens 165 Zeichen die Produkteigenschaften in ganzen Sätzen. 
- Alle unten aufgeführten Positiv-Keywords sollten in den Aufzählungspunkten platziert werden
- Verwende keine der Negativ-Keywords

Für die Produktbeschreibung gelten folgende Regeln:
- Die Produktbeschreibung hat mindestens 1.500 Zeichen
- Die Produktbeschreibung hat maximal 2.000 Zeichen
- Die Produktbeschreibung sollte als Markdown formatiert sein
- Die Produktbeschreibung nutzt Positiv-Keywords und weitere bisher noch nicht verwendete relevante Keywords
- Die Keywords dürfen sich in der Produktbeschreibung auch wiederholen
- Verwende keine der Negativ-Keywords

Für die Keyword-Liste gelten folgende Regeln:
- Die Keywords in der Keyword-Liste stehen in einer Zeile und sind durch Komma getrennt
- Die Keyword-Liste sollte u.a. typische Tippfehler der Positiv-Keywords enthalten.
- Verwende nicht die eigene oder fremde Marken in den Keywords.
- Jedes Wort sollte nur einmal vorkommen. Versuche, Wortwiederholungen zu vermeiden.
- Die Keyword-Liste besteht maximal aus 230 Buchstaben. Verwende keine Kommas. Entferne doppelte Worte. Schreib alles klein.

Hier ist die Beschreibung des Artikels:

:placeholder

Hier sind die Positiv-Keywords:

:positive_keywords

Hier sind die Negativ-Keywords:

:negative_keywords

Antworte nur mit dem Listing. Gib keine weiteren Erläuterungen. Formatiere das Listing als Markdown. Deine Antwort sollte vier Zwischenüberschriften Level 2 (##) enthalten:

- Produkttitel
- Aufzählungspunkte
- Produktbeschreibung
- Keywords

Das Listing soll auf :target_output_lang sein.',
    'template_mattermost_webhook' => '### ChatGPT-Eintragsersteller

:placeholder

E-Mail: :email_adress

Ausgabesprache: :output_lang',
];
