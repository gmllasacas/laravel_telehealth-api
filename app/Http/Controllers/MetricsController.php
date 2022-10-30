<?php


namespace App\Http\Controllers;


use App\Repositories\MetricRepository;
use Illuminate\Http\Request;

class MetricsController extends ApiController
{
    /**
     * @var MetricRepository
     */
    protected $repository;

    /**
     * MetricsController constructor.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);

        $this->repository = new MetricRepository();
    }

}
