# Feature: Datenmodell von unbenutzten Attributen bereinigen

## Goal
Das Datenmodell und die zugehoerigen Codepfade sollen von fachlich nicht mehr genutzten Altattributen bereinigt werden, ohne weiterhin aktiv verwendete Informationen zu verlieren.

## Analyseansatz
- Ausgangspunkt fuer das aktuelle Datenmodell war `docs/context/data-model/schema.md` und `docs/context/data-model/relations.md`.
- Fuer jedes verdaechtige Attribut wurde anschliessend im Anwendungscode gesucht.
- Beruecksichtigt wurden dabei vor allem:
  - `app/`
  - `resources/`
  - `routes/`
  - `tests/`
  - `database/seeders/`
- Nicht als fachliche Nutzung gewertet wurden Treffer, die nur in folgenden Bereichen vorkommen:
  - Migrationen
  - historische Feature-/Spec-Dokumente
  - Fillable-/Cast-Definitionen ohne reale Lese- oder Schreibnutzung
  - Legacy-API-Requests/-Resources ohne aktive Route

## Wichtige Beobachtungen
- Mehrere alte `species`-Attribute tauchen nur noch im Model, in `SpeciesRequest` und in `SpeciesResource` auf, aber nicht mehr in Admin- oder Public-Views.
- Es existiert aktuell keine `routes/api.php`; die vorhandenen JSON-Controller und Resources sind daher derzeit nicht als aktiv verdrahtete Produktoberflaeche sichtbar.
- Die Pflanzenzuordnung wurde bereits fachlich von `generations` auf `species` verschoben. Entsprechend wirken die JSON-Felder in `generations` wie Legacy-Reste.
- Die Taxonomie wurde auf eigene Hierarchie-Tabellen (`subfamilies`, `tribes`, `genera`) umgestellt. Die alten Spalten `families.subfamily`, `families.genus` und `families.tribe` werden nur noch als `null` mitgeschleppt.
- In `species_plant` und `species_genus` existieren laut Schema noch Phagie-Spalten, die im aktuellen Model- und UI-Code nicht mehr verwendet werden; die Phagie liegt inzwischen an `species`.

## Entscheidungstabelle

| Tabelle | Attribut | Beobachtete Nutzung | Entscheidung im Implementierungsschritt | Begruendung |
| --- | --- | --- | --- | --- |
| `species` | `color_description` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | Keine Nutzung in Admin/Public-UI oder Fachlogik erkennbar |
| `species` | `gender_differences` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | In aktuellen Detail- und Pflegeansichten nicht mehr vorgesehen |
| `species` | `pupal_duration_days` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | Keine sichtbare oder logische Nutzung im aktuellen Produkt |
| `species` | `red_list_status_de` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | Regionale Gefaehrdung wird inzwischen ueber `species_distribution_areas` + `threat_category_id` modelliert |
| `species` | `red_list_status_eu` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | Keine aktive Verwendung in UI, Logik oder Filtern |
| `species` | `abundance_trend` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | Kein aktueller Anwendungsfall im Produkt erkennbar |
| `species` | `protection_status` | Nur in `Species`, `SpeciesRequest`, `SpeciesResource`, Factory | Entfernen | Kein aktueller Anwendungsfall im Produkt erkennbar |
| `species` | `generations_per_year` | Genutzt in `Generation::syncSpeciesGenerationsPerYear()`, Admin-Liste, Admin-Detailansicht, Tests, Resource | Behalten | Aktiv gepflegte Ableitung und sichtbar in der Anwendung |
| `species` | `hibernation_stage` | Genutzt in `SpeciesManager`, Admin-Detailansicht, Public-Detailansicht, Tests, Resource | Behalten | Aktive fachliche Information in Pflege und Darstellung |
| `species` | `adult_phagy_level` | Genutzt in `SpeciesManager`, `SpeciesPlantManager`, Admin/Public-Detailansicht, Tests, Resource | Behalten | Aktive fachliche Information auf Artebene |
| `species` | `larval_phagy_level` | Genutzt in `SpeciesManager`, `SpeciesPlantManager`, Admin/Public-Detailansicht, Tests, Resource | Behalten | Aktive fachliche Information auf Artebene |
| `plants` | `family_genus` | Nur in `Plant`, `PlantRequest`, `PlantResource`, Seeder | Entfernen | Durch die echte `genus_id`-Relation fachlich ueberholt; keine UI-Nutzung |
| `plants` | `threat_status` | Nur in `PlantManager`-Formstate, `PlantRequest`, `PlantResource`, Seeder | Entfernen | Im aktuellen UI nirgends sichtbar; Gefaehrdung laeuft ueber `threat_category_id` |
| `families` | `subfamily` | Nur noch fuer `whereNull(...)`, Null-Setzen und Legacy-Accessor | Entfernen | Durch eigene Tabelle `subfamilies` ersetzt |
| `families` | `genus` | Nur noch fuer `whereNull(...)`, Null-Setzen und Legacy-Accessor | Entfernen | Durch eigene Tabelle `genera` ersetzt |
| `families` | `tribe` | Nur noch fuer `whereNull(...)`, Null-Setzen und Legacy-Accessor | Entfernen | Durch eigene Tabelle `tribes` ersetzt |
| `generations` | `host_plants` | Nur noch in `Generation` selbst | Entfernen | Pflanzenzuordnung ist laut aktuellem Feature-Stand nicht mehr generationbasiert |
| `generations` | `nectar_plants` | Nur noch in `Generation` selbst | Entfernen | Durch `species_plant` fachlich ersetzt |
| `generations` | `larval_host_plants` | Nur noch in `Generation` selbst | Entfernen | Durch `species_plant` fachlich ersetzt |
| `species_plant` | `adult_phagy_level` | Im aktuellen Code keinerlei aktive Nutzung erkennbar | Entfernen | Phagie wurde auf `species` verschoben |
| `species_plant` | `larval_phagy_level` | Im aktuellen Code keinerlei aktive Nutzung erkennbar | Entfernen | Phagie wurde auf `species` verschoben |
| `species_genus` | `adult_phagy_level` | Im aktuellen Code keinerlei aktive Nutzung erkennbar | Entfernen | Phagie wurde auf `species` verschoben |
| `species_genus` | `larval_phagy_level` | Im aktuellen Code keinerlei aktive Nutzung erkennbar | Entfernen | Phagie wurde auf `species` verschoben |

