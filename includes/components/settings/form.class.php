<?php

/**
 * This class create forms for adding and editing in admin panel.
 * It is designed to simple modules.
 *
 * $fields = array(
 *          'field_name' => array(
 *                  'field' => 'field_name',
 *                  'title' => 'field_title',
 *                  'hint'  => 'field_hint'
 *          )
 * );
 *
 * @author viktor
 */
class formCreator {
    const FIELD_KEYWORD_IMAGE = 'img';

    const FIELD_KEYWORD_CHILD = 'child';

    const FIELD_KEYWORD_MULTISELECT = 'multiselect';

    const FIELD_KEYWORD_HIDDEN = 'hidden';

    const LENINA_38A_LATITUDE = '56.838797';

    const LENINA_38A_LONGITUDE = '60.611050';

    const DEFOULT_MAP_ZOOM = '15';

    private static $countMultiselectListsBlocks = 0;

    private static $countMapBlocks = 0;

    protected $model;

    protected $template;

    protected $table;

    protected $parent;

    protected $fields = [];

    protected $data = [];

    protected $id = 0;

    protected $months = [
        '01' => 'января',
        '02' => 'февраля',
        '03' => 'марта',
        '04' => 'апреля',
        '05' => 'мая',
        '06' => 'июня',
        '07' => 'июля',
        '08' => 'августа',
        '09' => 'сентября',
        '10' => 'октября',
        '11' => 'ноября',
        '12' => 'декабря',
    ];

    public function __construct(dataModel $model, Template $template, $table, $fields, $id = 0) {
        $this->model = $model;
        $this->fields = $fields;
        $this->template = new Template($template->root);
        $this->table = $table;

        if (!empty($id) && is_numeric($id)) {
            $this->data = $this->model->getData($this->table, $id, $fields);
            $this->id = $id;
        }

        $this->template->set_filenames(['map' => 'map.tpl']);
        $this->template->set_filenames(['images_block' => 'images_block.tpl']);
        $this->template->set_filenames(['form' => 'form.tpl']);
    }

    public function createForm($make_inputs_array = []) {
        $key = '';

        if (!empty($make_inputs_array) && is_array($make_inputs_array)) {
            foreach ($make_inputs_array as $onePartKey) {
                $key .= '['.$onePartKey.']';
            }
        }

        $this->template->assign_block_vars('auto_form', ['KEY' => $key]);
        foreach ($this->fields as $field_name => $field) {
            $field = $this->prepareFieldForm($field_name, $field);

            if (isset($this->model->getTables()[$this->table][$field['field']])
                || $field['field'] == self::FIELD_KEYWORD_IMAGE
                || $field['field'] == self::FIELD_KEYWORD_CHILD
                || $field['field'] == self::FIELD_KEYWORD_HIDDEN
                || $field['field'] == self::FIELD_KEYWORD_MULTISELECT
            ) {
                $field['field_name'] = $field_name;
                list($action, $field) = $this->getAction($field_name, $field);
                $this->template->assign_block_vars('auto_form.field', []);
                $value = $this->getValue($action, $field_name, $field);
                $name = $this->getName($action, $field, $value);
                $this->$action($field, $name, $value, $key);
            } else {
                $this->error('There is no field '.$this->table.'.'.$field['field'].' in model');
            }
        }

        return $this->template->parse('form');
    }

    public function createSubForm() {
        $id = $this->id;
        $tpl = clone $this->template;
        $this->template = new Template($this->template->root); //$template->destroy();
        $this->template->set_filenames(['form' => 'form.tpl']);
        $this->template->assign_block_vars('auto_form', []);
        $this->id = isset($this->data['id']) ? $this->data['id'] : '###';

        foreach ($this->fields as $field_name => $field) {
            $field = $this->prepareFieldSubForm($field_name, $field);

            if (isset($this->model->getTables()[$this->table][$field['field']])
                || $field['field'] == self::FIELD_KEYWORD_IMAGE
                || $field['field'] == self::FIELD_KEYWORD_HIDDEN
                || $field['field'] == self::FIELD_KEYWORD_MULTISELECT
            ) {
                $field['field_name'] = $field_name;
                list($action, $field) = $this->getAction($field_name, $field);
                $this->template->assign_block_vars('auto_form.field', []);
                $value = $this->getValue($action, $field_name, $field);
                $name = $this->getName($action, $field, $value);
                $this->$action($field, $name, $value);
            } else {
                $this->error('There is no field '.$this->table.'.'.$field['field'].' in model');
            }
        }

        $form = $this->template->parse('form');
        $this->template = clone $tpl;
        $this->id = $id;

        return $form;
    }

