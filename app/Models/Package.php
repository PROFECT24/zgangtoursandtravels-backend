<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Package extends Model {
 protected $fillable=['name','slug','destination','location_details','category','summary','description','duration','group_size','difficulty','season','transport','price','cover_image','highlights','itinerary','inclusions','exclusions','terms','faqs','seo_title','seo_description','published','featured'];
 protected function casts(): array { return ['published'=>'boolean','featured'=>'boolean','highlights'=>'array','itinerary'=>'array','inclusions'=>'array','exclusions'=>'array','faqs'=>'array']; }
 public function images(){return $this->hasMany(PackageImage::class)->orderBy('sort_order');}
}
