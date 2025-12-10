<?php
/**
 * Yii2 神通数据库扩展 - Connection类
 * 
 * 神通数据库连接类，继承自 yii\db\Connection
 * 提供对神通数据库的完整支持
 * 
 * @author Auto Generated
 * @since 1.0.0
 */

namespace liwenyu\db\shentong;

use yii\db\Connection as BaseConnection;

/**
 * Connection represents a connection to a 神通数据库 via PDO.
 * 
 * 使用示例：
 * ```php
 * $connection = new \liwenyu\db\shentong\Connection([
 *     'dsn' => 'oscar:host=localhost;port=2003;dbname=test',
 *     'username' => 'username',
 *     'password' => 'password',
 *     'charset' => 'utf8',
 * ]);
 * $connection->open();
 * ```
 */
class Connection extends BaseConnection
{
    /**
     * {@inheritdoc}
     */
    public $schemaMap = [
        'oscar' => 'liwenyu\db\shentong\Schema',
        'shentong' => 'liwenyu\db\shentong\Schema',
    ];

    /**
     * {@inheritdoc}
     */
    public $commandMap = [
        'oscar' => 'liwenyu\db\shentong\Command',
        'shentong' => 'liwenyu\db\shentong\Command',
    ];

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        // 确保schemaMap和commandMap已设置
        if (!isset($this->schemaMap['oscar'])) {
            $this->schemaMap['oscar'] = 'liwenyu\db\shentong\Schema';
        }
        if (!isset($this->schemaMap['shentong'])) {
            $this->schemaMap['shentong'] = 'liwenyu\db\shentong\Schema';
        }
        if (!isset($this->commandMap['oscar'])) {
            $this->commandMap['oscar'] = 'liwenyu\db\shentong\Command';
        }
        if (!isset($this->commandMap['shentong'])) {
            $this->commandMap['shentong'] = 'liwenyu\db\shentong\Command';
        }
    }
}

