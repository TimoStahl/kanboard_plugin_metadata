<?php

namespace Kanboard\Plugin\MetaMagik\Filter;

use Kanboard\Core\Filter\FilterInterface;
use Kanboard\Model\MetadataModel;
use Kanboard\Model\TaskModel;
use Kanboard\Model\TaskMetadataModel;
use Kanboard\Filter\BaseFilter;
use PicoDb\Database;

/**
 * 元数据字段过滤器类
 * 
 * 作者 Craig Crosby
 *
 */
class MetaFieldFilter extends BaseFilter implements FilterInterface
{
    const TABLE = 'task_has_metadata';
    /**
     * 数据库对象
     *
     * @access private
     * @var Database
     */
    private $db;

    /**
     * 获取搜索属性
     *
     * @access public
     * @return string[]
     */
    public function getAttributes()
    {
        return array('metakey');
    }

    /**
     * 设置数据库对象
     *
     * @access public
     * @param  Database $db
     * @return $this
     */
    public function setDatabase(Database $db)
    {
        $this->db = $db;
        return $this;
    }

    /**
     * 应用过滤器
     *
     * @access public
     * @return FilterInterface
     */
    public function apply()
    {
        $metafield = $this->db
            ->table(self::TABLE)
            ->ilike('name', '%'.$this->value.'%')
            ->asc('task_id')
            ->findAllByColumn('task_id');
            
        $task_ids = $metafield;

        if (isset($task_ids) && !empty($task_ids)) { return $this->query->in(TaskModel::TABLE.'.id', $task_ids); } else { return $this->query->in(TaskModel::TABLE.'.id', [0]); }

    }
}
