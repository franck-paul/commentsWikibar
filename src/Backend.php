<?php

/**
 * @brief commentsWikibar, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\commentsWikibar;

use Dotclear\App;
use Dotclear\Core\Backend\Favorites;
use Dotclear\Core\Backend\Menus;
use Dotclear\Helper\Process\TraitProcess;

class Backend
{
    use TraitProcess;

    public static function init(): bool
    {
        // dead but useful code, in order to have translations
        __('Comments Wikibar');
        __('Adds a formatting toolbar when public comments use the wiki syntax');

        return self::status(My::checkContext(My::BACKEND));
    }

    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        My::addBackendMenuItem(Menus::MENU_BLOG);

        /* Register favorite */
        App::behavior()->addBehaviors([
            'adminDashboardFavoritesV2' => static function (Favorites $favorites): string {
                $favorites->register('commentsWikibar', [
                    'title'          => __('Comments Wikibar'),
                    'url'            => My::manageUrl(),
                    'menu-icon'      => My::icon(),
                    'dashboard-icon' => My::icon(),
                    'permissions'    => My::checkContext(My::MENU),
                ]);

                return '';
            },
        ]);

        return true;
    }
}
