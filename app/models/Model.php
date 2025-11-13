<?php

namespace App\Models;

use App\Config\Database\DB;

class Model extends DB
{
    protected $pdo;

    public function db()
    {
        if (!$this->pdo) {
            $this->pdo = (new DB)->db();
        }
        return $this->pdo;
    }
}
