<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'category_id','sku','barcode','name','price','stock_qty','image','status',
        'deleted_at','created_at','updated_at'
    ];
}
