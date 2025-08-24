<?php

namespace App\Services;

use Devicaro16\MicroservicesCommon\Services\Traits\ConsumeExternalService;

class EvaluationService
{

    protected $token;
    protected $url;

    use ConsumeExternalService;

    public function __construct()
    {
        $this->token = config('services.micro_02.token');
        $this->url = config('services.micro_02.url');
    }


    public function getEvaluationsCompany(string $company)
    {
        $response = $this->request('get', "/evaluations/{$company}");

        return $response->body();
    }

}

?>