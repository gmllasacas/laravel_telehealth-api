<?php


namespace App\Http\Controllers\Metrics;


use App\Http\Controllers\MetricsController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetricsPartnersController extends MetricsController
{
    /**
     * Return count of total partners
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalPartners(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $partners = $this->repository->getCountPartners($filters);

            return $this->returnSuccess($partners, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of the last week new partners
     *
     * @return JsonResponse
     */
    public function getTotalNewPartnersLastWeek(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 week")),
            ];

            $partners = $this->repository->getCountPartners($filters);

            return $this->returnSuccess($partners, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of the last month new partners
     *
     * @return JsonResponse
     */
    public function getTotalNewPartnersLastMonth(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 month")),
            ];

            $partners = $this->repository->getCountPartners($filters);

            return $this->returnSuccess($partners, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

}