## Ausdruecklich nicht zur Entfernung vorgesehen
- Attribute, die aktiv in Pflegeformularen, Detailansichten, Filtern oder abgeleiteten Prozessen verwendet werden
- `distribution_areas.geojson_path`, da aktiv in Admin-Upload, API und Public-Map genutzt
- `life_forms.examples`, da aktiv in Seeder, Manager und Resource genutzt
- `changelog_entries.details`, da aktuell noch als Legacy-Fallback fuer alte Eintraege ausgewertet

## Offene Punkte
- Die Analyse fokussiert auf Attribute aktiver Modelltabellen. Legacy-Tabellen ohne aktive Modellnutzung wie `regions`, `species_region`, `species_distribution` oder `species_endagered_status` sollten separat als moeglicher zweiter Aufraeumschritt bewertet werden.
- Die Familien-Dubletten, die durch die fruehere Hierarchiestruktur entstanden sind, bleiben vorerst im Datenbestand und werden manuell bereinigt. Deshalb fuehrt die Implementierung bewusst keinen neuen Unique-Constraint auf `families(name, type)` ein.

## Umsetzung
- Die als `Entfernen` markierten Attribute wurden per Migration aus `species`, `plants`, `families`, `generations`, `species_plant` und `species_genus` entfernt.
- Die betroffenen Legacy-Felder wurden aus Models, Livewire-Komponenten, Requests, Resources, Factories und Seedern entfernt.
- Der generierte Datenmodell-Kontext unter `docs/context/data-model/` wurde nach der Schema-Aenderung aktualisiert.
- Die vorhandenen Familien-Dubletten wurden bewusst nicht automatisch zusammengefuehrt; die Datenbereinigung erfolgt separat von Hand.

## Acceptance
- Es existiert eine nachvollziehbare Liste der bereinigten und bewusst beibehaltenen Attribute.
- Alle als `Entfernen` markierten Attribute sind aus Schema und Anwendungscode entfernt.
- Aktiv genutzte Attribute wie `generations_per_year`, `hibernation_stage`, `adult_phagy_level` und `larval_phagy_level` bleiben erhalten.
- Die Generierung unter `docs/context/data-model/` bildet den neuen Stand des Datenmodells ab.
