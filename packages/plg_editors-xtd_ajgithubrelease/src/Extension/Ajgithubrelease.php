<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  EditorsXtd.Ajgithubrelease
 *
 * @copyright   (C) 2026 AlterJoomla!. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace AlterJoomla\Plugin\EditorsXtd\Ajgithubrelease\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Editor\Button\Button;
use Joomla\CMS\Event\Editor\EditorButtonsSetupEvent;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Session\Session;
use Joomla\Event\SubscriberInterface;

final class Ajgithubrelease extends CMSPlugin implements SubscriberInterface
{
    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onEditorButtonsSetup' => 'onEditorButtonsSetup',
            'onAjaxAjgithubrelease' => 'onAjaxAjgithubrelease',
        ];
    }

    public function onEditorButtonsSetup(EditorButtonsSetupEvent $event): void
    {
        $subject  = $event->getButtonsRegistry();
        $disabled = $event->getDisabledButtons();

        if (in_array($this->_name, $disabled, true)) {
            return;
        }

        $app = $this->getApplication();

        if (!$app instanceof CMSApplication) {
            return;
        }

        $user = $app->getIdentity();

        if ($user === null || $user->guest) {
            return;
        }

        $this->loadLanguage();

        $editorId = $event->getEditorId();
        $link     = 'index.php?option=com_ajax&plugin=ajgithubrelease&group=editors-xtd&format=html&tmpl=component'
            . '&editor=' . rawurlencode($editorId)
            . '&' . Session::getFormToken() . '=1';

        $button = new Button(
            $this->_name,
            [
                'action'  => 'modal',
                'link'    => $link,
                'text'    => Text::_('PLG_EDITORS-XTD_AJGITHUBRELEASE_BUTTON_LABEL'),
                'icon'    => 'download',
                'name'    => $this->_type . '_' . $this->_name,
                'options' => [
                    'height'     => '420px',
                    'width'      => '560px',
                    'modalWidth' => '50',
                ],
            ]
        );

        $subject->add($button);
    }

    public function onAjaxAjgithubrelease(): string
    {
        $app = $this->getApplication();

        if (!$app instanceof CMSApplication || !Session::checkToken('get')) {
            return '';
        }

        $user = $app->getIdentity();

        if ($user === null || $user->guest) {
            return '';
        }

        $this->loadLanguage();

        $wa = $app->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('plg_editors-xtd_ajgithubrelease');
        $wa->useScript('plg_editors-xtd_ajgithubrelease.button');

        $editorName   = $app->getInput()->getCmd('editor', 'jform_articletext');
        $defaultOwner = trim((string) $this->params->get('default_owner', ''));

        $path = PluginHelper::getLayoutPath('editors-xtd', 'ajgithubrelease', 'modal');

        ob_start();
        include $path;

        return (string) ob_get_clean();
    }
}
