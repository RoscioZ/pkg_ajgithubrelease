<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Content.Ajgithubrelease
 *
 * @copyright   (C) 2026 AlterJoomla!. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use AlterJoomla\Plugin\Content\Ajgithubrelease\Extension\Ajgithubrelease;
use Joomla\CMS\Cache\CacheControllerFactoryInterface;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Http\HttpFactory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new Ajgithubrelease(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('content', 'ajgithubrelease'),
                    $container->get(CacheControllerFactoryInterface::class),
                    (new HttpFactory())->getHttp()
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
