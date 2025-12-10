<?php
/**
 * Yii2 神通数据库扩展 - ColumnSchemaBuilder类
 * 
 * 神通数据库列Schema构建器，继承自 yii\db\ColumnSchemaBuilder
 * 处理神通数据库的列类型定义
 * 
 * @author Auto Generated
 * @since 1.0.0
 */

namespace liwenyu\db\shentong;

use yii\db\ColumnSchemaBuilder as AbstractColumnSchemaBuilder;

/**
 * ColumnSchemaBuilder is the schema builder for 神通数据库.
 * 
 * 神通数据库的列Schema构建器，基于Oracle实现
 * 
 * @author Auto Generated
 * @since 1.0.0
 */
class ColumnSchemaBuilder extends AbstractColumnSchemaBuilder
{
    /**
     * {@inheritdoc}
     */
    protected function buildUnsignedString()
    {
        return $this->isUnsigned ? ' UNSIGNED' : '';
    }

    /**
     * {@inheritdoc}
     */
    public function __toString()
    {
        switch ($this->getTypeCategory()) {
            case self::CATEGORY_PK:
                $format = '{type}{length}{check}{append}';
                break;
            case self::CATEGORY_NUMERIC:
                $format = '{type}{length}{unsigned}{default}{notnull}{check}{append}';
                break;
            default:
                $format = '{type}{length}{default}{notnull}{check}{append}';
        }

        return $this->buildCompleteString($format);
    }
}

