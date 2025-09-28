<?php

class m1549003955_create_table_files extends pcgMigrate {
    public function up() {
        $this->db->query("CREATE TABLE IF NOT EXISTS `files` (
                              `id` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                              `name` varchar(255) NOT NULL
                          ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
    }

    public function down() {
        $this->db->query('DROP TABLE `files` ');
    }
}
