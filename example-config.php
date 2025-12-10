<?php
/**
 * 神通数据库配置示例
 * 
 * 在现有的 Yii2 项目配置文件中，可以这样配置神通数据库支持
 */

// 在 main-local.php 或类似配置文件中

require_once('db-config.php');

$components = [];
if (!isset($config['db_type']) || $config['db_type'] == '') {
    $config['db_type'] = 'mysql';
}

$class = 'yii\db\Connection';
switch ($config['db_type']) {
    case 'oracle':
        $dsn = sprintf('oci:dbname=%s:%s/%s;charset=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname'], 
            $config['db_encode']
        );
        break;
    case 'dm':
        $class = 'luguohuakai\db\dm\Connection';
        $dsn = sprintf('dm:host=%s:%s;schema=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
    case 'shentong':
    case 'oscar':
        // 神通数据库配置
        $class = 'liwenyu\db\shentong\Connection';
        $dsn = sprintf('oscar:host=%s;port=%s;dbname=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
    case 'mssql':
        $dsn = sprintf('sqlsrv:Server=%s,%s;Database=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
    case 'pgsql_hailiang':
    case 'pgsql':
        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
    default:
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
}

// 主数据库配置
if (isset($config['hostname'])) {
    $components['db'] = [
        'class' => $class,
        'dsn' => $dsn,
        'username' => $config['username'],
        'password' => $config['password'],
        'charset' => $config['db_encode'] ?? 'utf8',
        'enableSchemaCache' => YII_ENV_PROD ?? false
    ];
}

return [
    'components' => $components,
];

