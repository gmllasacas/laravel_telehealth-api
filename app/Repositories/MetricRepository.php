<?php


namespace App\Repositories;


use App\Models\Address;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MetricRepository
{

    /**
     * Returns the count of patients according to the filters
     *
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountPatients(array $filters = null): array
    {
        $filters = $filters ?? [];

        //$query = User::query()->where('role', User::ROLE_CONSUMER);
        $query = Patient::query();

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        $patients_count = $query->count();

        return [
            'count' => $patients_count,
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }

    /**
     * Returns the count of patients by state
     *
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountPatientsByState(array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = Address::query();

        $query->select(DB::raw('count(*) as user_count, state'));

        if (isset($filters['address_type'])) {
            $query->where('type', $filters['address_type']);
        }

        $query->groupBy('state');

        $patients = $query->get();

        $patients_count = [];

        foreach ($patients as $patient) {
            $patients_count[$patient['state']] = $patient['user_count'];
        }

        return [
            'states' => $patients_count,
            'address_type' => $filters['address_type'] ?? '',
        ];
    }

    /**
     * Return the count of patients according to the order status and filter
     *
     * @param string $status
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountPatientsByProduct(string $status = 'shipped', array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = Order::query();
        $query->distinct('user_id');

        $query->where('status', $status);

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $patients_count = $query->count('user_id');

        return [
            'count' => $patients_count,
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }

    /**
     * Returns the count of partners according to the filters
     *
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountPartners(array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = Partner::query();

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $partners_count = $query->count();

        return [
            'count' => $partners_count,
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }

    /**
     * Return the count of patients according to the order status and filter
     *
     * @param string $status
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountProducts(string $status = 'shipped', array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = DB::table('orders as O');

        $query->join('order_line_items as OLI', 'O.id', '=', 'OLI.order_id');

        $query->where('O.status', $status);

        if (isset($filters['product_id'])) {
            $query->where('OLI.product_id', $filters['product_id']);
        }

        if (isset($filters['start_date'])) {
            $query->where('O.created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('O.created_at', '<=', $filters['end_date']);
        }

        $products_count = $query->count('OLI.product_id');

        return [
            'count' => $products_count,
            'product_id' => $filters['product_id'] ?? '',
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }

    /**
     * Total number of transfers according to a filter with dates
     *
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountTransfers(array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = Order::query();

        $query->where('rx_type', 'rx_transfer');

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $transfers_count = $query->count();

        return [
            'count' => $transfers_count,
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }

    /**
     * Total number of transfers closed with product purchase
     *
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountTransfersWithPurchase(array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = Order::query();

        $query->where('rx_type', 'rx_transfer');

        $query->whereNotNull('prescription_id');

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $transfers_count = $query->count();

        return [
            'count' => $transfers_count,
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }

    /**
     * Total number of transfers closed without product purchase
     *
     * @param array|null $filters
     *
     * @return array
     */
    public function getCountTransfersWithoutPurchase(array $filters = null): array
    {
        $filters = $filters ?? [];

        $query = Order::query();

        $query->where('rx_type', 'rx_transfer');

        $query->where('status', 'cancelled');
        $query->whereNull('prescription_id');

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        $transfers_count = $query->count();

        return [
            'count' => $transfers_count,
            'start_date' => $filters['start_date'] ?? '',
            'end_date' => $filters['end_date'] ?? '',
        ];
    }
}
