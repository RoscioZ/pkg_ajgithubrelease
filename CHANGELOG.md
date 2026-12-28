# Changelog

Tutte le modifiche rilevanti a **`pkg_ajgithubrelease`** sono documentate in questo file. / All notable changes to **`pkg_ajgithubrelease`** are documented in this file.

## - 2026-12-28

### 🇮🇹 Italiano
- **Rilascio iniziale nativo per Joomla! 6:** Pacchetto unico (`pkg_ajgithubrelease`) comprendente `plg_content_ajgithubrelease` e `plg_editors-xtd_ajgithubrelease`.
- **Shortcode `{ajghrelease owner/repo}`:** Recupera in tempo reale l'ultima Release GitHub tramite API REST con cache nativa Joomla! 6 (`CacheControllerFactoryInterface`).
- **Stili integrati (`card` e `compact`):** Gestiti tramite `WebAssetManager` (`joomla.asset.json`) con contatore download, dimensione file, checksum **SHA256** copiabile con un clic e note di rilascio espandibili.
- **Pulsante Editor-XTD:** Finestra modale nativa Joomla! 6 per inserire lo shortcode direttamente dalla barra degli strumenti dell'editor.
- **Aggiornamenti nativi Joomla! 6:** Configurato `<updateservers>` con controllo crittografico SHA256.

### 🇬🇧 English
- **Initial native release for Joomla! 6:** Unified package (`pkg_ajgithubrelease`) bundling `plg_content_ajgithubrelease` and `plg_editors-xtd_ajgithubrelease`.
- **Shortcode `{ajghrelease owner/repo}`:** Fetches the latest GitHub Release via REST API with native Joomla! 6 caching (`CacheControllerFactoryInterface`).
- **Built-in layouts (`card` and `compact`):** Powered by `WebAssetManager` (`joomla.asset.json`) featuring download count, file size, one-click copyable **SHA256** checksum, and collapsible release notes.
- **Editor-XTD button:** Native Joomla! 6 modal dialog to insert shortcodes directly from the editor toolbar.
- **Native Joomla! 6 updates:** Configured `<updateservers>` with SHA256 checksum verification.
