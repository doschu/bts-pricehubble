# 🏠 Immobilien Dossier Form - PHP Edition

Eine vollständige Immobilien-Dossier-Verwaltung optimiert für **IONOS Webhosting Plus**.

## ✨ Features

- ✅ **Dossier erstellen** mit umfangreichem Formular
- ✅ **Automatischer E-Mail-Versand** an timo.blum@bts-steuer.de
- ✅ **Bestätigungsseite** nach erfolgreicher Einreichung
- ❌ **KEINE Dossier-Anzeige** - Daten werden nur gespeichert und per E-Mail gesendet

## 🚀 Schnellstart

### 1. Datenbank einrichten (2 Min)

```sql
-- In phpMyAdmin: api/database.sql ausführen
```

### 2. Build erstellen (1 Min)

```bash
pnpm install
pnpm build
```

### 3. Per SFTP hochladen (5 Min)

- `dist/public/*` → Root-Verzeichnis `/`
- `api/*` → `/api/` Ordner

📖 **Detaillierte Anleitung:** Siehe `DEPLOYMENT_IONOS.md`

## 🛠️ Tech Stack

- **Frontend:** React 19 + TypeScript + Vite + TailwindCSS
- **Backend:** PHP 8.4 REST-API
- **Datenbank:** MySQL (mit Fallback auf Dateispeicherung)
- **UI:** shadcn/ui Komponenten

## 📁 Projektstruktur

```
pricehubble_form_clone/
├── api/                    # PHP Backend
│   ├── config.php         # DB-Konfiguration
│   ├── dossiers.php       # REST-API
│   └── database.sql       # SQL-Schema
├── client/src/            # React Frontend
│   ├── pages/            # Seiten-Komponenten
│   ├── components/       # UI-Komponenten
│   └── lib/api.ts        # API-Client
├── dist/public/          # Build-Output
└── docs/                 # Dokumentation
```

## 🔧 Lokale Entwicklung

```bash
# Dependencies installieren
pnpm install

# Dev-Server starten
pnpm dev

# Production Build
pnpm build

# Type Checking
pnpm check
```

## 📚 Dokumentation

- `QUICKSTART.md` - Deployment in 3 Schritten
- `DEPLOYMENT_IONOS.md` - Detaillierte Anleitung
- `api/database.sql` - Datenbank-Schema

## 🌐 API-Endpunkte

| Endpunkt            | Methode | Beschreibung      |
| ------------------- | ------- | ----------------- |
| `/api/dossiers.php` | POST    | Dossier erstellen |

**Hinweis:** Alle anderen Endpunkte (GET, PUT, DELETE) wurden entfernt, da die Anwendung im "Nur-E-Mail"-Modus arbeitet.

## ⚙️ Anforderungen

### Server (IONOS Webhosting Plus)

- Apache 2.4+
- PHP 8.0+ (optimal: 8.4)
- MySQL 5.7+ (optional - Fallback auf Dateispeicherung)
- mod_rewrite aktiviert

### Entwicklung

- Node.js 20+
- pnpm 10+

## 📞 Support

Bei Problemen:

1. Siehe `DEPLOYMENT_IONOS.md` (Troubleshooting)
2. IONOS Support: 0721 170 4988

## 📄 Lizenz

MIT

---

**Entwickelt für IONOS Webhosting Plus** 🚀
