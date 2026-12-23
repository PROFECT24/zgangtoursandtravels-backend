<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Package;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\Media;
use App\Models\HomepageSection;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Hornbill Festival Escape','Highland & Heritage Trail','Wild Assam Getaway','Tawang Monastery Road Trip','Meghalaya Clouds & Caves','Sikkim Himalayan Sojourn'] as $name) {
            $image=match($name){'Hornbill Festival Escape'=>'hornbill.jpg','Highland & Heritage Trail'=>'kohima.jpg','Wild Assam Getaway'=>'kaziranga.jpg','Tawang Monastery Road Trip'=>'tawang.jpg','Meghalaya Clouds & Caves'=>'meghalaya.jpg',default=>'sikkim.jpg'};
            Package::updateOrCreate(['slug' => Str::slug($name)], ['name'=>$name,'published'=>true,'cover_image'=>'assets/images/'.$image]);
        }
        foreach(glob(public_path('assets/images/*')) as $file){if(!is_file($file))continue;$mime=mime_content_type($file)?:'application/octet-stream';Media::firstOrCreate(['path'=>'assets/images/'.basename($file)],['name'=>basename($file),'mime_type'=>$mime,'size'=>filesize($file)]);}
        foreach(glob(public_path('assets/videos/*')) as $file){if(!is_file($file))continue;$mime=mime_content_type($file)?:'video/mp4';Media::firstOrCreate(['path'=>'assets/videos/'.basename($file)],['name'=>basename($file),'mime_type'=>$mime,'size'=>filesize($file)]);}
        HomepageSection::whereNotIn('key',['hero','about'])->delete();
        $sections=[
            'hero'=>['heading'=>'Journeys that stay with you.','body'=>'Custom tour packages, authentic experiences and memories that last a lifetime across Northeast India.','image'=>'assets/images/hero.jpg','video'=>'assets/videos/hero-seamless.mp4'],
            'about'=>['heading'=>'Your local guide to the Northeast','body'=>'ZGANG Tours & Travels plans custom tour packages across Northeast India, from the Hornbill Festival to Kaziranga, Meghalaya and Tawang.','image'=>'assets/images/about.jpg'],
        ];
        foreach($sections as $key=>$values) HomepageSection::updateOrCreate(['key'=>$key],$values+['visible'=>true]);
        foreach([
            ['name'=>'Aditi Sharma','location'=>'Delhi','quote'=>'The Hornbill Festival trip was beyond amazing! Every detail was perfect and the team took such good care of us.'],
            ['name'=>'Rohit Verma','location'=>'Bengaluru','quote'=>'Beautiful homestays, warm people and breathtaking views. Northeast truly stole our hearts.'],
            ['name'=>'Megha Iyer','location'=>'Mumbai','quote'=>'Seamless planning, great stays and unforgettable experiences. Can’t wait for our next trip with ZGANG!'],
        ] as $testimonial) Testimonial::firstOrCreate(['name'=>$testimonial['name']],$testimonial+['rating'=>5,'published'=>true]);
        foreach([
            'site_name'=>'ZGANG Tours & Travels',
            'logo'=>'assets/images/logo.png',
            'favicon'=>'assets/images/favicon.png',
            'phone'=>'+91 60036 04350',
            'whatsapp'=>'916003604350',
            'email'=>'info@zgangtoursandtravels.com',
            'address'=>'Assam, Northeast India',
            'facebook'=>'',
            'instagram'=>'https://www.instagram.com/zgangtoursandtravels/',
            'youtube'=>'',
            'footer'=>'ZGANG Tours & Travels',
            'footer_description'=>'Curating unforgettable journeys across Northeast India with love, passion and responsibility.',
            'seo_title'=>'ZGANG Tours & Travels - Custom Northeast India Tour Packages',
            'seo_description'=>'Custom tour packages and authentic experiences across Northeast India.',
        ] as $key=>$value) WebsiteSetting::updateOrCreate(['key'=>$key],['value'=>$value]);
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            User::updateOrCreate(['email'=>env('ADMIN_EMAIL')],['name'=>'Website Administrator','password'=>Hash::make(env('ADMIN_PASSWORD'))]);
        }
    }
}
