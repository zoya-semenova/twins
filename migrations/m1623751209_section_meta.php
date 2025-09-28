<?php
class m1623751209_section_meta extends pcgMigrate {

    public function up(){
        $this->db->query("INSERT INTO `cat_section_meta` SET
                                            `title` = 'Подбор по параметрам', `url` = '/filters/'");
        $this->db->query("INSERT INTO `cat_section_meta` SET
                                            `title` = 'Шахматка', `url` = '/chess/'");
        $this->db->query("INSERT INTO `cat_section_meta` SET
                                            `title` = 'Визуальный выбор', `url` = '/catalog/'");
    }

    public function down(){
        $this->db->query('DROP TABLE `cat_section_meta` ');
    }
}
