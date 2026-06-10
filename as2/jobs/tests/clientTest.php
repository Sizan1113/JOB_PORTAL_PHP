<?php require_once __DIR__ . '/../classes/client.php';

use PHPUnit\Framework\TestCase;

class clientTest extends TestCase{
    public function testDisplay(){
        $c1 = new client();
        $this -> expectOutputString(
            "Showing client info"
        );
        $c1->display();
    }
}

