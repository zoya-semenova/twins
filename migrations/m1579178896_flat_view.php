<?php

class m1579178896_flat_view extends pcgMigrate {
    public function up() {
        $this->db->query("INSERT INTO `cat_view` SET `id`='1', `name`='flat',`title`='Квартира', `crm`='flat'");
        $this->db->query("INSERT INTO `cat_view` SET `id`='2', `name`='parking',`title`='Машиноместа', `crm`='garage'");
        $this->db->query("INSERT INTO `cat_view` SET `id`='3', `name`='commerce',`title`='Коммерческая недвижимость', `crm`='comm'");
        $this->db->query("INSERT INTO `cat_view` SET `id`='4', `name`='storerooms',`title`='Кладовые помещения', `crm`='storageroom'");
    }

    public function down() {
        $this->db->query('TRUNCATE `cat_view`');
    }
}
