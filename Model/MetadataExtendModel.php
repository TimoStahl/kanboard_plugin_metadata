<?php

namespace Kanboard\Plugin\MetaMagik\Model;

use Kanboard\Model\MetadataModel;

/**
 * 任务元数据模型扩展
 *
 * @package  Kanboard\Model
 * @author   Frederic Guillot
 */
class MetadataExtendModel extends MetadataModel
{
    const TABLE = 'task_has_metadata';
    /**
     * 获取表名
     *
     * @abstract
     * @access protected
     * @return string
     */
    protected function getTable()
    {
        return 'task_has_metadata';
    }

    /**
     * 定义实体键（字段名）
     *
     * @access protected
     * @return string
     */
    protected function getEntityKey()
    {
        return 'task_id';
    }
}