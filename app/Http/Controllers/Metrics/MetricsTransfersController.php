<?php


namespace App\Http\Controllers\Metrics;


use App\Http\Controllers\MetricsController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetricsTransfersController extends MetricsController
{
    /**
     * Return count of total transfers
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalTransfers(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $transfers = $this->repository->getCountTransfers($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total transfers in the last week
     *
     * @return JsonResponse
     */
    public function getTotalTransfersLastWeek(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 week")),
            ];

            $transfers = $this->repository->getCountTransfers($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total transfers in the last month
     *
     * @return JsonResponse
     */
    public function getTotalTransfersLastMonth(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 month")),
            ];

            $transfers = $this->repository->getCountTransfers($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total transfers in the last three months
     *
     * @return JsonResponse
     */
    public function getTotalTransfersLastQuarterly(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-3 month")),
            ];

            $transfers = $this->repository->getCountTransfers($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed with a product purchase
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalTransfersClosedWithPurchase(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $transfers = $this->repository->getCountTransfersWithPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed with a product purchase in the last week
     *
     * @return JsonResponse
     */
    public function getTotalTransfersWithPurchaseLastWeek(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 week")),
            ];

            $transfers = $this->repository->getCountTransfersWithPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed with a product purchase in the last month
     *
     * @return JsonResponse
     */
    public function getTotalTransfersWithPurchaseLastMonth(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 month")),
            ];

            $transfers = $this->repository->getCountTransfersWithPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed with a product purchase in the last three months
     *
     * @return JsonResponse
     */
    public function getTotalTransfersLastWithPurchaseQuarterly(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-3 month")),
            ];

            $transfers = $this->repository->getCountTransfersWithPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed without a product purchase
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalTransfersClosedWithoutPurchase(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $transfers = $this->repository->getCountTransfersWithoutPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed without a product purchase in the last week
     *
     * @return JsonResponse
     */
    public function getTotalTransfersWithoutPurchaseLastWeek(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 week")),
            ];

            $transfers = $this->repository->getCountTransfersWithoutPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed without a product purchase in the last month
     *
     * @return JsonResponse
     */
    public function getTotalTransfersWithoutPurchaseLastMonth(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 month")),
            ];

            $transfers = $this->repository->getCountTransfersWithoutPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total number of transfer closed without a product purchase in the last three months
     *
     * @return JsonResponse
     */
    public function getTotalTransfersLastWithoutPurchaseQuarterly(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-3 month")),
            ];

            $transfers = $this->repository->getCountTransfersWithoutPurchase($filters);

            return $this->returnSuccess($transfers, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

}
