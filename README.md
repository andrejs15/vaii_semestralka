# RealEstate

Andrej Serdel

5ZYI34

## Stručný opis projektu
RealEstate je webová aplikácia určená pre záujemcov o bývanie a slúži na prehliadanie, filtrovanie a správu ponúk nehnuteľností.

Aplikácia rozlišuje verejne dostupnú časť, registrovaných používateľov a správcu. Registrovaný používateľ môže vytvárať vlastné ponuky a spravovať iba svoje ponuky. Správca môže spravovať všetky ponuky a typy nehnuteľností.

## Testovacie používateľské účty

### Správca
- Používateľské meno: `admin`
- Heslo: `admin123`
- Rola: `admin`

### Registrovaný používateľ
- Používateľské meno: `testuser`
- Heslo: `user123`
- Rola: `user`

Nové účty vytvorené cez registráciu automaticky dostanú rolu `user`.

## Role v projekte

### Návštevník
Neprihlásený používateľ môže prezerať zoznam nehnuteľností, zobrazovať ich detail a používať dostupné filtrovanie a zoraďovanie. Nemôže vytvárať, upravovať ani odstraňovať ponuky.

### Registrovaný používateľ
Prihlásený používateľ s rolou `user` môže vytvárať nové ponuky nehnuteľností, zobrazovať zoznam svojich ponúk a upravovať alebo odstraňovať iba ponuky, ktorých je vlastníkom. Nemôže spravovať typy nehnuteľností ani cudzie ponuky.

### Správca
Používateľ s rolou `admin` môže upravovať a odstraňovať ľubovoľnú ponuku v systéme a môže vytvárať, upravovať a odstraňovať typy nehnuteľností. Má tiež prístup do chránenej administrátorskej časti.

## Prípady použitia podľa rolí

### Návštevník
- zobrazí zoznam aktuálne ponúkaných nehnuteľností,
- otvorí detail konkrétnej nehnuteľnosti,
- vyfiltruje nehnuteľnosti podľa zvolených kritérií,
- zoradí ponuky podľa ceny alebo času pridania,
- môže sa prihlásiť alebo vytvoriť používateľský účet.

### Registrovaný používateľ
- prihlási sa a odhlási zo svojho účtu,
- pridá novú ponuku nehnuteľnosti,
- zobrazí si zoznam vlastných ponúk,
- upraví údaje svojej existujúcej ponuky,
- odstráni svoju ponuku.

### Správca
- zobrazí a upraví ľubovoľnú ponuku v systéme,
- odstráni ľubovoľnú ponuku,
- pridáva, upravuje a odstraňuje typy nehnuteľností,
- má prístup k chránenej administrátorskej časti aplikácie.

## Implementované entity

### Používateľ
Reprezentuje používateľský účet. Obsahuje identifikátor, používateľské meno, meno, heslo uložené vo forme bezpečného hashu a rolu.

### Nehnuteľnosť
Hlavná entita aplikácie reprezentujúca jednu ponuku nehnuteľnosti. Obsahuje názov, cenu, lokalitu, popis, počet izieb, počet kúpeľní, rozlohu, štýl bývania, typ nehnuteľnosti a vlastníka.

### Typ nehnuteľnosti
Číselníková entita určujúca druh nehnuteľnosti, napríklad dom, byt, vila alebo chata.

## Vzťahy medzi implementovanými entitami

### Používateľ – Nehnuteľnosť: 1:N
Jeden používateľ môže vytvoriť viac ponúk. Každá nehnuteľnosť má jedného vlastníka.

### Typ nehnuteľnosti – Nehnuteľnosť: 1:N
Jeden typ môže byť použitý pri viacerých nehnuteľnostiach.

## Hlavné stránky aplikácie

### Domovská stránka / zoznam nehnuteľností
Zobrazuje dostupné ponuky a umožňuje ich filtrovanie a zoraďovanie.

### Detail nehnuteľnosti
Zobrazuje informácie o jednej nehnuteľnosti.

### Prihlásenie
Umožňuje používateľovi prihlásiť sa do aplikácie.

### Registrácia
Umožňuje vytvorenie nového používateľského účtu. Nový účet dostane rolu `user`.

### Pridanie nehnuteľnosti
Formulár na vytvorenie novej ponuky. Vlastníkom ponuky sa automaticky stane aktuálne prihlásený používateľ.

### Úprava nehnuteľnosti
Ponuku môže upraviť jej vlastník alebo správca.

### Moje ponuky
Zobrazuje nehnuteľnosti vytvorené aktuálne prihláseným používateľom.

### Typy nehnuteľností
Zoznam a detail typov sú verejné. Vytvárať, upravovať a odstraňovať typy môže iba správca.

### Administrátorská stránka
Je dostupná iba používateľovi s rolou `admin`.
