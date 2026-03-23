# Feature: Admin-Detailansicht fuer Falterarten

## Goal
In der Admin-Verwaltung soll jede Falterart eine eigene Detailansicht erhalten, damit Admins die wichtigsten Informationen zu einer Art gebuendelt lesen und von dort direkt in die zugehoerigen Pflegebereiche springen koennen.

## Ausgangslage
- Die Artenverwaltung besteht bisher primaer aus einer Listenansicht mit Suchfeld und Aktionsbuttons.
- Detailinformationen zu einer Art sind nur indirekt ueber die Tabellenzeile oder ueber einzelne Unterseiten erreichbar.
- Unterseiten wie `Pflanzen`, `Verbreitungsgebiete` und `Generationen` haben zwar Bezug zur Art, aber keinen echten Detail-Hub als Ruecksprungziel.

## Problem
- Die Listenansicht eignet sich gut fuer Uebersicht und Schnellaktionen, aber nicht fuer das konzentrierte Lesen einer einzelnen Art.
- Admins muessen fuer Kontextwechsel zwischen mehreren Bereichen springen, ohne eine zentrale Zusammenfassung der Art zu haben.
- Die Navigation zwischen Artenliste und artenbezogenen Unterseiten ist dadurch unnoetig flach und wenig fuehrend.

## Vorschlag
- Jede Art bekommt eine eigene Admin-Detailseite.
- Der Artname in der Artenliste wird zum primären Einstieg in diese Detailansicht.
- Die Detailseite zeigt die wichtigsten Stammdaten und Beziehungen read-only an.
- Von dort aus gibt es direkte Einstiege in:
  - `Generationen`
  - `Verbreitungsgebiete`
  - `Pflanzen`
- Die Breadcrumbs dieser Unterseiten sollen auf die neue Detailseite zurueckverlinken.

## Inhalt der Detailansicht
- Kopfbereich mit:
  - Name
  - wissenschaftlicher Name
  - Groessenkategorie
  - Aktionsbuttons
- Steckbrief mit:
  - Familie
  - Unterfamilie
  - Tribus
  - Gattung
  - Taxonomiepfad
  - Ueberwinterungsstadium
  - Generationen pro Jahr
  - Phagie-Stufe Adulte
  - Phagie-Stufe Raupe
  - besondere Merkmale
- Zusaetzliche Bereiche:
  - Tags
  - Lebensraeume
  - kompakte Kennzahlen zu verknuepften Datensaetzen

## UX-Leitplanken
- Die bestehende Artenliste bleibt erhalten und wird nicht durch die Detailansicht ersetzt.
- Die Detailansicht ist zunaechst read-only.
- Fehlende optionale Werte werden stabil mit `—` dargestellt.
- Leere Tags oder Lebensraeume verschwinden nicht, sondern zeigen einen sichtbaren Empty State.
- Der Navigationsfluss soll klar sein:
  - Liste -> Detailseite -> Unterbereich
  - Unterbereich -> Detailseite -> Liste

## Betroffene Bereiche
- Artenliste im Admin
- neue Admin-Seite fuer einzelne Arten
- Breadcrumbs der artbezogenen Unterseiten:
  - Pflanzenzuordnung
  - Verbreitungsgebiete
  - Generationen

## Technische Skizze
- Neue Admin-Route fuer eine einzelne Art, z. B. `admin.species.show`
- Neue Livewire-Komponente fuer die Detailansicht
- Die Detailansicht laedt die benoetigten Beziehungen vorab, insbesondere:
  - `family`
  - `genus.subfamily.family`
  - `genus.tribe`
  - `tags`
  - `habitats`
  - `distributionAreas`
  - `generations`
  - Pflanzen- und Gattungszuordnungen fuer Nektar/Futter
- Die Listenansicht verlinkt den Artnamen auf die Detailseite.
- Unterseiten passen ihre Breadcrumbs auf die neue Route an.

## Nicht-Ziele
- Keine Umstellung der Artenbearbeitung auf eine eigene Vollseite
- Kein Ersatz des bestehenden Create/Edit-Modal-Workflows
- Keine neuen fachlichen Datenfelder fuer Arten
- Keine Aenderung am Datenmodell

## Acceptance
- Admins koennen aus der Artenliste durch Klick auf den Artnamen eine Detailseite der Art oeffnen.
- Die Detailseite zeigt die wichtigsten Artdaten lesbar und gebuendelt an.
- Fehlende optionale Werte erscheinen als `—`.
- Fehlende Tags oder Lebensraeume werden mit sichtbarem Hinweis dargestellt.
- Von der Detailseite sind `Pflanzen`, `Verbreitungsgebiete` und `Generationen` direkt erreichbar.
- Die Breadcrumbs dieser Unterseiten verlinken auf die neue Art-Detailseite zurueck.
