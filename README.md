# Yii2 神通数据库扩展

这是一个为 Yii2 框架提供神通数据库支持的扩展包。该扩展完全兼容 Yii2 的数据库接口，**无需修改现有代码**即可实现对神通数据库的支持。

## 特性

- ✅ 完全兼容 Yii2 数据库接口
- ✅ 无需修改现有代码
- ✅ 支持所有 Yii2 数据库操作（查询、插入、更新、删除等）
- ✅ 支持事务
- ✅ 支持 Schema 操作
- ✅ 支持 ActiveRecord

## 安装

### 通过 Composer 安装

```bash
composer require liwenyu/yii2-shentong
```

### 手动安装

1. 下载或克隆此仓库到 `vendor/liwenyu/yii2-shentong` 目录
2. 在 `composer.json` 中添加：

```json
{
    "autoload": {
        "psr-4": {
            "liwenyu\\db\\shentong\\": "vendor/liwenyu/yii2-shentong/src"
        }
    }
}
```

## 配置

在 Yii2 的配置文件中配置数据库连接：

### 基本配置

```php
return [
    'components' => [
        'db' => [
            'class' => 'liwenyu\db\shentong\Connection',
            'dsn' => 'oscar:host=localhost;port=2003;dbname=your_database',
            'username' => 'your_username',
            'password' => 'your_password',
            'charset' => 'utf8',
        ],
    ],
];
```

### 在配置文件中动态切换（推荐）

类似于达梦数据库的配置方式，可以在配置文件中根据 `db_type` 动态切换：

```php
$class = 'yii\db\Connection';
switch ($config['db_type']) {
    case 'shentong':
    case 'oscar':
        $class = 'liwenyu\db\shentong\Connection';
        $dsn = sprintf('oscar:host=%s;port=%s;dbname=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
    case 'mysql':
    default:
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s', 
            $config['hostname'], 
            $config['port'], 
            $config['dbname']
        );
        break;
}

$components['db'] = [
    'class' => $class,
    'dsn' => $dsn,
    'username' => $config['username'],
    'password' => $config['password'],
    'charset' => $config['db_encode'] ?? 'utf8',
];
```

## DSN 格式

神通数据库的 DSN 格式：

```
oscar:host=主机地址;port=端口;dbname=数据库名
```

或者：

```
shentong:host=主机地址;port=端口;dbname=数据库名
```

**注意**：神通数据库的 PDO 驱动名通常是 `oscar`。

## 使用示例

### 基本查询

```php
// 使用 Yii2 的标准方式，无需修改代码
$users = Yii::$app->db->createCommand('SELECT * FROM users')
    ->queryAll();

// 使用 ActiveRecord
$user = User::findOne(1);
```

### 事务

```php
$transaction = Yii::$app->db->beginTransaction();
try {
    // 执行数据库操作
    Yii::$app->db->createCommand()->insert('users', [
        'name' => 'test',
        'email' => 'test@example.com'
    ])->execute();
    
    $transaction->commit();
} catch (\Exception $e) {
    $transaction->rollBack();
    throw $e;
}
```

### Schema 操作

```php
// 创建表
Yii::$app->db->createCommand()->createTable('users', [
    'id' => 'pk',
    'name' => 'string(255)',
    'email' => 'string(255)',
])->execute();

// 添加列
Yii::$app->db->createCommand()->addColumn('users', 'age', 'integer')->execute();
```

## 兼容性说明

### 与 Oracle 的相似性

神通数据库与 Oracle 数据库在语法和特性上非常相似，因此本扩展基于 Yii2 的 Oracle 驱动实现。主要特性包括：

- 使用序列（Sequence）生成主键
- 使用双引号引用标识符
- 使用 ROWNUM 进行分页
- 使用 MERGE 语句实现 UPSERT

### 系统表访问

某些系统表（如 `DBA_USERS`）可能需要特殊权限。如果遇到权限问题，扩展会自动降级使用其他可访问的系统表。

## 常见问题

### 1. 连接失败

确保：
- 神通数据库的 PDO 驱动已正确安装
- DSN 格式正确
- 数据库服务正在运行
- 网络连接正常

### 2. 权限错误

如果遇到系统表访问权限问题，确保数据库用户有足够的权限访问系统表。

### 3. 字符编码

建议在配置中明确指定 `charset`，通常使用 `utf8` 或 `utf8mb4`。

## 开发

### 项目结构

```
yii2-shentong/
├── src/
│   ├── Connection.php          # 数据库连接类
│   ├── Command.php             # 命令执行类
│   ├── Schema.php              # Schema 元数据类
│   ├── QueryBuilder.php        # 查询构建器
│   └── ColumnSchemaBuilder.php # 列 Schema 构建器
├── composer.json
└── README.md
```

## 许可证

MIT License

## 贡献

欢迎提交 Issue 和 Pull Request！

## 更新日志

### 1.0.0

- 初始版本
- 支持基本的数据库操作
- 支持 Schema 操作
- 支持事务
- 完全兼容 Yii2 接口

