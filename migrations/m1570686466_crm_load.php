<?php

class m1570686466_crm_load extends pcgMigrate {
    public function up() {
        $this->db->query("CREATE TABLE IF NOT EXISTS `crm_flat` (
                              `id` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                              `flat_id` varchar(255) NULL,
                              `floor` varchar(255) NULL,
                              `entrance` varchar(255) NULL,
                              `num` varchar(255) NULL,
                              `area` varchar(255) NULL,
                              `price` varchar(255) NULL,
                              `price_action` varchar(255) NULL,
                              `room` varchar(255) NULL,
                              `type` varchar(255) NULL,
                              `parent_id` varchar(255) NULL,
                              `status` varchar(255) NULL,
                              `exist` enum('y','n') NOT NULL DEFAULT 'n',
                              UNIQUE KEY `flat_id` (`flat_id`)
                          ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
    }

    public function down() {
        $this->db->query('DROP TABLE `crm_flat` ');
    }
}
