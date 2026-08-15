<?php

namespace Kanboard\Plugin\MetaMagik\Controller;
/**
 * 元数据控制器
 *
 * @package  Kanboard\Controller
 * @author Craig Crosby
 */
class MetadataController extends BaseController
{
    /**
     * 列表页面
     *
     * @access public
     */
    public function index()
    {
        $project = $this->getProject();

        $this->response->html($this->template->render('project/metadata', array(
            'errors'  => array(),
            'values'  => array(
                'project_id' => $project['id'],
            ),
            'project' => $project,
        )));
    }

    /**
     * 保存用户元数据
     *
     * @access public
     */
    public function saveUser()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->taskMetadataModel->save($values['id'], [$values['metakey'] => $values['metaval']]);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 保存任务元数据
     *
     * @access public
     */
    public function saveTask()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->taskMetadataModel->save($values['id'], [$values['metakey'] => $values['metaval']]);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 保存项目级元数据
     *
     * @access public
     */
    public function saveProject()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->projectMetadataModel->save($project['id'], [$values['metakey'] => $values['metaval']]);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 删除用户元数据
     *
     * @access public
     */
    public function removeUser()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->taskMetadataModel->remove($values['id'], $values['metakey']);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 删除任务元数据
     *
     * @access public
     */
    public function removeTask()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->taskMetadataModel->remove($values['id'], $values['metakey']);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 删除项目元数据
     *
     * @access public
     */
    public function removeProject()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->projectMetadataModel->remove($project['id'], $values['metakey']);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 确认并保存用户元数据更改
     *
     * @access public
     */
    public function confirmUser()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->taskMetadataModel->save($values['id'], [$values['metakey'] => $values['metaval']]);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 确认并保存任务元数据更改
     *
     * @access public
     */
    public function confirmTask()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->taskMetadataModel->save($values['id'], [$values['metakey'] => $values['metaval']]);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 确认并保存项目元数据更改
     *
     * @access public
     */
    public function confirmProject()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $this->projectMetadataModel->save($project['id'], [$values['metakey'] => $values['metaval']]);

        $this->response->redirect($this->helper->url->to('MetadataController', 'index', array('project_id' => $project['id'])));
    }

    /**
     * 编辑用户元数据页面
     *
     * @access public
     */
    public function editUser()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $values['metakey'] = $this->request->getStringParam('metakey');

        $this->response->html($this->template->render('user/metadata', array(
            'errors'  => array(),
            'values'  => $values + array('project_id' => $project['id']),
            'project' => $project,
        )));
    }

    /**
     * 编辑任务元数据页面
     *
     * @access public
     */
    public function editTask()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $values['metakey'] = $this->request->getStringParam('metakey');

        $this->response->html($this->template->render('task/metadata', array(
            'errors'  => array(),
            'values'  => $values + array('project_id' => $project['id']),
            'project' => $project,
        )));
    }

    /**
     * 编辑项目元数据页面
     *
     * @access public
     */
    public function editProject()
    {
        $project = $this->getProject();

        $values = $this->request->getValues();

        $values['metakey'] = $this->request->getStringParam('metakey');

        $this->response->html($this->template->render('project/metadata_edit', array(
            'errors'  => array(),
            'values'  => $values + array('project_id' => $project['id']),
            'project' => $project,
        )));
    }
}