    private function childCreate($field, $name, $value, $key = '') {
        $this->fields = $field['fields'];
        $this->parent = $this->table;
        $this->table = $field['table'];
        $this->template->assign_block_vars('auto_form.field.child', [
            'TITLE' => $field['title'],
        ]);
        $data = $this->model->getChildData(
            $this->table,
            $this->parent,
            $this->id,
            $field['order_field'],
            $field['order'],
            $field['fields']
        );
        $max = 0;
        foreach ($data as $item) {
            $this->data = $item;
            $form = $this->createSubForm();
            $id = isset($item['id']) ? $item['id'] : 0;
            $this->template->assign_block_vars('auto_form.field.child.sub_form', [
                'FORM' => $form,
                'ID' => $id,
            ]);
            $max = $id > $max ? $id : $max;
        }
        $this->data = [];
        $form = $this->createSubForm();

        $this->template->assign_block_vars('auto_form.field.child.empty', [
            'FORM' => $form,
            'MAX_ID' => ($max = $this->model->getMax($this->table)) + 1,
        ]);

        if (isset($field['save']) && $field['save'] == false ? false : true) {
            $this->template->assign_block_vars('auto_form.field.child.save', []);
        }
    }

    private function getAction($field_name, $field) {
        switch ($field['field']) {
            case self::FIELD_KEYWORD_IMAGE:
                if (isset($field['format'])) {
                    $action = 'imgCreate';
                } else {
                    $action = 'imageCreate';
                }
                break;
            case self::FIELD_KEYWORD_HIDDEN:
                $action = 'hiddenCreate';
                break;
            case self::FIELD_KEYWORD_MULTISELECT:
                $action = 'multiselectCreate';

                if (!isset($field['table'])) {
                    $field['table'] = $field_name;
                }
                break;
            case self::FIELD_KEYWORD_CHILD:
                $action = 'childCreate';

                if (!isset($field['table'])) {
                    $field['table'] = $field_name;
                }
                break;
            default:
                $action = $this->model->getTables()[$this->table][$field['field']]['type'].'Create';
        }
        return [$action, $field];
    }

    private function prepareFieldForm($field_name, $field) {
        if (!isset($field['field'])) {
            $field['field'] = $field_name;
        }

        if (!isset($field['hint'])) {
            $field['hint'] = '';
        }

        if (!isset($field['title'])) {
            $field['title'] = '';
        }
        return $field;
    }

    private function prepareFieldSubForm($field_name, $field) {
        $field = $this->prepareFieldForm($field_name, $field);

        if (!isset($field['multiple'])) {
            $field['multiple'] = true;
        }
        return $field;
    }

    private function getValue($action, $field_name, $field) {
        $value = isset($this->data[$field_name]) ? $this->data[$field_name] : '';

        if ($action === 'imageCreate'
        || $action === 'fileCreate') {
            $value = $value ? $value : ['id' => 0, 'name' => ''];
        } elseif ($action === 'dateCreate'
            || $action === 'datetimeCreate') {
            $value = !empty($value) && $value !== "0000-00-00 00:00:00" ?
                     $value : (!empty($field['value']) ? $field['value'] : date('Y-m-d h:i:s'));
            $value = explode(' ', $value);
        }

        return $value;
    }

    private function getName($action, $field, $value) {
        $addition = isset($field['addition_path']) ? $field['addition_path'] : '';

        if ($action === 'imgCreate') {
            $name = ($this->parent ? $this->parent.'__' : '').$this->table.$addition.'__'.$field['format'].'__'.$field['field_name'];
        } elseif ($action === 'imageCreate'
             || $action === 'fileCreate') {
            $name = ($this->table ? $this->table.'__' : '').'files'.$addition.'__'.$value['id'].'__'.$field['field_name'];
        } else {
            $name = ($this->parent ? $this->parent.'__' : '').$this->table.'__'.$field['field_name'];
        }

        if (isset($field['multiple']) && $field['multiple']) {
            $name .= '['.$this->id.']';
        }

        return $name;
    }

