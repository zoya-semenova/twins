<?php

class m1457618300_default_data extends pcgMigrate {
    public function up() {
        $this->db->query("INSERT INTO `sections` 
                                      (`section_id`, `section_parent_id`, `section_active`, `section_visible`, 
                                       `section_system`, `section_order`, `section_name`, `section_title`, 
                                       `section_meta_title`, `section_keywords`, `section_description`, 
                                       `section_module`, `section_ext`, `section_link`, `section_template`, 
                                       `section_head`, `section_footer`, `lang`) 
                               VALUES (1, 0, 1, 1, 0, 1, 'main', 'Главная', '', '', '', '', 0, '/', '', '', '', 'ru'),
                                      (2, 0, 1, 1, 0, 2, '', 'Home', 'Home', '', '', '', 0, '/', '', '', '', 'en');");

        $this->db->query("INSERT INTO `users` 
                                      (`user_id`, `user_login`, `user_password`, `user_root`, `show_on_list`, 
                                       `name`, `phone`, `company`, `email`) 
                               VALUES (1, 'admin', 'admin', 1, 0, '', '', '', '');");

        $this->db->query("INSERT INTO `users_access` 
                                      (`user_id`, `module`, `name`, `value`) 
                               VALUES (1, 'admin', 'users', 'true'),
                                      (1, 'admin', 'robots_txt', 'true'),
                                      (1, 'admin', 'templates', 'true'),
                                      (1, 'admin', 'sections_content', 'true'),
                                      (1, 'admin', 'sections', 'true'),
                                      (1, 'admin', 'stat', 'true'),
                                      (1, 'admin', 'admin', 'true'),
                                      (1, 'admin', 'clear_cache', 'true'),
                                      (1, 'admin', 'applied_migrations', 'true');");
    }

    public function down() {
        $this->db->query('TRUNCATE `sections` ');
        $this->db->query('TRUNCATE `users` ');
        $this->db->query('TRUNCATE `users_access` ');
    }
}
