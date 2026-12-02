<?php

declare(strict_types=1);

return [
    'bootstrap' => [
        \common\bootstrap\MailerBootstrap::class,
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                // ...
            ],
        ],
    ],
    'on beforeAction' => function ($event) {
        $route = $event->action->uniqueId; // Contoh: 'post/create', 'role/index'

        // Route publik yang bebas diakses tanpa cek permission RBAC
        $publicRoutes = ['site/index', 'site/login', 'site/error', 'site/logout'];
        if (in_array($route, $publicRoutes)) {
            return;
        }

        // Wajib login dulu
        if (Yii::$app->user->isGuest) {
            Yii::$app->user->loginRequired();
            $event->isValid = false;
            return;
        }

        // Bypass khusus superadmin bernama 'admin' agar tidak pernah terkunci
        if (Yii::$app->user->can('admin')) {
            return;
        }

        // Cek apakah user memiliki permission sesuai route yang diakses
        if (!Yii::$app->user->can($route)) {
            throw new \yii\web\ForbiddenHttpException('Anda tidak memiliki izin untuk mengakses halaman ini (' . $route . ').');
        }
    },
];
