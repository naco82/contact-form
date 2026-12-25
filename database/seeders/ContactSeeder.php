<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Fakerを使って20件のダミーデータを投入する
        foreach (range(1, 20) as $i) {
            $contact = Contact::factory()->make();
            $contact->category_id = Category::inRandomOrder()->first()->id;
            $contact->save();

            //タグをランダムに付与する
            $tagIds = Tag::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $contact->tags()->attach($tagIds);
        }
    }
}
