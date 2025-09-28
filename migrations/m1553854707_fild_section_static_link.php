<?php

class m1553854707_fild_section_static_link extends pcgMigrate {
    public function up() {
        try {
            $this->db->query('ALTER TABLE `sections` ADD `section_static_link` TINYINT( 1 ) NOT NULL DEFAULT ?i', 0);
        } catch (Exception $exc) {
            echo "Колонка section_static_link уже существует.\n\r";
        }
    }

    public function down() {
        $this->db->query('ALTER TABLE `sections` DROP `section_static_link`');
    }
}
