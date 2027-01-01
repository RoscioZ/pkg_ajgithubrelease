<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Content.Ajgithubrelease
 *
 * @copyright   (C) 2026 AlterJoomla!. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace AlterJoomla\Plugin\Content\Ajgithubrelease\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Cache\Controller\CallbackController;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Event\Plugin\AjaxEvent;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Http\Http;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Session\Session;
use Joomla\Event\SubscriberInterface;
use Joomla\Registry\Registry;
use Throwable;

final class Ajgithubrelease extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    public function __construct(
        $subject,
        array $config,
        private readonly CacheControllerFactoryInterface $cacheFactory,
        private readonly Http $http
    ) {
        parent::__construct($subject, $config);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'onContentPrepare'      => 'onContentPrepare',
            'onAjaxAjgithubrelease' => 'onAjaxAjgithubrelease',
        ];
    }

    public function onAjaxAjgithubrelease(AjaxEvent $event): void
    {
        $app = $this->getApplication();

        if (!$app instanceof CMSApplication || !Session::checkToken('get')) {
            return;
        }

        $user = $app->getIdentity();

        if ($user === null || $user->guest) {
            return;
        }

                $xtdInstance = $app->bootPlugin('ajgithubrelease', 'editors-xtd');
        if (method_exists($xtdInstance, 'loadLanguage')) {
            $xtdInstance->loadLanguage();
        }

        $wa = $app->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('plg_editors-xtd_ajgithubrelease');
        $wa->useScript('plg_editors-xtd_ajgithubrelease.button');

        $editorName   = $app->getInput()->getCmd('editor', 'jform_articletext');
        $xtdPlugin    = PluginHelper::getPlugin('editors-xtd', 'ajgithubrelease');
        $xtdParams    = new Registry(is_object($xtdPlugin) ? ($xtdPlugin->params ?? '') : '');
        $defaultOwner = trim((string) $xtdParams->get('default_owner', ''));
        $path = PluginHelper::getLayoutPath('editors-xtd', 'ajgithubrelease', 'modal');

        ob_start();
        include $path;
        $event->addResult((string) ob_get_clean());

    }

    public function onContentPrepare(ContentPrepareEvent $event): void
    {
        $context = $event->getContext();

        if ($context === 'com_finder.indexer') {
            return;
        }

        $item = $event->getItem();

        if (!isset($item->text) || !is_string($item->text)) {
            return;
        }

        if (!str_contains($item->text, '{ajghrelease')) {
            return;
        }

        $pattern = '/\{ajghrelease\s+([^}]+)\}/i';
        $hasMatch = false;

        $replaced = preg_replace_callback(
            $pattern,
            function (array $matches) use (&$hasMatch): string {
                $attrs = $this->parseShortcodeAttributes(trim($matches[1]));
                $repo  = $attrs['repo'] ?? '';

                if (!$this->isValidRepositorySlug($repo)) {
                    return $matches[0];
                }

                $hasMatch = true;

                return $this->renderReleaseWidget($repo, $attrs);
            },
            $item->text
        );

        if (is_string($replaced)) {
            $item->text = $replaced;
        }

        if ($hasMatch) {
            $this->registerAssets();
        }
    }

    private function registerAssets(): void
    {
        $app = $this->getApplication();

        if (!$app instanceof CMSApplication || !$app->isClient('site')) {
            return;
        }

        $wa = $app->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('plg_content_ajgithubrelease');
        $wa->useStyle('plg_content_ajgithubrelease.site');
        $wa->useScript('plg_content_ajgithubrelease.site');
    }

    /**
     * @return array<string, string>
     */
    private function parseShortcodeAttributes(string $raw): array
    {
        $raw = html_entity_decode(strip_tags($raw), ENT_QUOTES, 'UTF-8');
        $raw = trim($raw);

        if ($raw === '') {
            return [];
        }

        if (!str_contains($raw, '=')) {
            return ['repo' => trim($raw, "\"' \t\n\r\0\x0B")];
        }

        $attrs = [];
        if (preg_match_all('/([a-zA-Z0-9_-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\']+))/', $raw, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $key   = strtolower($match[1]);
                $value = $match[2] !== '' ? $match[2] : ($match[3] !== '' ? $match[3] : ($match[4] ?? ''));
                $attrs[$key] = trim($value);
            }
        }

        return $attrs;
    }

    private function isValidRepositorySlug(string $repo): bool
    {
        return preg_match('/^[a-zA-Z0-9_.-]+\/[a-zA-Z0-9_.-]+$/', $repo) === 1;
    }

    /**
     * @param   array<string, string>  $attrs
     */
    private function renderReleaseWidget(string $repo, array $attrs): string
    {
        $release = $this->getLatestReleaseData($repo);
        $repoUrl = 'https://github.com' . '/' . $repo;

        if ($release === null) {
            $msg = Text::sprintf(
                'PLG_CONTENT_AJGITHUBRELEASE_UNAVAILABLE',
                '<a href="' . htmlspecialchars($repoUrl . '/releases', ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">'
                . htmlspecialchars($repo, ENT_QUOTES, 'UTF-8') . '</a>'
            );

            return '<div class="ajghr-fallback">' . $msg . '</div>';
        }

        $defaultStyle = (string) $this->params->get('default_style', 'card');
        $style        = in_array($attrs['style'] ?? '', ['card', 'compact'], true) ? $attrs['style'] : $defaultStyle;
        $showNotes    = (int) $this->params->get('show_notes', 1) === 1;
        $showSha256   = (int) $this->params->get('show_sha256', 1) === 1;

        $asset = $this->selectAsset($release['assets'], $attrs['asset'] ?? '');

        $tagName     = $release['tag_name'];
        $releaseName = $release['name'] !== '' ? $release['name'] : $tagName;
        $releaseUrl  = $release['html_url'] !== '' ? $release['html_url'] : ($repoUrl . '/releases/latest');
        $downloadUrl = $asset['browser_download_url'] ?? $releaseUrl;
        $fileName    = $asset['name'] ?? ($repo . ' ' . $tagName);
        $downloads   = (int) ($asset['download_count'] ?? 0);
        $sizeLabel   = isset($asset['size']) ? $this->formatBytes((int) $asset['size']) : '';
        $sha256      = $this->extractSha256($asset['digest'] ?? '', $release['body']);

        $publishedLabel = '';
        if ($release['published_at'] !== '') {
            try {
                $publishedLabel = Text::sprintf(
                    'PLG_CONTENT_AJGITHUBRELEASE_RELEASED_ON',
                    HTMLHelper::_('date', $release['published_at'], Text::_('DATE_FORMAT_LC3'))
                );
            } catch (Throwable $e) {
                $publishedLabel = '';
            }
        }

        $cardClass = $style === 'compact' ? 'ajghr-card ajghr-compact' : 'ajghr-card';

        $html  = '<div class="' . $cardClass . '">';
        $html .= '<div class="ajghr-header">';
        $html .= '<div class="ajghr-title-group">';
        $html .= '<h3 class="ajghr-repo">' . htmlspecialchars($releaseName, ENT_QUOTES, 'UTF-8') . '</h3>';
        $html .= '<span class="ajghr-badge">' . htmlspecialchars($tagName, ENT_QUOTES, 'UTF-8') . '</span>';
        $html .= '</div>';

        if ($style === 'compact') {
            $html .= $this->renderActionButtons($downloadUrl, $fileName, $releaseUrl);
            $html .= '</div></div>';

            return $html;
        }

        $html .= '</div>';

        $metaItems = [];
        if ($publishedLabel !== '') {
            $metaItems[] = '<span>' . htmlspecialchars($publishedLabel, ENT_QUOTES, 'UTF-8') . '</span>';
        }
        if ($sizeLabel !== '') {
            $metaItems[] = '<span>' . htmlspecialchars($sizeLabel, ENT_QUOTES, 'UTF-8') . '</span>';
        }
                if ($downloads > 0) {
            $metaItems[] = '<span>' . htmlspecialchars(Text::sprintf('PLG_CONTENT_AJGITHUBRELEASE_DOWNLOADS', number_format($downloads, 0, ',', '.')), ENT_QUOTES, 'UTF-8') . '</span>';
        }

        if ($metaItems !== []) {
            $html .= '<div class="ajghr-meta">' . implode('', $metaItems) . '</div>';
        }

        $html .= $this->renderActionButtons($downloadUrl, $fileName, $releaseUrl);

        if ($showSha256 && $sha256 !== '') {
            $copyLabel   = htmlspecialchars(Text::_('PLG_CONTENT_AJGITHUBRELEASE_COPY'), ENT_QUOTES, 'UTF-8');
            $copiedLabel = htmlspecialchars(Text::_('PLG_CONTENT_AJGITHUBRELEASE_COPIED'), ENT_QUOTES, 'UTF-8');
            $safeHash    = htmlspecialchars($sha256, ENT_QUOTES, 'UTF-8');

            $html .= '<div class="ajghr-sha">';
            $html .= '<strong>' . htmlspecialchars(Text::_('PLG_CONTENT_AJGITHUBRELEASE_SHA256_LABEL'), ENT_QUOTES, 'UTF-8') . ':</strong> ';
            $html .= '<code>' . $safeHash . '</code>';
            $html .= '<button type="button" class="ajghr-copy-btn" data-sha256="' . $safeHash . '" data-label-copy="' . $copyLabel . '" data-label-copied="' . $copiedLabel . '">' . $copyLabel . '</button>';
            $html .= '</div>';
        }

        if ($showNotes && trim($release['body']) !== '') {
            $html .= '<details class="ajghr-notes">';
            $html .= '<summary>' . htmlspecialchars(Text::_('PLG_CONTENT_AJGITHUBRELEASE_NOTES_TOGGLE'), ENT_QUOTES, 'UTF-8') . '</summary>';
            $html .= '<div class="ajghr-notes-body">' . nl2br(htmlspecialchars(trim($release['body']), ENT_QUOTES, 'UTF-8')) . '</div>';
            $html .= '</details>';
        }

        $html .= '</div>';

        return $html;
    }

       private function renderActionButtons(string $downloadUrl, string $fileName, string $releaseUrl): string
    {
        $btnDownload = htmlspecialchars(Text::sprintf('PLG_CONTENT_AJGITHUBRELEASE_BTN_DOWNLOAD', $fileName), ENT_QUOTES, 'UTF-8');
        $btnGithub   = htmlspecialchars(Text::_('PLG_CONTENT_AJGITHUBRELEASE_BTN_GITHUB'), ENT_QUOTES, 'UTF-8');

        $html  = '<div class="ajghr-actions">';
        $html .= '<a class="ajghr-btn ajghr-btn-primary" href="' . htmlspecialchars($downloadUrl, ENT_QUOTES, 'UTF-8') . '" rel="noopener noreferrer">' . $btnDownload . '</a>';
        $html .= '<a class="ajghr-btn ajghr-btn-secondary" href="' . htmlspecialchars($releaseUrl, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">' . $btnGithub . '</a>';
        $html .= '</div>';

        return $html;
    }

    /**
     * @return array{
     *     tag_name: string,
     *     name: string,
     *     html_url: string,
     *     published_at: string,
     *     body: string,
     *     assets: array<int, array<string, mixed>>
     * }|null
     */
    private function getLatestReleaseData(string $repo): ?array
    {
        $ttlMinutes = max(5, (int) $this->params->get('cache_ttl', 360));

        try {
            /** @var CallbackController $cache */
            $cache = $this->cacheFactory->createCacheController('callback', [
                'defaultgroup' => 'plg_content_ajgithubrelease',
                'caching'      => true,
                'lifetime'     => $ttlMinutes,
            ]);

            $data = $cache->get(
                fn(): ?array => $this->fetchFromGithubApi($repo),
                [$repo],
                md5('ajghrelease_' . $repo)
            );

            return is_array($data) ? $data : null;
        } catch (Throwable $e) {
            return $this->fetchFromGithubApi($repo);
        }
    }

    /**
     * @return array{
     *     tag_name: string,
     *     name: string,
     *     html_url: string,
     *     published_at: string,
     *     body: string,
     *     assets: array<int, array<string, mixed>>
     * }|null
     */
    private function fetchFromGithubApi(string $repo): ?array
    {
        $apiUrl  = 'https://api.github.com/repos/'.$repo.'/releases/latest';
        $headers = [
            'Accept'     => 'application/vnd.github+json',
            'User-Agent' => 'AlterJoomla-GitHubRelease-Plugin/1.0',
        ];

        $token = trim((string) $this->params->get('github_token', ''));
        if ($token !== '') {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        try {
            $response = $this->http->get($apiUrl, $headers, 10);

                        if ($response->getStatusCode() !== 200) {
                return null;
            }

            $decoded = json_decode((string) $response->getBody(), true);

            if (!is_array($decoded) || empty($decoded['tag_name'])) {
                return null;
            }

            $assets = [];
            if (isset($decoded['assets']) && is_array($decoded['assets'])) {
                foreach ($decoded['assets'] as $item) {
                    if (is_array($item)) {
                        $assets[] = $item;
                    }
                }
            }

            return [
                'tag_name'     => (string) ($decoded['tag_name'] ?? ''),
                'name'         => (string) ($decoded['name'] ?? ''),
                'html_url'     => (string) ($decoded['html_url'] ?? ''),
                'published_at' => (string) ($decoded['published_at'] ?? ''),
                'body'         => (string) ($decoded['body'] ?? ''),
                'assets'       => $assets,
            ];
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * @param   array<int, array<string, mixed>>  $assets
     * @return  array<string, mixed>
     */
    private function selectAsset(array $assets, string $preferredName): array
    {
        if ($assets === []) {
            return [];
        }

        if ($preferredName !== '') {
            foreach ($assets as $asset) {
                if (($asset['name'] ?? '') === $preferredName) {
                    return $asset;
                }
            }
        }

        foreach ($assets as $asset) {
            $name = (string) ($asset['name'] ?? '');
            if (str_ends_with(strtolower($name), '.zip')) {
                return $asset;
            }
        }

        return $assets[0];
    }

    private function extractSha256(string $digest, string $body): string
    {
        if (str_starts_with(strtolower($digest), 'sha256:')) {
            $hash = substr($digest, 7);
            if (preg_match('/^[a-f0-9]{64}$/i', $hash) === 1) {
                return strtolower($hash);
            }
        }

        if (preg_match('/\b([a-f0-9]{64})\b/i', $body, $match) === 1) {
            return strtolower($match[1]);
        }

        return '';
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = (int) floor(log($bytes, 1024));
        $power = min($power, count($units) - 1);
        $value = $bytes / (1024 ** $power);

        return number_format($value, $power === 0 ? 0 : 1, ',', '.') . ' ' . $units[$power];
    }
}
