<?php

class m1578989519_news_type extends pcgMigrate {
    public function up() {
        $this->db->query("INSERT INTO `news_type` SET `id`='1',`title`='Новость', `type`='news'");
        $this->db->query("INSERT INTO `news_type` SET `id`='2',`title`='Акция', `type`='promo'");
    }

    public function down() {
        $this->db->query('TRUNCATE `news_type`');
    }
}
