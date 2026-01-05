<?php
class CheckDB extends Controller {
    public function index() {
        $db = new Database;
        $db->query("DESCRIBE users");
        $rows = $db->resultSet();
        foreach($rows as $row) {
            echo $row['Field'] . "\n";
        }
    }
}
