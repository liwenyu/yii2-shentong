<?php
/**
 * Yii2 神通数据库扩展 - Command类
 * 
 * 神通数据库命令类，继承自 yii\db\Command
 * 处理神通数据库的特殊SQL执行需求
 * 
 * @author Auto Generated
 * @since 1.0.0
 */

namespace liwenyu\db\shentong;

/**
 * Command represents a 神通数据库 SQL statement to be executed against a database.
 * 
 * 神通数据库的Command类，处理参数绑定的特殊需求
 * 
 * {@inheritdoc}
 * 
 * @since 1.0.0
 */
class Command extends \yii\db\Command
{
    /**
     * {@inheritdoc}
     * 
     * 神通数据库的参数绑定处理，与Oracle类似
     */
    protected function bindPendingParams()
    {
        $paramsPassedByReference = [];
        foreach ($this->pendingParams as $name => $value) {
            if (\PDO::PARAM_STR === $value[1]) {
                $paramsPassedByReference[$name] = $value[0];
                $this->pdoStatement->bindParam($name, $paramsPassedByReference[$name], $value[1], strlen($value[0]));
            } else {
                $this->pdoStatement->bindValue($name, $value[0], $value[1]);
            }
        }
        $this->pendingParams = [];
    }
}

