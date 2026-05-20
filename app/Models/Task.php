<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
   protected $fillable=[
'title',
'description',
'status',
'kategori',
'prioritas',
'tenggat',
'file'
];

protected $casts=[
'tenggat'=>'date'
];
}