    private function getDelName($action, $field) {
        $addition = isset($field['addition_path']) ? $field['addition_path'] : '';

        if ($action === 'imgCreate') {
            $delName = ($this->parent ? $this->parent.'__' : '').$this->table.$addition.'__'.'del_img';
        } elseif ($action === 'imageCreate'
             || $action === 'fileCreate') {
            $delName = ($this->table ? $this->table.'__' : '').'files'.$addition.'__'.'del_file_'.$field['field_name'];
        }

        if (isset($field['multiple']) && $field['multiple']) {
            $delName .= '['.$this->id.']';
        }

        return $delName;
    }

    private function multiselectCreate($field, $name, $value, $key = '') {
        foreach ($field['fields'] as $fieldName => $fieldParams) {
            if (isset($fieldParams['multiselect'])) {
                if ($fieldParams['multiselect'] === 'list') {
                    $listField = $fieldName;
                }

                if ($fieldParams['multiselect'] === 'item') {
                    $itemField = $fieldName;
                }
            }
        }

        $this->template->assign_block_vars('auto_form.field.multiselect', [
            'TITLE' => $field['title'],
            'NUM_FIRST_LIST' => self::$countMultiselectListsBlocks++,
            'NUM_SECOND_LIST' => self::$countMultiselectListsBlocks++,
            'PARENT_TABLE_NAME' => $this->table,
            'TABLE_NAME' => $field['table'],
            'LIST_FIELD_NAME' => $listField,
            'ITEM_FIELD_NAME' => $itemField,
        ]);

        $assoc = $this->model->getTables()[$field['table']][$listField]['assoc'];
        $allItems = $this->model->getAssocData($assoc['table'], $assoc['field'], $assoc['title']);
        $selectAssocItems = $this->model->getRowsByValueField($field['table'], $itemField, $this->id);

        $selectedItems = [];
        foreach ($selectAssocItems as $oneItem) {
            if (isset($allItems[$oneItem[$listField]])) {
                $selectedItems[$oneItem[$listField]] = $allItems[$oneItem[$listField]];
            }
        }

        $notSelectedItems = [];
        foreach ($allItems as $id => $val) {
            if (!isset($selectedItems[$id])) {
                $notSelectedItems[$id] = $val;
            }
        }

        foreach ($selectedItems as $id => $val) {
            $this->template->assign_block_vars('auto_form.field.multiselect.selected_items', [
                'ID'    => $id,
                'TITLE' => $val,
            ]);
        }

        foreach ($notSelectedItems as $id => $val) {
            $this->template->assign_block_vars('auto_form.field.multiselect.not_selected_items', [
                'ID'    => $id,
                'TITLE' => $val,
            ]);
        }
    }

    /**
     * $image_table - Имя таблицы
     * $assoc_field - Поле привязка к родительской таблице
     * $module - Название модуля
     * $current_action - Экшен в котором используется по умолчанию (edit)
     * $edit_action - Экшен добавления изображений по умолчанию (image_edit)
     * $delete_action - Экшен удаления изображений по умолчанию (image_delete)
     * $format - Формат используемых изображений по умолчанию (png, jpg)
     * $order - Вид сортировки по умолчанию (ASC)
     * $order_field - Поле по которому производить сортировку по умолчанию (order)
     */
    public function createImageBlock(
        $image_table,
        $assoc_field,
        $module = 'empty_module',
        $current_action = 'edit',
        $edit_action = 'edit',
        $delete_action = 'delete',
        $format = ['jpg', 'png', 'webp'],
        $order = 'ASC',
        $order_field = 'order'
    ) {
        global $engine_path;
        $this->template->assign_block_vars('images_block', [
            'EDIT_LINK'    => $module == 'empty_module' ? strtok($_SERVER['REQUEST_URI'], '?').'?section=true' : '?load='.$module.'&action='.$edit_action,
            'CURRENT_LINK' => $module == 'empty_module' ? strtok($_SERVER['REQUEST_URI'], '?').'?section=true' : '?load='.$module.'&action='.$current_action,
            'DELETE_LINK'  => $delete_action == 'delete' ? $engine_path.'/includes/admin/universal_delete/?' : '?load='.$module.'&action='.$delete_action,
            'IMAGE_TABLE'  => $image_table,
        ]);

        $parentTable = !empty($this->parent) ? $this->parent : $this->table;
        $this->template->assign_var('IMG_BLOCK_TABLE', $image_table);
        $this->template->assign_var('IMG_ASSOC_BLOCK_TABLE', $assoc_field);
        $this->template->assign_var('PARENT_TABLE', "{$parentTable}__");
        $this->template->assign_var('PARENT_ID', "{$this->id}");

        $this->model->getList($this->template, [
            'title'       => 'Изображения',
            'table'       => $image_table,
            'order'       => $order,
            'order_field' => $order_field,
            'data'        => $order_field === false ? ['id'] : ['id', $order_field],
            'where'       => '`'.$assoc_field.'`='.$this->id,
            'block'       => 'images_block',
            'img'         => $image_table,
            'img_size'    => '200_200',
            'img_format'  => $format,
            'actions'     => ['item' => []],
        ]);

        return $this->template->parse('images_block');
    }

