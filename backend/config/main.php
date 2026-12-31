<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'name' => 'Panel de Administración',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    'container' => [
        'definitions' => [
            \yii\grid\GridView::class => [
                'dataColumnClass' => \backend\grid\DataColumn::class,
                'pager' => ['class' => \yii\bootstrap5\LinkPager::class],
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover align-middle'],
                'layout' => "{summary}\n<div class=\"table-responsive\">{items}</div>\n{pager}",
            ],
        ],
    ],
    'components' => [
        'formatter' => [
            'class' => \backend\i18n\AdminFormatter::class,
        ],
        'request' => [
            'csrfParam' => '_csrf-backend',
            'csrfCookie' => [
                'httpOnly' => true,
                'sameSite' => \yii\web\Cookie::SAME_SITE_LAX,
            ],
        ],
        'response' => [
            'on beforeSend' => static function ($event): void {
                $headers = $event->sender->headers;
                $headers->set('X-Content-Type-Options', 'nosniff');
                $headers->set('X-Frame-Options', 'SAMEORIGIN');
                $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
                $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
                $headers->set(
                    'Content-Security-Policy',
                    "default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'"
                );
            },
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => [
                'name' => '_identity-backend',
                'httpOnly' => true,
                'sameSite' => \yii\web\Cookie::SAME_SITE_LAX,
            ],
        ],
        'session' => [
            'name' => 'advanced-backend',
            'cookieParams' => [
                'httpOnly' => true,
                'sameSite' => \yii\web\Cookie::SAME_SITE_LAX,
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [],
        ],
        'urlManagerFrontend' => [
            'class' => \yii\web\UrlManager::class,
            'hostInfo' => $params['frontendHostInfo'] ?? 'http://127.0.0.1:8080',
            'baseUrl' => $params['frontendBaseUrl'] ?? '',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [],
        ],
    ],
    'params' => $params,
];
