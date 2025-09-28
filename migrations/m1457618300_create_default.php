<?php

class m1457618300_create_default extends pcgMigrate {
    public function up() {
        $this->db->query("CREATE TABLE IF NOT EXISTS `sections` (
                                `section_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                                `section_parent_id` int(11) unsigned NOT NULL DEFAULT '0',
                                `section_active` tinyint(1) NOT NULL DEFAULT '1',
                                `section_visible` tinyint(1) unsigned NOT NULL DEFAULT '0',
                                `section_static_link` tinyint(1) unsigned NOT NULL DEFAULT '0',
                                `section_system` tinyint(1) unsigned NOT NULL DEFAULT '0',
                                `section_order` int(11) NOT NULL DEFAULT '0',
                                `section_name` varchar(64) NOT NULL DEFAULT '',
                                `section_title` varchar(255) NOT NULL,
                                `section_meta_title` varchar(255) NOT NULL,
                                `section_keywords` text NOT NULL,
                                `section_description` text NOT NULL,
                                `section_module` varchar(64) CHARACTER SET utf8 NOT NULL,
                                `section_ext` tinyint(1) NOT NULL DEFAULT '0',
                                `section_link` varchar(255) NOT NULL,
                                `section_template` varchar(255) NOT NULL,
                                `section_head` varchar(255) NOT NULL,
                                `section_footer` varchar(255) NOT NULL,
                                `lang` varchar(5) NOT NULL DEFAULT 'ru',
                                `appointment` varchar(255) NOT NULL,
                                PRIMARY KEY (`section_id`),
                                KEY `section_parent_id` (`section_parent_id`),
                                KEY `section_visible` (`section_visible`),
                                KEY `section_active` (`section_active`),
                                KEY `section_link` (`section_link`)
                          ) ENGINE=InnoDB  DEFAULT CHARSET=utf8;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `users` (
                                `user_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                                `user_login` varchar(64) NOT NULL DEFAULT '',
                                `user_password` varchar(64) NOT NULL DEFAULT '',
                                `user_root` tinyint(1) NOT NULL DEFAULT '1',
                                `show_on_list` tinyint(1) unsigned NOT NULL DEFAULT '0',
                                `name` varchar(255) NOT NULL DEFAULT '',
                                `phone` varchar(255) NOT NULL,
                                `company` varchar(255) NOT NULL,
                                `email` varchar(255) NOT NULL,
                                PRIMARY KEY (`user_id`)
                          ) ENGINE=InnoDB  DEFAULT CHARSET=utf8;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `users_access` (
                                `user_id` int(11) unsigned NOT NULL DEFAULT '0',
                                `module` varchar(64) NOT NULL,
                                `name` varchar(64) NOT NULL,
                                `value` varchar(255) NOT NULL,
                                UNIQUE KEY `user_id_2` (`user_id`,`module`,`name`),
                                KEY `user_id` (`user_id`),
                                KEY `module` (`module`),
                                KEY `name` (`name`)
                          ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
    }

    public function down() {
        $this->db->query('DROP TABLE `sections` ');
        $this->db->query('DROP TABLE `users` ');
        $this->db->query('DROP TABLE `users_access` ');
    }
}