    /**
     * Метод формирования карты
     *
     * @param string $objectTitleFieldOrValue - Поле откуда будет браться заголовок для балуна
     * @param string $objectLatitudeFieldOrValue - Поля для вывода координат (широта)
     * @param string $objectLongitudeFieldOrValue - Поля для вывода координат (долгота)
     * @param string $mapZoomFieldOrValue - Зум карты
     * @param string $mapCenterLatitudeFieldOrValue - Местоположение центра карты (По умолчанию главпочтамт) (широта)
     * @param string $mapCenterLongitudeFieldOrValue - Местоположение центра карты (По умолчанию главпочтамт) (долгота)
     * @return HTML - разметку карты
     */
    public function createFormMap(
        $objectTitleFieldOrValue,
        $objectLatitudeFieldOrValue = self::LENINA_38A_LATITUDE,
        $objectLongitudeFieldOrValue = self::LENINA_38A_LONGITUDE,
        $mapZoomFieldOrValue = self::DEFOULT_MAP_ZOOM,
        $mapCenterLatitudeFieldOrValue = null,
        $mapCenterLongitudeFieldOrValue = null
    ) {
        $formsParams = [];

        list($formsParams, $objectLatitudeValue) = $this->updateFormsParams($formsParams, 'Широта местоположения обьекта', $objectLatitudeFieldOrValue);
        $objectLatitudeValue = is_numeric($objectLatitudeValue) ? $objectLatitudeValue : self::LENINA_38A_LATITUDE;

        list($formsParams, $objectLongitudeValue) = $this->updateFormsParams($formsParams, 'Долгота местоположения обьекта', $objectLongitudeFieldOrValue);
        $objectLongitudeValue = is_numeric($objectLongitudeValue) ? $objectLongitudeValue : self::LENINA_38A_LONGITUDE;

        list($formsParams, $mapZoomValue) = $this->updateFormsParams($formsParams, 'Зум карты', $mapZoomFieldOrValue);

        list($formsParams, $mapCenterLatitudeValue) = $this->updateFormsParams($formsParams, 'Широта центра карты', $mapCenterLatitudeFieldOrValue);
        $mapCenterLatitudeValue = is_numeric($mapCenterLatitudeValue) ? $mapCenterLatitudeValue : $objectLatitudeValue;

        list($formsParams, $mapCenterLongitudeValue) = $this->updateFormsParams($formsParams, 'Долгота центра карты', $mapCenterLongitudeFieldOrValue);
        $mapCenterLongitudeValue = is_numeric($mapCenterLongitudeValue) ? $mapCenterLongitudeValue : $objectLongitudeValue;

        $mapForms = new self($this->model, $this->template, $this->table, $formsParams, $this->id);

        $this->template->assign_block_vars('map', [
            'FORMS' => $mapForms->createForm(),

            'TABLE' => $this->table,
            'NUM_MAP' => self::$countMapBlocks++,
            'TITLE' => $this->model->getValue($this->table, $this->id, $objectTitleFieldOrValue)[1],
            'OBJECT_LATITUDE' => $objectLatitudeValue,
            'OBJECT_LONGITUDE' => $objectLongitudeValue,
            'MAP_ZOOM' => is_numeric($mapZoomValue) && $mapZoomValue > 0 ? $mapZoomValue : self::DEFOULT_MAP_ZOOM,
            'MAP_CENTER_LATITUDE' => $mapCenterLatitudeValue,
            'MAP_CENTER_LONGITUDE' => $mapCenterLongitudeValue,
        ]);

        if (self::$countMapBlocks === 1) {
            $this->template->assign_block_vars('map.yandex_script', []);
        }

        $this->autoUpdateScriptsOnClick('object_latitude', $objectLatitudeFieldOrValue);
        $this->autoUpdateScriptsOnClick('object_longitude', $objectLongitudeFieldOrValue);

        if (!is_numeric($mapCenterLatitudeValue)
        || $mapCenterLatitudeValue === $objectLatitudeValue) {
            $this->autoUpdateScriptsOnClick('center_latitude', $mapCenterLatitudeFieldOrValue);
        }

        if (!is_numeric($mapCenterLongitudeValue)
        || $mapCenterLongitudeValue === $objectLongitudeValue) {
            $this->autoUpdateScriptsOnClick('center_longitude', $mapCenterLongitudeFieldOrValue);
        }

        return $this->template->parse('map');
    }

