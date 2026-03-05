# Ristorante Marconi - Pannello Admin

## Panoramica
Sito web di amministrazione per la gestione della carta dei vini del Ristorante Marconi.
Permette di visualizzare, inserire, modificare ed eliminare i vini in catalogo.

## Stack Tecnologico
- **Backend**: PHP 8.x
- **Database**: MySQL 8.x
- **Frontend**: HTML5, CSS3, Bootstrap 5.3
- **Web server**: Apache (XAMPP consigliato per sviluppo locale)

## Struttura del Progetto
```
ristorante-marconi/
├── CLAUDE.md               # Questo file
├── config/
│   └── db.php              # Configurazione connessione database
├── sql/
│   └── schema.sql          # Schema DB + dati di esempio
├── css/
│   └── style.css           # Stili personalizzati
├── index.php               # Home - lista vini
├── inserisci.php           # Inserimento nuovo vino
├── modifica.php            # Modifica vino esistente
└── elimina.php             # Eliminazione vino
```

## Schema del Database

### Tabelle
- **PROVINCE**: province italiane con regione di appartenenza
- **CANTINA**: cantine vinicole, collegate a una provincia
- **VINO**: vini in catalogo, collegati a una cantina

### Relazioni
```
PROVINCE (1) --- (N) CANTINA (1) --- (N) VINO
```

## Setup Locale (XAMPP)

1. Avviare XAMPP (Apache + MySQL)
2. Importare il database:
   ```
   mysql -u root -p < sql/schema.sql
   ```
   Oppure tramite phpMyAdmin: importare `sql/schema.sql`
3. Configurare le credenziali DB in `config/db.php`
4. Copiare la cartella in `htdocs/ristorante-marconi/`
5. Aprire `http://localhost/ristorante-marconi/`

## Configurazione Database
Modificare `config/db.php` con i propri parametri:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ristorante_marconi');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Pagine

| File | URL | Descrizione |
|------|-----|-------------|
| `index.php` | `/` | Lista vini con modifica/elimina |
| `inserisci.php` | `/inserisci.php` | Form inserimento vino |
| `modifica.php` | `/modifica.php?id=X` | Form modifica vino precompilato |
| `elimina.php` | `/elimina.php?id=X` | Eliminazione vino (redirect) |

## Convenzioni di Codice
- PHP: indentazione 4 spazi, query con prepared statements (PDO)
- Nessun SQL inline nelle pagine: tutta la logica DB in blocchi dedicati
- Escape output con `htmlspecialchars()` per prevenire XSS
- Redirect dopo POST per prevenire doppio invio (PRG pattern)

## Sicurezza
- Tutte le query usano prepared statements per prevenire SQL injection
- Output HTML sempre escaped con `htmlspecialchars()`
- Validazione lato server su tutti i campi prima dell'inserimento
- Conferma JavaScript prima dell'eliminazione
