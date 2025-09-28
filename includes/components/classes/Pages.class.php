<?php

namespace PCG;

/**
 * Класс для работы со страницами
 *
 * @author max
 * @package \PCG
 * @example /includes/components/classes/Pages.class.php
 */
class Pages {
    use \PCG\traits\CallNoExistMethods;

    /**
     * Метод подготавливает данные для формирования страницы редактирования в админке
     *
     * @param \pcgCore   $pcgCore    - экземпляр класса /includes/components/core/core.class.php
     * @param string     $moduleName - имя (название папки) модуля, у которого проверяются доступы
     * @param string     $access     - название доступа
     * @param \dataModel $model      - экземпляр класса /includes/components/settings/model.class.php
     * @param string     $redirect   - урл, на который происходит редирект после отправки формы на странице редактирования
     */
    public static function initEditPage(\pcgCore $pcgCore, $moduleName, $access, \dataModel $model, $redirect) {
        $pcgCore->testEngine();

        if (!$pcgCore->getAccess($moduleName, $access)) {
            error403();
        }

        $id = !empty($_GET['id']) && is_numeric($_GET['id']) ? $_GET['id'] : 0;

        if ($_POST) {
            $id = $model->setData($_POST, $id, $_FILES);

            if (detectAjax()) {
                if (!empty($_POST['block_img']) && $_POST['block_img'] == 'ok') {
                    $src = $pcgCore->getRouter()->SITE_URL."/data/images/{$_POST['ImgTable']}/200_200/".getFolderByNum($id).'/'.$id.".".fileExtension($_POST['formatFile']);
                    json(['id' => $id, 'src'=>$src]);
                }
                json(['id' => $id]);
            }
            redirect($redirect);
        }

        return $id;
    }

    /**
     * Метод создает страницу редактирования для административной панели
     *
     * @param array     $params   - параметры для создания страницы редактирования
     * @param \Template $template - экземпляр класса /includes/components/classes/template.class.php
     * @param string    $tpl      - (опционально) название файла шаблона, где собирается форма
     *                             для редактирования страницы. Если параметр не указывать,
     *                             используется универсальный шаблон для страницы редактирования
     *                             /template/admin/universal_edit.tpl
     */
    public static function createEditPage(array $params, \Template $template, $tpl = 'universal_edit.tpl') {
        $template->set_filenames(['module' => $tpl]);

        $template->assign_block_vars('form', [
            'TITLE'  => empty($params['title']) ? '' : $params['title'],
            'ACTION' => '',
        ]);

        if (!empty($params['blocks']) && is_array($params['blocks'])) {
            //Для одного блока не будет создаваться система вкладок
            if (count($params['blocks']) === 1) {
                $template->assign_block_vars('form.one_block', []);
                self::generateBlockContents($template, 'form.one_block', array_pop($params['blocks']));
            } else {
                $template->assign_block_vars('form.blocks', []);
                $num = 0;
                foreach ($params['blocks'] as $blockName => $contents) {
                    $template->assign_block_vars('form.blocks.block', [
                        'ID'   => $num++,
                        'NAME' => $blockName,
                    ]);
                    self::generateBlockContents($template, 'form.blocks.block', $contents);
                }
            }
        }

        if (!isset($params['viewTopSendButton'])
        || $params['viewTopSendButton'] !== false) {
            $template->assign_block_vars('form.top_send_button', []);
        }
    }

    /**
     * Метод генерирует весь контент блока
     *
     * @param \Template $template  - экземпляр класса /includes/components/classes/template.class.php
     * @param string    $blockName - название блока в файле, куда помещается весь контент
     * @param array     $contents  - массив строк (html форм) которые будут вставляться на странице редактирования.
     */
    private static function generateBlockContents(\Template $template, $blockName, array $contents) {
        if (!empty($contents) && is_array($contents)) {
            foreach ($contents as $formContent) {
                $template->assign_block_vars($blockName.'.contents', [
                    'CONTENT' => $formContent,
                ]);
            }
        }
    }
}