    private function autoUpdateScriptsOnClick($blockName, $field) {
        if (!empty($this->model->getTables()[$this->table][$field])
        && is_array($this->model->getTables()[$this->table][$field])) {
            $this->template->assign_block_vars('map.'.$blockName, [
                'FIELD_NAME' => $field,
            ]);
        }
    }

    private function updateFormsParams($formsParams, $fieldTitle, $fieldName) {
        list($isField, $value) = $this->model->getValue($this->table, $this->id, $fieldName);

        if ($isField === true) {
            $formsParams[$fieldName] = [
                'field' => $fieldName,
                'title' => $fieldTitle,
                'hint' => '',
            ];
        }
        return [$formsParams, $value];
    }

    protected function imgCreate($field, $name, $value, $key = '') {
        global $engine_path;

        $this->template->assign_block_vars('auto_form.field.img', [
            'NAME' => $name,
            'DEL_NAME' => $this->getDelName('imgCreate', $field),
            'VALUE' => $field['format'],
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'RAND' => time(),
        ]);

        $addition = isset($field['addition_path']) ? $field['addition_path'] : '';

        $filename = '/data/images/'.$this->table.$addition.'/upload/'.getFolderByNum($value).'/'.$value.'.'.$field['format'];

        //TODO Заменить прямой путь к изображению на поиск пути к единственному изображению этой папки

        if (is_file($engine_path.$filename) && file_exists($engine_path.$filename)) {
            $size = ($field['format'] != 'svg') ? '/200_200/' : '/upload/';
            $this->template->assign_block_vars('auto_form.field.img.current', [
                'SRC' => '/data/images/'.$this->table.$addition.$size.getFolderByNum($value).'/'.$value.'.'.$field['format'],
            ]);
        }
    }

    protected function imageCreate($field, $name, $value, $key = '') {
        global $engine_path;

        $this->template->assign_block_vars('auto_form.field.img', [
            'NAME' => $name,
            'DEL_NAME' => $this->getDelName('imageCreate', $field),
            'VALUE' => $value['id'],
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'RAND' => time(),
        ]);

        $addition = isset($field['addition_path']) ? $field['addition_path'] : '';

        if ($value['id']) {
            $info = new SplFileInfo($engine_path.'/data/images/files/upload/'.getFolderByNum($value['id']).'/'.$value['name']);
            $ext = $info->getExtension();
            $this->template->assign_block_vars('auto_form.field.img.current', [
                'SRC' => '/data/images/files'.$addition.'/'.($ext == 'svg' ? 'upload' : '200_200').'/'.getFolderByNum($value['id']).'/'.$value['name'],
            ]);
        }
    }

