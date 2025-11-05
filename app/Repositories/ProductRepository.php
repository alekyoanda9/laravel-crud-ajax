<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use stdClass;

class ProductRepository
{
    protected $table = 'products';

    public function getAllProducts()
    {
        return DB::table($this->table)->orderByDesc('id')->get();
    }

    public function create(array $data)
    {
        return DB::table($this->table)->insertGetId($data);
    }

    public function findById(int $id): ?stdClass
    {
        return DB::table($this->table)->where('id', $id)->first();
    }

    public function update(int $id, array $data)
    {
        DB::table($this->table)->where('id', $id)->update($data);

        return $this->findById($id);
    }

    public function delete(int $id)
    {
        return DB::table('products')->where('id', $id)->delete();
    }
}
