# Pacchetto Release GitHub (`pkg_ajgithubrelease`) — GitHub Release Embed Package for Joomla! 6

[![CI Watch](https://img.shields.io/github/actions/workflow/status/RoscioZ/pkg_ajgithubrelease/compatibility-watch.yml?branch=main&label=CI%20Watch&logo=github)](https://github.com/RoscioZ/pkg_ajgithubrelease/actions)
[![Release](https://img.shields.io/github/v/release/RoscioZ/pkg_ajgithubrelease?label=releases&color=blue)](https://github.com/RoscioZ/pkg_ajgithubrelease/releases)
![Joomla! 6](https://img.shields.io/badge/Joomla!-6.x-5091CD?logo=joomla&logoColor=white)
![PHP 8.1 - 8.5](https://img.shields.io/badge/PHP-8.1%20--%208.5-777BB4?logo=php&logoColor=white)
![License GPL-2.0](https://img.shields.io/badge/License-GPL--2.0-green)

## 🇮🇹 Italiano

Pacchetto nativo per **Joomla! 6** che permette di inserire in qualsiasi articolo una scheda download elegante e sempre aggiornata all'ultima **Release di GitHub** tramite un semplice shortcode o direttamente dal pulsante nell'editor.

### Estensioni incluse nel pacchetto
- **`plg_content_ajgithubrelease` (Plugin `content`):** Interpreta lo shortcode `{ajghrelease owner/repo}`, interroga l'API di GitHub sfruttando la cache nativa di Joomla! 6 e mostra versione, pulsante download diretto dell'asset `.zip`, conteggio download, dimensione file, checksum **SHA256** copiabile e note di rilascio espandibili.
- **`plg_editors-xtd_ajgithubrelease` (Plugin `editors-xtd`):** Aggiunge il pulsante **Release GitHub** nella barra degli strumenti dell'editor di Joomla! con finestra modale nativa per inserire lo shortcode con un clic.

### Requisiti
- **Joomla! CMS:** `6.0` o superiore
- **PHP:** `8.1` – `8.5`

---

## 🇬🇧 English

Native **Joomla! 6** package allowing you to embed a clean, auto-updating **GitHub Release** download card inside any article via a simple shortcode or directly from the editor toolbar button.

### Included Extensions
- **`plg_content_ajgithubrelease` (`content` Plugin):** Parses `{ajghrelease owner/repo}`, queries the GitHub API using Joomla! 6 native caching, and renders the latest version badge, direct `.zip` asset download button, download counter, file size, copyable **SHA256** checksum, and collapsible release notes.
- **`plg_editors-xtd_ajgithubrelease` (`editors-xtd` Plugin):** Adds a **GitHub Release** button to the Joomla! editor toolbar with a native modal dialog for one-click shortcode insertion.

### Requirements
- **Joomla! CMS:** `6.0` or higher
- **PHP:** `8.1` – `8.5`

---

## Licenza / License
Rilasciato sotto licenza **GNU General Public License v2.0 o successiva** (`GPL-2.0`).
