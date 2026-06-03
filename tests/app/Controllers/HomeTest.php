<?php

namespace App\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    // 2. Create the test method
    public function testHomePage()
    {
        // 3. Add assertion
        $result = $this->get('/');
        $result->assertStatus(200);
    }
}