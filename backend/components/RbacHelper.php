<?php

namespace backend\components;

use Yii;
use yii\helpers\Inflector;

class RbacHelper
{
    /**
     * Memindai semua controller & action di backend/controllers
     * Return: ['post' => ['post/index', 'post/view', 'post/create', ...], ...]
     */
    public static function getAvailableRoutes(): array
    {
        $routes = [];
        $controllerPath = Yii::getAlias('@backend/controllers');
        $files = glob($controllerPath . '/*Controller.php');

        foreach ($files as $file) {
            $className = basename($file, '.php');
            // Lewati SiteController karena biasanya untuk login/error/dashboard umum
            if ($className === 'SiteController') {
                continue;
            }

            $controllerId = Inflector::camel2id(substr($className, 0, -10));
            $fullClass = 'backend\\controllers\\' . $className;

            if (!class_exists($fullClass)) {
                continue;
            }

            $reflection = new \ReflectionClass($fullClass);
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $methodName = $method->getName();
                if (strpos($methodName, 'action') === 0 && $methodName !== 'actions') {
                    $actionId = Inflector::camel2id(substr($methodName, 6));
                    $routes[$controllerId][] = "{$controllerId}/{$actionId}";
                }
            }
        }

        ksort($routes);
        return $routes;
    }

    /**
     * Filter array item menu Yii Nav secara otomatis berdasarkan permission route
     */
    public static function filterMenuItems(array $items): array
    {
        $filtered = [];

        foreach ($items as $item) {
            // Jika punya submenu (items), filter secara rekursif
            if (isset($item['items'])) {
                $item['items'] = self::filterMenuItems($item['items']);
                if (!empty($item['items'])) {
                    $filtered[] = $item;
                }
                continue;
            }

            // Cek hak akses berdasarkan URL menu
            if (isset($item['url']) && is_array($item['url'])) {
                $route = ltrim($item['url'][0], '/');
                // Jika URL hanya nama controller (misal '/post'), anggap 'post/index'
                if (strpos($route, '/') === false) {
                    $route .= '/index';
                }

                // Tampilkan hanya jika user punya akses (atau jika route adalah dashboard utama)
                if ($route === 'site/index' || Yii::$app->user->can($route)) {
                    $filtered[] = $item;
                }
            } else {
                $filtered[] = $item;
            }
        }

        return $filtered;
    }

    /**
     * Menghasilkan array menu otomatis berdasarkan permission RBAC milik user yang sedang login.
     * Hanya mengambil route berakhiran '/index' agar menu mengarah ke halaman utama tiap modul.
     */
    public static function getDynamicMenu(): array
    {
        $menuItems = [
            ['label' => 'Dashboard', 'url' => ['/site/index']],
        ];

        if (Yii::$app->user->isGuest) {
            return $menuItems;
        }

        $auth = Yii::$app->authManager;
        $userId = Yii::$app->user->id;

        // Jika role 'admin', ambil semua controller yang tersedia di folder controllers
        if (Yii::$app->user->can('admin')) {
            $allRoutes = self::getAvailableRoutes();
            foreach ($allRoutes as $controllerId => $routes) {
                if (in_array("{$controllerId}/index", $routes)) {
                    $menuItems[] = [
                        'label' => Inflector::camel2words($controllerId),
                        'url' => ["/{$controllerId}/index"],
                    ];
                }
            }
            return $menuItems;
        }

        // Untuk role selain admin, ambil daftar permission yang sudah dicentang untuk user tersebut
        $permissions = $auth->getPermissionsByUser($userId);

        foreach ($permissions as $route => $permission) {
            // Ambil hanya route berakhiran '/index' (contoh: 'post/index' -> menu 'Post')
            if (substr($route, -6) === '/index') {
                $controllerId = substr($route, 0, -6);
                $menuItems[] = [
                    'label' => Inflector::camel2words($controllerId),
                    'url' => ["/{$route}"],
                ];
            }
        }

        return $menuItems;
    }

}
