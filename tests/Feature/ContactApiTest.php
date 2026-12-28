<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContactApiTest extends TestCase
{
    use RefreshDatabase;
    /**
     * @test
     */
    public function APIでお問い合わせ一覧を取得できること(): void
    {
        //Act
        $response = $this->getJson('/api/v1/contacts');

        //Assert
        $response->assertStatus(200);
        $response->assertJsonStructure(['data']);
    }
}
