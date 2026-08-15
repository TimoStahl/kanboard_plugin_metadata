<?php

namespace Kanboard\Plugin\MetaMagik\Action;

use Kanboard\Model\TaskModel;
use Kanboard\Plugin\MetaMagik\Model\MetadataTypeModel;
use Kanboard\Action\Base;
use Kanboard\Controller\BaseController;

class SetCustomField extends Base
{
    /**
     * 当列移动时设置自定义字段的值
     *
     * @access public
     * @return string
     */
    public function getDescription()
    {
        return t('Set a value for a custom field when a task moves to a cloumn.');
    }

    /**
     * 获取兼容的事件列表
     *
     * @access public
     * @return array
     */
    public function getCompatibleEvents()
    {
        return array(
            TaskModel::EVENT_MOVE_COLUMN,
        );
    }

    /**
     * 获取该动作需要的参数（由用户定义）
     *
     * @access public
     * @return array
     */
    public function getActionRequiredParameters()
    {
        return array(
            'column_id' => t('Column'),
            'metakey' => $this->metadataTypeModel->getNameListInScope($this->request->getIntegerParam('project_id')),
            'metavalue' => t('Value to change Custom Field to:'),
        );
    }

    /**
     * 获取该事件需要的参数
     *
     * @access public
     * @return string[]
     */
    public function getEventRequiredParameters()
    {
        return array(
            'task_id',
            'task' => array(
                'project_id',
                'column_id',
            ),
        );
    }

    /**
     * 执行动作（根据事件设置自定义字段值）
     *
     * @access public
     * @param  array   $data   事件数据字典
     * @return bool            成功执行返回 true，否则返回 false
     */
    public function doAction(array $data)
    {
        $values = array(
            'key' => $this->getParam('metakey'),
            'value' => $this->getParam('metavalue'),
        );

        return $this->taskMetadataModel->save($data['task_id'], [$values['key'] => $values['value']]);
    }

    /**
     * 检查事件数据是否满足动作条件
     *
     * @access public
     * @param  array   $data   事件数据字典
     * @return bool
     */
    public function hasRequiredCondition(array $data)
    {
        return $data['task']['column_id'] == $this->getParam('column_id');
    }
}