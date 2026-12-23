<?php
namespace App\Models;use Illuminate\Database\Eloquent\Model;class GalleryItem extends Model{protected $fillable=['media_id','sort_order'];public function media(){return $this->belongsTo(Media::class);}}
