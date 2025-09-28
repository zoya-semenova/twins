<?php

class m1579178896_place_indexing extends pcgMigrate {
    public function up() {
        try {
          $this->db->query("CREATE TABLE IF NOT EXISTS `indexing_place` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `title` varchar(255) NOT NULL DEFAULT '',
                `type` varchar(255) NOT NULL DEFAULT '',
                PRIMARY KEY (`user_id`)
        ) ENGINE=InnoDB  DEFAULT CHARSET=utf8;");
        } catch (Exception $exc) {
          echo "Таблица создана.\n\r";
        }
        $this->db->query("INSERT INTO `indexing_place` SET `id`='1', `title`='Google', `type`='google'");
        $this->db->query("INSERT INTO `indexing_place` SET `id`='2', `title`='Yandex', `type`='yandex'");
    }

    public function down() {
        $this->db->query('DROP TABLE `indexing_place`');
    }
}
