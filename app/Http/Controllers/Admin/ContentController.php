<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Destination;use App\Models\Testimonial;use App\Models\WebsiteSetting;use App\Models\HomepageSection;use App\Models\Media;
use Illuminate\Http\Request;use Illuminate\Support\Str;use Illuminate\Support\Facades\Storage;
class ContentController extends Controller {
 public function destinations(){return view('admin.content',['kind'=>'destinations','items'=>Destination::latest()->paginate(20)]);}
 public function saveDestination(Request $r,?Destination $item=null){$d=$r->validate(['name'=>'required|max:180','description'=>'nullable|string','image'=>'nullable|string|max:255','image_upload'=>'nullable|image|max:10240','published'=>'nullable|boolean']);if($r->hasFile('image_upload')){$d['image']=$r->file('image_upload')->store('destinations','public');if($item?->image&&str_starts_with($item->image,'destinations/'))Storage::disk('public')->delete($item->image);}unset($d['image_upload']);$d['slug']=Str::slug($d['name']);$d['published']=$r->boolean('published');$item?->update($d)??Destination::create($d);return back()->with('status','Destination saved.');}
 public function deleteDestination(Destination $item){if($item->image&&str_starts_with($item->image,'destinations/'))Storage::disk('public')->delete($item->image);$item->delete();return back();}
 public function testimonials(){return view('admin.content',['kind'=>'testimonials','items'=>Testimonial::latest()->paginate(20)]);}
 public function saveTestimonial(Request $r,?Testimonial $item=null){$d=$r->validate(['name'=>'required|max:180','location'=>'nullable|max:180','quote'=>'required|string','rating'=>'required|integer|min:1|max:5','published'=>'nullable|boolean']);$d['published']=$r->boolean('published');$item?->update($d)??Testimonial::create($d);return back()->with('status','Testimonial saved.');}
 public function deleteTestimonial(Testimonial $item){$item->delete();return back();}
 public function settings(){
  $defaults=[
   'site_name'=>'ZGANG Tours & Travels','logo'=>'assets/images/logo.png','favicon'=>'assets/images/favicon.png','phone'=>'+91 60036 04350','whatsapp'=>'916003604350',
   'email'=>'info@zgangtoursandtravels.com','address'=>'Assam, Northeast India','facebook'=>'',
   'instagram'=>'https://www.instagram.com/zgangtoursandtravels/','youtube'=>'',
   'footer'=>'','footer_description'=>'Curating unforgettable journeys across Northeast India with love, passion and responsibility.','seo_title'=>'ZGANG Tours & Travels - Custom Northeast India Tour Packages',
   'seo_description'=>'Custom tour packages and authentic experiences across Northeast India.',
  ];
  foreach($defaults as $key=>$value)WebsiteSetting::firstOrCreate(['key'=>$key],['value'=>$value]);
  return view('admin.settings',['settings'=>WebsiteSetting::orderBy('key')->get()->keyBy('key'),'media'=>Media::where('mime_type','like','image/%')->latest()->get()]);
 }
 public function saveSettings(Request $r){
  $d=$r->validate([
   'values'=>'required|array',
   'logo_upload'=>'nullable|image|max:10240',
   'favicon_upload'=>'nullable|image|max:4096',
   'logo_media'=>'nullable|integer|exists:media,id',
   'favicon_media'=>'nullable|integer|exists:media,id',
   'logo_remove'=>'nullable|boolean',
   'favicon_remove'=>'nullable|boolean',
  ]);
  foreach($d['values'] as $key=>$value)WebsiteSetting::updateOrCreate(['key'=>$key],['value'=>is_scalar($value)?$value:null]);
  foreach(['logo_upload'=>'logo','favicon_upload'=>'favicon'] as $upload=>$key){
   $removeKey=$key.'_remove';
   $mediaKey=$key.'_media';
   if($r->boolean($removeKey)){
    WebsiteSetting::updateOrCreate(['key'=>$key],['value'=>null]);
   }elseif(!empty($d[$mediaKey]??null)){
    $path=Media::findOrFail($d[$mediaKey])->path;
    WebsiteSetting::updateOrCreate(['key'=>$key],['value'=>$path]);
   }elseif($r->hasFile($upload)){
    $path=$r->file($upload)->store('settings','public');
    WebsiteSetting::updateOrCreate(['key'=>$key],['value'=>'storage/'.$path]);
   }
  }
  return back()->with('status','Settings saved.');
 }
 public function sections(){ $defaults=['hero'=>['heading'=>'Journeys that stay with you.','body'=>'Custom tour packages, authentic experiences and memories that last a lifetime across Northeast India.','image'=>'assets/images/hero.jpg','video'=>'assets/videos/hero-seamless.mp4'],'about'=>['heading'=>'Your local guide to the Northeast','body'=>'ZGANG Tours & Travels plans custom tour packages across Northeast India, from the Hornbill Festival to Kaziranga, Meghalaya and Tawang.','image'=>'assets/images/about.jpg']];foreach($defaults as $key=>$values){$existing=HomepageSection::where('key',$key)->first();if(!$existing)HomepageSection::create($values+['key'=>$key,'visible'=>true]);else{$repair=[];foreach(['heading','body','image','video'] as $field)if(blank($existing->$field)&&isset($values[$field]))$repair[$field]=$values[$field];if($repair)$existing->update($repair);}}return view('admin.sections',['sections'=>HomepageSection::whereIn('key',['hero','about'])->orderBy('id')->get(),'media'=>Media::latest()->get()]);}
 public function saveSections(Request $r){$r->validate(['sections'=>'nullable|array','sections.*.image_upload'=>'nullable|image|max:10240','sections.*.video_upload'=>'nullable|file|mimes:mp4,webm,mov|max:51200','sections.*.image_media'=>'nullable|integer|exists:media,id','sections.*.video_media'=>'nullable|integer|exists:media,id']);foreach($r->input('sections',[]) as $key=>$v){$existing=HomepageSection::where('key',$key)->first();$values=['heading'=>$v['heading']??null,'body'=>$v['body']??null];if(array_key_exists('image_remove',$v)&&$v['image_remove'])$values['image']=null;elseif(!empty($v['image_media']))$values['image']=Media::find($v['image_media'])->path;elseif($r->hasFile("sections.$key.image_upload"))$values['image']='storage/'.$r->file("sections.$key.image_upload")->store('homepage','public');if(array_key_exists('video_remove',$v)&&$v['video_remove'])$values['video']=null;elseif(!empty($v['video_media']))$values['video']=Media::find($v['video_media'])->path;elseif($r->hasFile("sections.$key.video_upload"))$values['video']='storage/'.$r->file("sections.$key.video_upload")->store('homepage','public');HomepageSection::updateOrCreate(['key'=>$key],$values+['visible'=>$existing?->visible??true]);}return back()->with('status','Homepage banners saved.');}
}