    protected function fileCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.file', [
            'NAME' => $name,
            'DEL_NAME' => $this->getDelName('fileCreate', $field),
            'VALUE' => $value['id'],
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'RAND' => time(),
        ]);

        if (isset($field['file_link']) && $field['file_link'] == true) {
            $this->template->assign_block_vars('auto_form.field.file.link_file', [
                'NAME' => $value['name'],
                'LINK' => Files::getPath('/data/images/files/', 'upload', $value['id'], $value['name']),
            ]);
        } else {
            $this->template->assign_block_vars('auto_form.field.file.add_file', []);

            $this->template->assign_block_vars('auto_form.field.file.add_file.current', [
                'NAME' => $value['name'],
            ]);
        }
    }

    protected function hiddenCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.hidden', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'VALUE' => $value ? htmlspecialchars($value) : (!empty($field['value']) ? htmlspecialchars($field['value']) : ''),
            'CLASS' => !empty($field['class']) ? $field['class'] : '',
        ]);
    }

    protected function varcharCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.varchar', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'VALUE' => htmlspecialchars($value),
            'READONLY' => !empty($field['readonly']) && $field['readonly'] == true ? 'readonly' : '',
        ]);
    }

    protected function colorCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.color', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'VALUE' => $value ? htmlspecialchars($value) : (!empty($field['value']) ? htmlspecialchars($field['value']) : ''),
        ]);
    }

    protected function textareaCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.textarea', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'VALUE' => $value ? htmlspecialchars($value) : (!empty($field['value']) ? htmlspecialchars($field['value']) : ''),
        ]);
    }

    protected function intCreate($field, $name, $value, $key = '') {
        if (!isset($this->model->getTables()[$this->table][$field['field']]['assoc'])
            || !is_array($this->model->getTables()[$this->table][$field['field']]['assoc'])) {
            $this->varcharCreate($field, $name, $value);
        } else {
            $this->assocCreate($this->model->getTables()[$this->table][$field['field']]['assoc'], $field, $name, $value);
        }
    }

    protected function floatCreate($field, $name, $value, $key = '') {
        if (!isset($this->model->getTables()[$this->table][$field['field']]['assoc']) || !is_array($this->model->getTables()[$this->table][$field['field']]['assoc'])) {
            $this->varcharCreate($field, $name, $value);
        } else {
            $this->assocCreate($this->model->getTables()[$this->table][$field['field']]['assoc'], $field, $name, $value);
        }
    }

    protected function doubleCreate($field, $name, $value, $key = '') {
        if (!isset($this->model->getTables()[$this->table][$field['field']]['assoc']) || !is_array($this->model->getTables()[$this->table][$field['field']]['assoc'])) {
            $this->varcharCreate($field, $name, $value);
        } else {
            $this->assocCreate($this->model->getTables()[$this->table][$field['field']]['assoc'], $field, $name, $value);
        }
    }

    protected function assocCreate($assoc, $field, $name, $value) {
        $value = $value ? htmlspecialchars($value) : (!empty($field['value']) ? htmlspecialchars($field['value']) : '');
        $where = !empty($field['where']) ? $field['where'] : '';
        $data = $this->model->getAssocData($assoc['table'], $assoc['field'], $assoc['title'], $where);

        $selectImg = [];
        if(!empty($field['images'])){
          $selectImg  = $this->model->imageFromSelect($assoc['table'], $field['images'], array_keys($data));
        }
        $this->template->assign_block_vars(
            'auto_form.field.assoc',
            [
                'NAME' => $name,
                'TITLE' => $field['title'],
            ]
        );

        if (!empty($field['addition_data']) && is_array($field['addition_data'])) {
            foreach ($field['addition_data'] as $key => $title) {
                $this->template->assign_block_vars('auto_form.field.assoc.option', [
                    'TITLE' => $title,
                    'VALUE' => $key,
                ]);
                if(!empty($selectImg) && isset($selectImg[$key])){
                  $img = \PCG\Files::getPath('/data/images/files/', 'upload',$selectImg[$key]['image_id'], $selectImg[$key]['image_name']);
                  if($img){
                    $this->template->assign_block_vars('auto_form.field.assoc.option.image', [
                      'SRC'=>$img
                    ]);
                  }
                }

                if ($key == $value) {
                    $this->template->assign_block_vars('auto_form.field.assoc.option.selected', []);
                } else {
                    $this->template->assign_block_vars('auto_form.field.assoc.option.unselected', []);
                }
            }
        }

        if (is_array($data)) {
            foreach ($data as $key => $title) {
                $this->template->assign_block_vars('auto_form.field.assoc.option', [
                    'TITLE' => $title,
                    'VALUE' => $key,
                ]);
                if(!empty($selectImg) && isset($selectImg[$key])){
                  $img = \PCG\Files::getPath('/data/images/files/', 'upload',$selectImg[$key]['image_id'], $selectImg[$key]['image_name']);
                  if($img){
                    $this->template->assign_block_vars('auto_form.field.assoc.option.image', [
                      'SRC'=>$img
                    ]);
                  }
                }

                if ($key == $value) {
                    $this->template->assign_block_vars('auto_form.field.assoc.option.selected', []);
                } else {
                    $this->template->assign_block_vars('auto_form.field.assoc.option.unselected', []);
                }
            }
        }
    }

    protected function dateCreate($field, $name, $value, $key = '') {
        $date = explode('-', $value[0]);
        $time = explode(':', $value[1]);

        $this->template->assign_block_vars('auto_form.field.date', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'YEAR' => $date[0],
            'MONTH' => $date[1],
            'MONTH_WORD' => $this->months[$date[1]],
            'DAY' => $date[2],
            'HOUR' => $time[0],
            'MINUTE' => $time[1],
            'SEC' => $time[2],
            'DATE' => $date[2].'/'.$date[1].'/'.$date[0],
        ]);

        foreach ($this->months as $k => $v) {
            $this->template->assign_block_vars('auto_form.field.date.month', ['ID' => $k, 'TITLE' => $v]);

            if ($date[1] == $k) {
                $this->template->assign_block_vars('auto_form.field.date.month.selected', []);
            } else {
                $this->template->assign_block_vars('auto_form.field.date.month.unselected', []);
            }
        }
    }

    protected function datetimeCreate($field, $name, $value, $key = '') {
        $date = explode('-', $value[0]);
        $time = explode(':', $value[1]);

        $this->template->assign_block_vars('auto_form.field.datetime', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
            'YEAR' => $date[0],
            'MONTH' => $date[1],
            'MONTH_WORD' => $this->months[$date[1]],
            'DAY' => $date[2],
            'HOUR' => $time[0],
            'MINUTE' => $time[1],
            'SEC' => $time[2],
            'DATETIME' => $date[2].'/'.$date[1].'/'.$date[0].' '.$time[0].':'.$time[1],
        ]);

        foreach ($this->months as $k => $v) {
            $this->template->assign_block_vars('auto_form.field.datetime.month', ['ID' => $k, 'TITLE' => $v]);

            if ($date[1] == $k) {
                $this->template->assign_block_vars('auto_form.field.datetime.month.selected', []);
            } else {
                $this->template->assign_block_vars('auto_form.field.datetime.month.unselected', []);
            }
        }
    }

    protected function yesnoCreate($field, $name, $value = 'n', $key = '') {
        $value  = empty($value) ?
                        !empty($field['value']) ? $field['value'] : '' :
                        $value;
        $this->template->assign_block_vars('auto_form.field.yesno', [
            'NAME' => $name,
            'TITLE' => $field['title'],
            'HINT' => $field['hint'],
        ]);

        if ($value == 'y') {
            $this->template->assign_block_vars('auto_form.field.yesno.checked', []);
        } else {
            $this->template->assign_block_vars('auto_form.field.yesno.unchecked', []);
        }
    }

    protected function enumCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.enum', [
            'NAME' => $name,
            'TITLE' => $field['title'],
        ]);
        foreach ($field['enum'] as $key => $title) {
            $this->template->assign_block_vars('auto_form.field.enum.option', [
                'TITLE' => $title,
                'VALUE' => $key,
            ]);

            if ($key == $value) {
                $this->template->assign_block_vars('auto_form.field.enum.option.selected', []);
            } else {
                $this->template->assign_block_vars('auto_form.field.enum.option.unselected', []);
            }
        }
    }

    protected function textCreate($field, $name, $value, $key = '') {
        $this->template->assign_block_vars('auto_form.field.text', [
            'VALUE'=> $value ? pcg_stripslashes($value) : (!empty($field['value']) ? pcg_stripslashes($field['value']) : ''),
            'NAME' => $name,
            'TITLE' => $field['title'],
        ]);
    }

    private function error($err) {
        $err = __CLASS__.": ".$err;
        throw new Exception($err);
    }
}
