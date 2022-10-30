<?php


namespace App\Http\Controllers\Metrics;


use App\Http\Controllers\MetricsController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetricsProductsController extends MetricsController
{
    /**
     * Return count of total products sold
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalSoldProducts(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $products = $this->repository->getCountProducts('shipped', $filters);

            return $this->returnSuccess($products, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total products sold the last week
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalSoldProductsLastWeek(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();
            $filters['start_date'] = date("Y-m-d", strtotime("-1 week"));
            unset($filters['end_date']);

            $products = $this->repository->getCountProducts('shipped', $filters);

            return $this->returnSuccess($products, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total products sold the last month
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalSoldProductsLastMonth(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();
            $filters['start_date'] = date("Y-m-d", strtotime("-1 month"));
            unset($filters['end_date']);

            $products = $this->repository->getCountProducts('shipped', $filters);

            return $this->returnSuccess($products, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total products sold the last three months
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalSoldProductsLastQuarterly(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();
            $filters['start_date'] = date("Y-m-d", strtotime("-3 month"));
            unset($filters['end_date']);

            $products = $this->repository->getCountProducts('shipped', $filters);

            return $this->returnSuccess($products, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

}
