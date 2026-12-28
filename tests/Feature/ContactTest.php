<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;
    /**
     * @test
     */
    public function 公開フォームのトップページが正常に表示されること(): void
    {
        //Act
        $response = $this->get('/');

        //Assert
        $response->assertStatus(200);
    }
    /**
     * @test
     */
    public function 公開フォームのサンクスページが正常に表示されること(): void
    {
        //Act
        $response = $this->get('/thanks');

        //Assert
        $response->assertStatus(200);
    }
    /**
     * @test
     */
    public function 正しい入力を送るとデータベースcontactsテーブルに1件保存され、サンクスページへ移動すること(): void
    {
        //Arrange
        $category = Category::create(['content' => 'テストカテゴリ']);

        //Act
        $response = $this->post(route('contact.store'), [
            'first_name' => '太郎',
            'last_name' => 'テスト',
            'gender' => 1,
            'email' => 'test@example.com',
            'tel' => '09034567890',
            'address' => '静岡県浜松市砂山町1-1-3',
            'category_id' => $category->id,
            'detail' => '手順書求む',
        ]);
        //Assert
        $response->assertRedirect(route('contact.thanks'));
        $this->assertDatabaseHas('contacts', ['email' => 'test@example.com']);
    }
}
