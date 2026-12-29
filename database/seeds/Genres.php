<?php

use App\Director;
use App\Genre;
use App\Star;
use App\Writer;
use Illuminate\Database\Seeder;

class Genres extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $genres=['action','adventure', 'animation', 'Comedy', 'Crime', 'documentary','drama','fantasy','family', 'history', 'horror', 'Musical','romance', 'sport', 'war'];
        foreach ($genres as  $category) {
            Genre::create([
                'name'=>$category
            ]);
        }

        for ($i=0; $i <5 ; $i++) {
            Star::create([
                'name'=>'Star'.$i
            ]);
        }
        for ($i=0; $i <5 ; $i++) {
            Director::create([
                'name'=>'Director'.$i
            ]);
        }
        for ($i=0; $i <5 ; $i++) {
            Writer::create([
                'name'=>'Writer'.$i
            ]);
        }
    }
}
