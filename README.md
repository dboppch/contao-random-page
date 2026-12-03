# Contao Random Page

Diese Erweiterung ergänzt Contao um den Seitentyp **„Zufallsseite“**. Beim Aufruf wird der Besucher per HTTP-Weiterleitung auf eine zufällig ausgewählte Zielseite weitergeleitet.

Die Zufallsseite bleibt ein regulärer Eintrag in der Contao-Seitenstruktur und kann dadurch wie jede andere Seite verlinkt oder in der Navigation verwendet werden.

> [!IMPORTANT]
> **Maintenance status: inactive**
>
> Diese Erweiterung wurde als einmalige, projektspezifische Lösung erstellt und wird **nicht aktiv gepflegt**. Sie wird *as-is* bereitgestellt. Regelmäßige Updates, Anpassungen an zukünftige Contao-Versionen und Support sind nicht garantiert. Der Einsatz erfolgt auf eigene Verantwortung.

## Funktionen

Die möglichen Zielseiten lassen sich auf zwei Arten festlegen:

- **Ausgewählte Seiten:** Eine oder mehrere Zielseiten werden direkt ausgewählt.
- **Direkte Unterseiten:** Eine Elternseite wird ausgewählt; die Erweiterung verwendet eine ihrer direkten Kind-Seiten als Zufallsziel. Tiefere Nachkommen werden nicht berücksichtigt.

Berücksichtigt werden ausschließlich veröffentlichte und zum Zeitpunkt des Aufrufs aktive Seiten des Contao-Seitentyps **„Reguläre Seite“** innerhalb desselben Website-Roots. Weiterleitungs-, Forward- und andere Seitentypen werden nicht als Zufallsziel verwendet. Geschützte Seiten werden nur verwendet, wenn das angemeldete Frontend-Mitglied darauf zugreifen darf.

## Voraussetzungen

- PHP 8.3 oder neuer
- Contao 5.7 oder 6.x

## Installation

Die Erweiterung wird über Composer installiert:

```bash
composer require dboppch/contao-random-page
```

Anschließend die Contao-Migrationen beziehungsweise die Datenbankaktualisierung über den Contao Manager ausführen.

## Kurzanleitung

1. Im Contao-Backend die **Seitenstruktur** öffnen.
2. Eine neue Seite anlegen und als Seitentyp **„Zufallsseite“** wählen.
3. Den gewünschten Auswahlmodus festlegen:
   - **Ausgewählte Seiten** und die möglichen Zielseiten bestimmen oder
   - **Direkte Unterseiten** und eine Elternseite bestimmen. Es werden ausschließlich die unmittelbaren Kind-Seiten dieser Elternseite berücksichtigt.
4. Die Zufallsseite veröffentlichen.
5. Die Zufallsseite wie gewohnt verlinken oder in einer Navigation anzeigen lassen.

Bei jedem Aufruf wird nach dem Zufallsprinzip eine der aktuell zulässigen Zielseiten ausgewählt.

## Technisches Verhalten

- Weiterleitung mit HTTP-Status `302 Found`
- keine Zwischenspeicherung der Weiterleitungsantwort (`Cache-Control: no-store, private`)
- Ausschluss von der Suchmaschinenindexierung (`X-Robots-Tag: noindex`)
- HTTP-Status `404 Not Found`, wenn keine zulässige Zielseite verfügbar ist

## Entwicklung

Die lokalen Qualitätsprüfungen werden mit Composer ausgeführt:

```bash
composer install
composer check
```

## Lizenz

Dieses Projekt steht unter der [GNU Lesser General Public License 3.0 oder neuer](LICENSE).
