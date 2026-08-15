<?php

return [
    // 基础
    'Metadata'                                    => '元数据',
    'Key'                                         => '键',
    'Value'                                       => '值',
    'No metadata'                                 => '无元数据',
    'Remove Metadata'                             => '移除元数据',
    'Do you really want to remove this metadata?' => '您确实要删除此元数据吗？',
    'Add Metadata'                                => '添加元数据',

    // 配置页面
    'Custom Fields'                               => '自定义字段',
    'Name'                                        => '名称',
    'Field Name'                                  => '字段名称',
    'Type'                                        => '类型',
    'Options'                                     => '选项',
    'Column'                                      => '列',
    'Required'                                    => '必填',
    'Include'                                     => '包含',
    'Include as Footer Icon?'                     => '包含为页脚图标？',
    'Project scope:'                              => '项目范围：',
    'Save'                                        => '保存',
    'Edit'                                        => '编辑',
    'Remove'                                      => '移除',

    // 帮助/说明
    'You may not use spaces, but underscores will be converted to spaces for field labels, for those who care.' => '请不要使用空格；下划线会在字段标签中转换为空格（供有需求者参考）。',
    'Options - comma seperated list for dropdown, radio, or checkbox group. 255 chars max.' => '选项 - 供下拉菜单、单选或复选项的逗号分隔列表。最多255个字符。',
    'Example: `value1,value2,value3` for list types. For Key-value from DB: `tablename,keycolumn,valuecolumn`.' => '示例：列表类型使用 `value1,value2,value3`。对于数据库键值，请使用 `tablename,keycolumn,valuecolumn`。',
    'Example: For Column from DB, based on equals Criteria: `tablename,criteria_column,criteria,value_column`.' => '示例（基于等值条件的数据库列）：`tablename,criteria_column,criteria,value_column`。',
    'Example: For Numbers, anything in the Options field will show up before the value, for instance, to add a dollar sign before the number.' => '示例（数字类型）：选项字段的内容会显示在数值之前，例如用于在数字前添加货币符号。',

    // 列表/页面文案
    'No types have been defined yet.'             => '尚未定义任何类型。',
    'Attached Entity'                             => '关联实体',
    'Action'                                      => '操作',

    // 分析/导出
    'Custom field total distribution for open tasks' => '打开任务的自定义字段总分布',
    'Custom field total distribution with date range' => '带日期范围的自定义字段总分布',
    'Custom Field Total distribution'             => '自定义字段总分布',
    'Not enough data to show the graph.'          => '数据不足，无法显示图表。',
    'From creation date'                          => '从创建日期',
    'To creation date'                            => '到创建日期',
    'Execute'                                     => '执行',
    'Start date'                                  => '开始日期',
    'End date'                                    => '结束日期',
    'This report contains all tasks information for the given date range.' => '此报告包含指定日期范围内的所有任务信息。',

    // 操作/反馈
    'Metadata type created successfully.'         => '元数据类型创建成功。',
    'Error saving the metadata type. Retry.'      => '保存元数据类型出错。请重试。',
    'There are errors in your submission.'        => '提交内容有错误。',

    // 未翻译条目补充
    'Scope'                                       => '范围',
    'On Footer'                                   => '在页脚显示',

    // 导出/任务
    'Tasks'                                       => '任务',
    'Tasks Export'                                => '任务导出',
    'Subtasks'                                    => '子任务',
    'Subtasks Export'                             => '子任务导出',

    // 其它常用文本与校验消息（保留占位符）
    'This cannot be empty.'                       => '此项不能为空。',
    'Please, do not use spaces.'                  => '请不要使用空格。',
    'Please, do not use periods.'                 => '请不要使用句点。',
    'You need to select an option.'               => '您需要选择一个选项。',
    'This value must be an integer'               => '此值必须为整数',
    'This value must be in the range %d to %d'    => '该值必须在 %d 到 %d 之间',
    'This value must be greater than %d'          => '该值必须大于 %d',
    'The maximum length is %d characters'         => '最大长度为 %d 个字符',
    'Untitled'                                    => '未命名',
    'Custom Task Fields and Manage Metadata'      => '自定义任务字段与元数据管理',

    // 移除/确认
    'Remove Metadata Task Field'                  => '移除任务元数据字段',
    'Remove Metadata'                             => '移除元数据',

    // 模板内占位文本
    'Key'                                         => '键',
    'Value'                                       => '值',
    'No metadata'                                 => '无元数据',
    'Metadata'                                    => '元数据',

    // 表格/视图列
    'Custom Field'                                => '自定义字段',
    'Value'                                       => '值',
    'Include as Footer Icon?'                     => '包含为页脚图标？',

    // 下拉选项
    'Text'                                        => '文本',
    'Text Area'                                   => '文本区域',
    'Dropdown List'                               => '下拉列表',
    'Radio List'                                  => '单选列表',
    'Checkbox Group'                              => '复选组',
    'User List'                                   => '用户列表',
    'Key-value from DB'                           => '来自数据库的键值对',
    'Column from DB, based on equals Criteria'    => '来自数据库的列（基于等值条件）',
    'Number'                                      => '数字',
    'Date'                                        => '日期',

    // 动作/导出/校验补充
    'Set a value for a custom field when a task moves to a cloumn.' => '当任务移动到某一列时，为自定义字段设置一个值。',
    'Value to change Custom Field to:'            => '要将自定义字段更改为的值：',
    'Total Value'                                 => '总值',
    'Edit Metadata'                               => '编辑元数据',
    'Summary'                                     => '汇总',
    'Daily project summary export'                => '项目每日汇总导出',
    'Export'                                      => '导出',
    'or'                                          => '或',
    'Yes'                                         => '是',
    'No'                                          => '否',

    // 校验消息补充
    'Field required'                              => '字段为必填',
    'The id is required'                          => 'ID 为必填',
    'The title is required'                       => '标题为必填',
    'The project is required'                     => '项目为必填',
    'The field is required'                       => '该字段为必填',
    'Invalid date'                                => '无效日期',
    'This value must be numeric'                  => '该值必须为数字',
    'The start date is greater than the end date' => '开始日期大于结束日期',

    // 导出表头
    'Task Id'                                     => '任务编号',
    'Reference'                                   => '引用',
    'Project'                                     => '项目',
    'Status'                                      => '状态',
    'Category'                                    => '分类',
    'Swimlane'                                    => '泳道',
    'Position'                                    => '位置',
    'Color'                                       => '颜色',
    'Due date'                                    => '截止日期',
    'Creator'                                     => '创建者',
    'Creator Name'                                => '创建者姓名',
    'Assignee Username'                           => '受托人用户名',
    'Assignee Name'                               => '受托人姓名',
    'Complexity'                                  => '复杂度',
    'Creation date'                               => '创建日期',
    'Modification date'                           => '修改日期',
    'Completion date'                             => '完成日期',
    'Time estimated'                              => '预计时间',
    'Time spent'                                  => '已用时间',
    'Priority'                                    => '优先级',
    'Tags'                                        => '标签',

];
