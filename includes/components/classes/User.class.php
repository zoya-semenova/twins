<?php

namespace PCG;

/**
 * Класс для работы с текущим пользователем сайта
 * (без разницы залогиненым или не залогиненым)
 *
 * @author max
 * @package \PCG
 * @example /includes/components/classes/User.class.php
 */
class User {
    use \PCG\traits\CallNoExistMethods;

    /**
     * Метод стартует сессию
     *
     * @param string $siteDomain - переменная SITE_DOMAIN из роутера (./includes/components/core/router.class.php)
     * @param string $siteFolder - переменная SITE_FOLDER из роутера (./includes/components/core/router.class.php)
     */
    public static function sessionStart($siteDomain, $siteFolder) {
        $host = parse_url($siteDomain);

        if (strpos($host['host'], 'www.') === 0) {
            $host['host'] = substr($host['host'], 4);
        }
        $session_domain = '.'.$host['host'];
        session_set_cookie_params(ini_get('session.cookie_lifetime'), $siteFolder.'/', $session_domain);
        session_start();
    }

    /**
     * Метод проверяет наличие доступов у пользователя
     *
     * @return boolean
     */
    public static function hasAccess($module, $action) {
        return (isset($_SESSION['access'][$module]) && is_array($_SESSION['access'][$module]) &&
                isset($_SESSION['access'][$module][$action]) && $_SESSION['access'][$module][$action]);
    }

    /**
     * Метод проверяет может ли пользователь видеть ошибки
     *
     * @return boolean
     */
    public static function canSeeErrors() {
        return (self::hasAccess('admin', 'view_errors') === true || DEVELOPER_MODE === true);
    }
}
