<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    protected $endpoint = '/companies';

    /**
     * @return void
     */
    public function test_get_all_companies(): void
    {

        Company::factory()->count(2)->create();

        $response = $this->getJson($this->endpoint);
        // $response->dump();
        $response->assertJsonCount(2, 'data');
        $response->assertStatus(200);

    }

    /**
     * @return void
     */

    public function test_error_get_single_Company(): void
    {

        $fakeCompany = 'fake-uuid';

        $response = $this->getJson("{$this->endpoint}/{$fakeCompany}");
        $response->assertStatus(404);

    }

    /**
     * @return void
     */

    public function test_get_single_company(): void
    {

        $company = Company::factory()->create();

        $response = $this->getJson("{$this->endpoint}/{$company->uuid}");
        $response->assertStatus(200);

    }


    /**
     * @return void
     */

    public function test_validation_store_company(): void
    {

        $response = $this->postJson("{$this->endpoint}", [
            'title' => '',
        ]);

        $response->dump();

        $response->assertStatus(422);

    }

    /**
     * @return void
     */

    public function test_store_company(): void
    {

        $category = Category::factory()->create();

        $response = $this->postJson("{$this->endpoint}", [
            'category_id' => $category->id,
            'name' => 'Mock Company 01',
            'email' => 'mockcompany01@gmail.com',
            'whatsapp' => '988293210',
        ]);

        $response->dump();

        $response->assertStatus(201);

    }

    /**
     * @return void
     */

    public function test_update_company(): void
    {

        $company = Company::factory()->create();

        $data = [
            'category_id' => $company->category_id,
            'name' => 'Mock Company 01',
            'email' => 'mockcompany01@gmail.com',
            'whatsapp' => '988293210',
        ];

        $fakeCompany = 'fake-uuid';

        $response = $this->putJson("{$this->endpoint}/{$fakeCompany}", $data);

        $response->dump();

        $response->assertStatus(404);


        $response = $this->putJson("{$this->endpoint}/{$fakeCompany}", []);

        $response->dump();

        $response->assertStatus(422);


        $response = $this->putJson("{$this->endpoint}/{$company->uuid}", []);

        $response->dump();

        $response->assertStatus(422);


        $response = $this->putJson("{$this->endpoint}/{$company->uuid}", $data);

        $response->dump();

        $response->assertStatus(200);

    }

    public function test_delete_Company(): void
    {

        $company = Company::factory()->create();


        $fakeCompany = 'fake-uuid';

        $response = $this->deleteJson("{$this->endpoint}/{$fakeCompany}");

        $response->dump();

        $response->assertStatus(404);



        $response = $this->deleteJson("{$this->endpoint}/{$company->uuid}");

        $response->dump();

        $response->assertStatus(204);

    }
}
