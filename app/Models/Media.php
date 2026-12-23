<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Media extends Model {protected $fillable=['name','path','mime_type','size','alt_text'];public function galleryItem(){return $this->hasOne(GalleryItem::class);}}
