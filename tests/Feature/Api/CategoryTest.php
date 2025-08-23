<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryTest extends TestCase
{

    protected $endpoint = '/categories';

    /**
     * @return void
     */
    public function test_get_all_categories(): void
    {

        Category::factory()->count(2)->create();

        $response = $this->getJson($this->endpoint);
        // $response->dump();
        $response->assertJsonCount(2, 'data');
        $response->assertStatus(200);

    }

    /**
     * @return void
     */

    public function test_error_get_single_category(): void
    {

        $fakeCategory = 'fake-category';

        $response = $this->getJson("{$this->endpoint}/{$fakeCategory}");
        $response->assertStatus(404);

    }

    /**
     * @return void
     */

    public function test_get_single_category(): void
    {

        $category = Category::factory()->create();

        $response = $this->getJson("{$this->endpoint}/{$category->url}");
        $response->assertStatus(200);

    }


    /**
     * @return void
     */

    public function test_validation_store_category(): void
    {

        $response = $this->postJson("{$this->endpoint}", [
            'title' => '',
            'description' => '',
        ]);

        $response->dump();

        $response->assertStatus(422);

    }

    /**
     * @return void
     */

    public function test_store_category(): void
    {

        $response = $this->postJson("{$this->endpoint}", [
            'title' => 'Category 01',
            'description' => 'Description - Category 01',
        ]);

        $response->dump();

        $response->assertStatus(201);

    }

    /**
     * @return void
     */

    public function test_update_category(): void
    {

        $category = Category::factory()->create();

        $data = [
            'title' => 'Mock Category',
            'description' => 'Description - Mock Category',
        ];

        $fakeCategory = 'fake-category';

        $response = $this->putJson("{$this->endpoint}/{$fakeCategory}", $data);

        $response->dump();

        $response->assertStatus(404);


        $response = $this->putJson("{$this->endpoint}/{$fakeCategory}", []);

        $response->dump();

        $response->assertStatus(422);


        $response = $this->putJson("{$this->endpoint}/{$category->url}", []);

        $response->dump();

        $response->assertStatus(422);


        $response = $this->putJson("{$this->endpoint}/{$category->url}", $data);

        $response->dump();

        $response->assertStatus(201);

    }

    public function test_delete_category(): void
    {

        $category = Category::factory()->create();


        $fakeCategory = 'fake-category';

        $response = $this->deleteJson("{$this->endpoint}/{$fakeCategory}");

        $response->dump();

        $response->assertStatus(404);



        $response = $this->deleteJson("{$this->endpoint}/{$category->url}");

        $response->dump();

        $response->assertStatus(204);

    }

}
