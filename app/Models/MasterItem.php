<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'master_items';
    protected $filelabel = ['kode', 'nama', 'harga_beli', 'laba', 'supplier', 'jenis'];
    protected $casts = ['harga_beli' => 'integer','laba' => 'integer'];
}
