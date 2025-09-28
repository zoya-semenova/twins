<?php

class m1579178913_queue_tables extends pcgMigrate {
    public function up() {
        $this->db->query(
          "CREATE TABLE  IF NOT EXISTS `lumen_jobs` (
            `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            `queue` varchar(255) COLLATE utf8_general_ci NOT NULL,
            `payload` longtext COLLATE utf8_general_ci NOT NULL,
            `attempts` tinyint(3) unsigned NOT NULL,
            `reserved_at` int(10) unsigned DEFAULT NULL,
            `available_at` int(10) unsigned NOT NULL,
            `created_at` int(10) unsigned NOT NULL,
          PRIMARY KEY (`id`),
          KEY `jobs_queue_reserved_at_index` (`queue`,`reserved_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;");

        $this->db->query(
          "CREATE TABLE `lumen_failed_jobs` (
            `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
            `uuid` varchar(255) COLLATE utf8_general_ci NOT NULL,
            `connection` text COLLATE utf8_general_ci NOT NULL,
            `queue` text COLLATE utf8_general_ci NOT NULL,
            `payload` longtext COLLATE utf8_general_ci NOT NULL,
            `exception` longtext COLLATE utf8_general_ci NOT NULL,
            `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE (`uuid`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;");

}

    public function down() {
      $this->db->query('DROP TABLE `lumen_jobs` ');
      $this->db->query('DROP TABLE `lumen_failed_jobs` ');
    }
}
