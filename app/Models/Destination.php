<?php
namespace App\Models;use Illuminate\Database\Eloquent\Model;class Destination extends Model{protected $fillable=['name','slug','description','image','published'];protected function casts():array{return ['published'=>'boolean'];}}
