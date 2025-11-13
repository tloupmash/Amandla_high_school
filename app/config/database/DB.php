<?php

namespace App\Config\Database;

use App\Config\Config;

class DB extends Config
{
    public function dns()
    {
        return $this->dns = "{$this->driver}:host={$this->host};dbname={$this->dbname}";
    }

    public function db()
    {
        try {
            $pdo = new \PDO($this->dns(), $this->user, $this->pass);
            $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);

            return $pdo;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}