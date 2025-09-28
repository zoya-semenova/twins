<?php
/**
 * Migrate class is base of pcgCMS migrations.
 *
 * @author viktor
 */
abstract class pcgMigrate {
    protected $db;

    public function __construct($db, $SITE_URL) {
        $this->db = $db;
        $this->SITE_URL = $SITE_URL;
    }

    public function apply() {
        $this->up();
        return true;
    }

    public function cancel() {
        $this->down();
        return true;
    }

    abstract public function up();

    abstract public function down();
}
