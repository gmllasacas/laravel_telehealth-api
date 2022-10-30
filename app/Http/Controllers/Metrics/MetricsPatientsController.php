<?php


namespace App\Http\Controllers\Metrics;


use App\Http\Controllers\MetricsController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MetricsPatientsController extends MetricsController
{
    /**
     * Return count of total patients
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalPatients(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $patients = $this->repository->getCountPatients($filters);

            return $this->returnSuccess($patients, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of the last week new patients
     *
     * @return JsonResponse
     */
    public function getTotalNewPatientsLastWeek(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 week")),
            ];

            $patients = $this->repository->getCountPatients($filters);

            return $this->returnSuccess($patients, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of the last month new patients
     *
     * @return JsonResponse
     */
    public function getTotalNewPatientsLastMonth(): JsonResponse
    {
        try {
            $filters = [
                'start_date' => date("Y-m-d", strtotime("-1 month")),
            ];

            $patients = $this->repository->getCountPatients($filters);

            return $this->returnSuccess($patients, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total patients by gender
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalPatientsByGender(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $patients = $this->repository->getCountPatients($filters);

            $filters['gender'] = 'male';
            $males = $this->repository->getCountPatients($filters);

            $filters['gender'] = 'female';
            $females = $this->repository->getCountPatients($filters);

            $patients['males'] = $males['count'];
            $patients['females'] = $females['count'];

            return $this->returnSuccess(
                array_merge(['males' => $males['count'], 'females' => $females['count']], $patients)
                , $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total patients that have at least a product purchased
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getTotalPatientsWithProductsPurchased(Request $request): JsonResponse
    {
        try {
            $filters = $request->input();

            $patients = $this->repository->getCountPatientsByProduct('shipped', $filters);

            return $this->returnSuccess($patients, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

    /**
     * Return count of total patients by state
     *
     * The address type shipping is used to ge the data
     *
     * @return JsonResponse
     */
    public function getTotalPatientsByState(): JsonResponse
    {
        try {
            $filters = ['address_type' => 'shipping'];

            $patients = $this->repository->getCountPatientsByState($filters);

            return $this->returnSuccess($patients, $this->status_success);

        } catch (\Throwable $e) {

            return $this->returnError($e->getMessage(), $this->status_bad_request);
        }
    }

}
