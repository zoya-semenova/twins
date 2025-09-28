<?php

class m1579178907_flat_status extends pcgMigrate {
    public function up() {
        $this->db->query("INSERT INTO `cat_status` SET `id`='1', `name`='free', `title`='В продаже'");
        $this->db->query("INSERT INTO `cat_status` SET `id`='2', `name`='sold', `title`='Продана'");
        $this->db->query("INSERT INTO `cat_status` SET `id`='3', `name`='reserved', `title`='Забронирована'");
    }

    public function down() {
        $this->db->query('TRUNCATE `cat_statuses`');
    }
}
