<?php

namespace App\Console\Commands;

use App\Models\Address;
use App\Models\Allergy;
use App\Models\DrugStyle;
use App\Models\MedicalCondition;
use App\Models\Medication;
use App\Models\Order;
use App\Models\OrderLineItem;
use App\Models\Partner;
use App\Models\Patient;
use App\Models\PatientCC;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\Product;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Console\Command;
use File;
use DB;
use MedvantxIntegration\MedvantxIntegration;

class DataMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data_migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to migrate old db JSON to current DB';

    protected $integration;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        echo 'Migrate Data:'.PHP_EOL;
		$bar = $this->output->createProgressBar(count(File::allFiles(storage_path('migration-data'))));
		$bar->start();

		foreach (File::allFiles(storage_path('migration-data')) as $file) {
			$csv = fopen($file->getPathName(), "r");
			$filename = $file->getFilename();
            $filename = strtolower($filename);
            $filename = explode('.', $filename);
            unset($filename[0]);
            $filename = implode('.', $filename);
            $filename = str_replace(['medvantx_qa.', 'medvantx_dev.', '.csv'], '', $filename);
            $map = $this->map($filename);
            if ($map) {
                $headers = fgetcsv($csv, null, ",");
                $fields = [];
                foreach ($headers as $key => $val) {
                    if (isset($map['fields'][$val])) {
                        $fields[$key] = $map['fields'][$val];
                    }
                }
                while (($row = fgetcsv($csv, null, ",")) !== FALSE) {
                    $tmp = [];
                    foreach ($fields as $origin => $new) {
						if (isset($row[$origin])) {
							if (in_array($new, ['created_at', 'updated_at', 'last_updated_by_tenant_at'])) {
								if ($row[$origin]) {
									$tmp[$new] = date('Y-m-d H:i:s', strtotime($row[$origin]));
								} else {
									$tmp[$new] = null;
								}
							} elseif (in_array(strtolower($row[$origin]), ['true', 'false'])) {
								$tmp[$new] = strtolower($row[$origin]) == 'true' ? 1 : 0;
							} elseif (in_array($new, ['type'])) {
                                $tmp[$new] = str_replace('_address', '', strtolower($row[$origin]));
                            } else {
								$tmp[$new] = $row[$origin];
							}

							if (in_array($new, ['days_supply_info', 'drug_ids', 'shipping_method_ids', 'days_supplies'])) {
								$tmp[$new] = json_encode(fix_json_decode($tmp[$new]));
								if ($tmp[$new] == 'null') {
									$tmp[$new] = null;
								}
							}
						}
					}

					if ($map['table'] == 'patients') {
                        $tmp['medvantx_id'] = $tmp['id'];
                    }

                    if ($map['table'] == 'users') {
                        $this->migrateUsers($tmp);
                    } elseif ($map['table'] == 'site_product_mapping') {
                        DB::table($map['table'])->updateOrInsert(['product_id' => $tmp['product_id'], 'site_id' => $tmp['site_id']], $tmp);
                    } else {
                        if (isset($tmp['id'])) {
                            DB::table($map['table'])->updateOrInsert(['id' => $tmp['id']], $tmp);
                        } else {
                            DB::table($map['table'])->updateOrInsert($tmp, $tmp);
                        }
                    }
                }
            }

            File::delete($file->getPathname());

            $bar->advance();
		}

        $bar->finish();
        echo PHP_EOL;

        echo 'Seed service users!'.PHP_EOL;
        \Artisan::call('db:seed --force');

        echo 'Fix product records!'.PHP_EOL;
        \Artisan::call('fix_products');

        echo 'Set product logo!'.PHP_EOL;
        \Artisan::call('set_product_images');

        $this->integration = new MedvantxIntegration();

        echo 'Migrating patients:'.PHP_EOL;
        $this->migratePatients();

        $patients = Patient::select(['id', 'medvantx_id'])->whereNotNull('medvantx_id')->get();

        echo 'Migrating prescriptions and orders:'.PHP_EOL;
        $bar = $this->output->createProgressBar(count($patients));
        $bar->start();

        foreach ($patients as $patient) {
		    $this->migratePrescriptions($patient->id, $patient->medvantx_id);

		    $this->migrateOrders($patient->id, $patient->medvantx_id);

            $bar->advance();
        }

		$bar->finish();
		echo PHP_EOL;

        echo 'Set Telehealth'.PHP_EOL;
        $tmp = [
            '236b0779-8286-4041-937a-7d106a3a81be' => '1461',
            '439c60d6-8dd3-4e17-bbf4-eda26cfa617c' => '1676',
        ];

        foreach ($tmp as $id => $assmnt_id) {
            \App\Models\Product::query()
                ->where('id', $id)
                ->update(['geniemd_protocol_id' => $assmnt_id, 'telehealth_enabled' => 1]);
        }

        echo 'Set Product Images'.PHP_EOL;
        $items = DrugStyle::query()
            ->whereNotNull('checkout_url')
            ->where('checkout_url', '<>', '')
            ->get();

        foreach ($items as $item) {
            Product::query()
                ->where('drug_ids', 'LIKE', '%'.$item->id.'%')
                ->whereNull('checkout_url')
                ->update(['checkout_url' => $item->checkout_url]);
        }

        //echo 'Fix media urls!'.PHP_EOL;
        //\Artisan::call('fix_media_url');

        echo 'Done!'.PHP_EOL;
    }

    private function map($table) {
		$map = [
			'allergies' => [
				'table' => 'allergies',
				'fields' => [
					'_id' => 'id',
					'name' => 'name',
					'desc' => 'description',
					'date_created' => 'created_at',
				],
			],
			'drug_v1' => [
				'table' => 'drugs',
				'fields' => [
					'_id' => 'id',
					'active_ingredient' => 'active_ingredient',
					'brand_name' => 'brand_name',
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
					'description' => 'description',
					'gcn' => 'gcn',
					'group_id' => 'group_id',
					'image_url' => 'image_url',
					'is_active' => 'is_active',
					'labeler_name' => 'labeler_name',
                    'medication_type' => 'medication_type',
					'name' => 'name',
					'ndc' => 'ndc',
					'pack_form' => 'pack_form',
					'pack_size_s' => 'pack_size',
					'quantity' => 'quantity',
					'route' => 'route',
					'strength' => 'strength',
					'type' => 'type',
				],
			],
			'drug_style' => [
				'table' => 'drug_styles',
				'fields' => [
					'account_created_url' => 'account_created_url',
					'checkout_url' => 'checkout_url',
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
					'get_started_url' => 'get_started_url',
					'_id' => 'id'
				],
			],
			'medical_conditions' => [
				'table' => 'medical_conditions',
				'fields' => [
					'date_created' => 'created_at',
					'desc' => 'description',
					'_id' => 'id',
					'name' => 'name',
				],
			],
//			'medication' => [
//				'table' => 'medications',
//				'fields' => [
//					'date_created' => 'created_at',
//                    'date_modified' => 'updated_at',
//					'_id' => 'id',
//					'name' => 'name',
//					'patient_id' => 'patient_id',
//				],
//			],
//			'patient' => [
//				'table' => 'patients',
//				'fields' => [
//					'alternate_phone' => 'alternate_phone',
//					'date_created' => 'created_at',
//					'date_modified' => 'updated_at',
//					'date_of_birth' => 'date_of_birth',
//					'email_address' => 'email_address',
//					'first_name' => 'first_name',
//					'gender' => 'gender',
//					'group_id' => 'group_id',
//					'_id' => 'id',
//					'last_name' => 'last_name',
//					'patient_pointer' => 'patient_pointer',
//					'primary_phone' => 'primary_phone',
//					'store_id' => 'store_id',
//                    'zip_code' => 'zip_code',
//				],
//			],
//            'patient_address' => [
//                'table' => 'addresses',
//                'fields' => [
//                    'address1' => 'primary_address',
//                    'address2' => 'secondary_address',
//                    'address_type' => 'type',
//                    'city' => 'city',
//                    'date_created' => 'created_at',
//                    'date_modified' => 'updated_at',
//                    'is_default' => 'is_primary',
//                    'patient_id' => 'user_id',
//                    'phone_number' => 'phone',
//                    'state_code' => 'state',
//                    'zip_code' => 'zip_code',
//                    'first_name' => 'first_name',
//                    'last_name' => 'last_name',
//                ],
//            ],
//			'patient_allergy_lookup' => [
//				'table' => 'patient_allergy_lookup',
//				'fields' => [
//					'allergy_id' => 'allergy_id',
//					'patient_id' => 'patient_id',
//				],
//			],
//			'patient_cc' => [
//				'table' => 'patient_cc',
//				'fields' => [
//					'billing_addr' => 'billing_addr',
//					'billing_id' => 'billing_id',
//					'billing_zip' => 'billing_zip',
//					'cc_expiry_date' => 'cc_expiry_date',
//					'cc_holder_name' => 'cc_holder_name',
//					'cc_last_four_digit' => 'cc_last_four_digit',
//					'cc_type' => 'cc_type',
//					'date_created' => 'created_at',
//					'date_modified' => 'updated_at',
//					'grx_acct_id' => 'grx_acct_id',
//					'grx_cc_id' => 'grx_cc_id',
//					'_id' => 'id',
//					'is_active' => 'is_active',
//					'is_default' => 'is_default',
//					'is_one_time' => 'is_one_time',
//					'patient_id' => 'patient_id',
//				],
//			],
			'patient_communication_preference' => [
				'table' => 'patient_communication_preferences',
				'fields' => [
					'email_order_status_updates' => 'email_order_status_updates',
					'email_prescription_available' => 'email_prescription_available',
					'email_prescription_renewals' => 'email_prescription_renewals',
					'_id' => 'id',
				],
			],
//			'patient_medicalcondition_lookup' => [
//				'table' => 'patient_medicalcondition_lookup',
//				'fields' => [
//					'medical_condition_id' => 'medical_condition_id',
//					'patient_id' => 'patient_id',
//				],
//			],
			'shipping_method' => [
				'table' => 'shipping_method',
				'fields' => [
					'extra_option' => 'extra_option',
					'grx_shipping_id' => 'grx_shipping_id',
					'_id' => 'id',
					'max_cost' => 'max_cost',
					'max_days' => 'max_days',
					'min_cost' => 'min_cost',
					'min_days' => 'min_days',
					'shipping_vendor' => 'shipping_vendor',
				],
			],
			'site' => [
				'table' => 'sites',
				'fields' => [
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
					'domain' => 'domain',
					'enabled' => 'enabled',
					'_id' => 'id',
					'name' => 'name',
					'tenant_id' => 'tenant_id',
					'faq_tag' => 'faq_tag',
					'date_published' => 'date_published',
					'terms_and_conditions' => 'terms_and_conditions',
				],
			],
			'site_style' => [
				'table' => 'site_styles',
				'fields' => [
					'button_text_hex' => 'button_text_hex',
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
					'headline_hex' => 'headline_hex',
					'_id' => 'id',
					'text_hex' => 'text_hex',
					'text_link_hex' => 'text_link_hex',
				],
			],
			'tenant' => [
				'table' => 'tenants',
				'fields' => [
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
					'enabled' => 'enabled',
					'_id' => 'id',
					'name' => 'name',
				],
			],
			'ui_blocks' => [
				'table' => 'ui_blocks',
				'fields' => [
					'attributes' => 'attributes',
					'block_group_id' => 'block_group_id',
					'_id' => 'id',
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
					'order' => 'order',
					'status' => 'status',
				],
			],
			'product' => [
				'table' => 'products',
				'fields' => [
					'_id' => 'id',
					'tenant_id' => 'tenant_id',
					'name' => 'name',
					'display_name' => 'display_name',
					'labeler_name' => 'labeler_name',
					'description' => 'description',
					'custom_pack_size' => 'custom_pack_size',
					'custom_strength' => 'custom_strength',
					'days_supply_info' => 'days_supply_info',
					'drug_ids' => 'drug_ids',
					'instructions' => 'instructions',
					'last_updated_by_tenant' => 'last_updated_by_tenant',
					'last_updated_by_tenant_at' => 'last_updated_by_tenant_at',
					'prescription_information' => 'prescription_information',
					'price' => 'price',
					'shipping_method_ids' => 'shipping_method_ids',
					'type' => 'type',
					'date_created' => 'created_at',
					'date_modified' => 'updated_at',
				],
			],
			'site_product_mapping' => [
				'table' => 'site_product_mapping',
				'fields' => [
					'product_id' => 'product_id',
					'site_id' => 'site_id',
					'days_supplies' => 'days_supplies',
					'sort_index' => 'sort_index',
				],
			],
            'tenant_to_shipping_method_lookup' => [
                'table' => 'tenant_shipping',
                'fields' => [
                    'tenant_id' => 'tenant_id',
                    'shipping_method_id' => 'shipping_method_id',
                ],
            ],
            'operator' => [
                'table' => 'users',
                'fields' => [
                    '_id' => 'id',
                    'email_address' => 'email',
                    'first_name' => 'first_name',
                    'last_name' => 'last_name',
                    'phone_number' => 'phone',
                    'role' => 'role',
                    'tenant_id' => 'tenant_id',
                    'zendesk_id' => 'zendesk_id',
                    'date_created' => 'created_at',
                ],
            ],
		];

		return isset($map[$table]) ? $map[$table] : null;
	}

	private function migratePatients()
    {
        $patients = $this->integration->pullPatients();

        $bar = $this->output->createProgressBar(count($patients));
        $bar->start();
        foreach ($patients as $data) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                if (isset($data['patient']['Id']) && $data['patient']['Id']) {
                    $patient = Patient::firstOrNew(['id' => $data['patient']['Id']]);
                } else {
                    $patient = Patient::firstOrNew(['id' => $data['patient']['id']]);
                }
                $patient->medvantx_id = isset($data['patient']['id']) ? $data['patient']['id'] : null;
                $patient->first_name = isset($data['patient']['firstName']) ? $data['patient']['firstName'] : null;
                $patient->last_name = isset($data['patient']['lastName']) ? $data['patient']['lastName'] : null;
                $patient->primary_phone = isset($data['patient']['primaryPhone']) ? $data['patient']['primaryPhone'] : null;
                $patient->alternate_phone = isset($data['patient']['alternatePhone']) ? $data['patient']['alternatePhone'] : null;
                $patient->date_of_birth = isset($data['patient']['dateOfBirth']) ? $data['patient']['dateOfBirth'] : null;
                $patient->email_address = isset($data['patient']['emailAddress']) ? $data['patient']['emailAddress'] : null;
                $patient->gender = isset($data['patient']['gender']) ? $data['patient']['gender'] : null;
                $patient->zip_code = isset($data['patient']['zipCode']) ? $data['patient']['zipCode'] : null;
                $patient->save();

                $user = User::find($patient->id);
                if (!$user) {
                    $u_data = [
                        'id' => $patient->id,
                        'first_name' => $patient->first_name,
                        'last_name' => $patient->last_name,
                        'email' => $patient->email_address,
                        'role' => User::ROLE_CONSUMER,
                        'active' => 0,
                    ];
                    UserRepository::register($u_data);
                } else {
                    //FIX FOR NO CREATED DATE IN THE MDV RESPONSE
                    $patient->created_at = $user->created_at;
                    $patient->save();
                }

                if (isset($data['addresses'])) {
                    $patient->addresses()->delete();
                    foreach ($data['addresses'] as $item) {
                        if (isset($item['Id']) && $item['Id'] && is_numeric($item['Id'])) {
                            $address = Address::firstOrNew(['id' => $item['Id']]);
                        } else {
                            $address = new Address();
                        }
                        $address->first_name = isset($item['firstName']) ? $item['firstName'] : null;
                        $address->last_name = isset($item['lastName']) ? $item['lastName'] : null;
                        $address->type = isset($item['addressType']) ? strtolower(str_replace('_ADDRESS', '', $item['addressType'])) : null;
                        $address->primary_address = isset($item['address1']) ? $item['address1'] : null;
                        $address->secondary_address = isset($item['address2']) ? $item['address2'] : null;
                        $address->city = isset($item['city']) ? $item['city'] : null;
                        $address->state = isset($item['stateCode']) ? $item['stateCode'] : null;
                        $address->zip_code = isset($item['zipCode']) ? $item['zipCode'] : null;
                        $address->user_id = $patient->id;
                        $address->save();
                    }
                }

                if (isset($data['creditCards'])) {
                    foreach ($data['creditCards'] as $item) {
                        if (isset($item['Id']) && $item['Id']) {
                            $cc = PatientCC::firstOrNew(['id' => $item['Id']]);
                        } else {
                            $cc = PatientCC::firstOrNew(['id' => $item['id']]);
                        }
                        $cc->patient_id = $patient->id;
                        $cc->cc_last_four_digit = isset($item['lastFourDigit']) ? $item['lastFourDigit'] : null;
                        $cc->cc_type = isset($item['cardType']) ? $item['cardType'] : null;
                        $cc->cc_expiry_date = isset($item['expiryDate']) ? $item['expiryDate'] : null;
                        $cc->billing_id = isset($item['billingId']) ? $item['billingId'] : null;
                        $cc->billing_addr = isset($item['billingAddress']) ? $item['billingAddress'] : null;
                        $cc->billing_zip = isset($item['billingZip']) ? $item['billingZip'] : null;
                        $cc->cc_holder_name = isset($item['cardHolderName']) ? $item['cardHolderName'] : null;
                        $cc->is_active = isset($item['isActive']) ? (int) $item['isActive'] : 0;
                        $cc->is_one_time = isset($item['isOneTime']) ? (int) $item['isOneTime'] : 0;
                        $cc->save();
                    }
                }

                if (isset($data['allergies'])) {
                    foreach ($data['allergies'] as $item) {
                        $allergy = Allergy::firstOrNew(['name' => $item['name']]);
                        $allergy->description = isset($item['desc']) ? $item['desc'] : $allergy->description;
                        $allergy->save();

                        $patient->allergies()->sync([$allergy->id], false);
                    }
                }

                if (isset($data['medicalConditions'])) {
                    foreach ($data['medicalConditions'] as $item) {
                        $mc = MedicalCondition::firstOrNew(['name' => $item['name']]);
                        $mc->description = isset($item['desc']) ? $item['desc'] : $mc->description;
                        $mc->save();

                        $patient->medicalconditions()->sync([$mc->id], false);
                    }
                }

                if (isset($data['medications'])) {
                    foreach ($data['medications'] as $item) {
                        if (isset($item['Id']) && $item['Id']) {
                            $med = Medication::firstOrNew(['id' => $item['Id']]);
                        } else {
                            $med = Medication::firstOrNew(['id' => $item['id']]);
                        }
                        $med->patient_id = $patient->id;
                        $med->name = $item['name'];
                        $med->save();
                    }
                }

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                echo $e->getMessage() . PHP_EOL;
            }

            $bar->advance();
        }
        $bar->finish();
        echo PHP_EOL;
    }

	private function migratePrescriptions($patient_id, $mdv_id = null)
    {
        $prescriptions = $this->integration->pullPrescriptions($mdv_id);

        if ($prescriptions) {
            foreach ($prescriptions as $prescription) {
                $item = Prescription::firstOrNew(['medvantx_id' => $prescription['id']]);
                $item->id = $prescription['id'];
                $item->medvantx_id = $prescription['id'];
                $item->patient_id = $prescription['patientId'];
                $item->doctor_npi = $prescription['doctorNpi'];
                $item->dose = $prescription['dose'];
                $item->instructions = $prescription['instructions'];
                $item->ndc = $prescription['ndc'];
                $item->quantity_written = $prescription['quantityWritten'];
                $item->quantity_remaining = $prescription['quantityRemaining'];
                $item->refills = $prescription['refills'] ? (int) $prescription['refills'] : 0;
                $item->date_expires = $prescription['dateExpires'] ? $prescription['dateExpires'] : null;
                $item->available_to_refill = isset($prescription['prescriptionAvailableToRefill']) ? $prescription['prescriptionAvailableToRefill'] : null;
                $item->days_supply = isset($prescription['daysSupply']) ? $prescription['daysSupply'] : null;
                $item->created_at = isset($prescription['dateCreated']) ? $prescription['dateCreated'] : $item->created_at;
                $item->save();
            }
        }
    }

    private function migrateOrders($patient_id, $mdv_id = null)
    {
        $orders = $this->integration->pullOrders($mdv_id);

        if ($orders) {
            foreach ($orders as $order) {
                $item = Order::firstOrNew(['medvantx_id' => $order['id']]);
                try {
                    DB::connection()->getPdo()->beginTransaction();

                    $product_id = isset($order['productId']) ? $order['productId'] : null;

                    $item->rx_type = Order::mapMdvTypes($order['orderType']);
                    $item->order_number = $item->order_number ? $item->order_number : Order::generateOrderNumber((bool)$item->rx_type);
                    $item->user_id = $patient_id;
                    $item->first_name = $order['shipToFirstName'];
                    $item->refill = $order['orderType'] == 'RX_REFILL' ? 1 : 0;
                    $item->rx_renew = $order['orderType'] == 'RX_RENEW' ? 1 : 0;
                    $item->medvantx_shipping_id = isset($order['shippingId']) ? $order['shippingId'] : null;
                    $item->order_amount = isset($order['shipAmount']) ? $order['shipAmount'] : null;
                    $item->shipping_amount = 0;
                    if ($product_id) {
                        $product = Product::find($product_id);
                        if ($product) {
                            $item->shipping_amount = $item->order_amount - $product->price;
                            $item->shipping_amount = $item->shipping_amount < 0 ? 0 : $item->shipping_amount;
                        }
                    }
                    $item->status = isset($order['orderState']) ? strtolower($order['orderState']) : null;
                    $prescription_id = isset($order['requestedRx']['rxId']) ? $order['requestedRx']['rxId'] : null;
                    if (!$prescription_id && isset($order['orderLine'][0]['rxId'])) {
                        $prescription_id = $order['orderLine'][0]['rxId'];
                    }
                    $item->prescription_id = $prescription_id;
                    $item->pharmacy_name = isset($order['pharmacy']['name']) ? $order['pharmacy']['name'] : null;
                    $item->pharmacy_address_1 = isset($order['pharmacy']['address']) ? $order['pharmacy']['address'] : null;
                    $item->pharmacy_city = isset($order['pharmacy']['city']) ? $order['pharmacy']['city'] : null;
                    $item->pharmacy_state = isset($order['pharmacy']['stateCode']) ? $order['pharmacy']['stateCode'] : null;
                    $item->pharmacy_zipcode = isset($order['pharmacy']['zipCode']) ? $order['pharmacy']['zipCode'] : null;
                    $item->pharmacy_phone = isset($order['pharmacy']['phoneNumber']) ? $order['pharmacy']['phoneNumber'] : null;
                    $item->created_at = isset($order['dateCreated']) ? $order['dateCreated'] : $item->created_at;

                    if (isset($order['shipToAddress'])) {
                        $address = Address::firstOrCreate([
                            'user_id' => $patient_id,
                            'primary_address' => $order['shipToAddress'],
                            'city' => $order['shipToCity'],
                            'state' => $order['shipToStateCode'],
                            'zip_code' => $order['shipToZipCode'],
                        ]);

                        $item->shipping_address_id = $address->id;
                    }

                    $item->save();

                    if ($item->line_items) {
                        $item->line_items()->delete();
                    }
                    if (isset($order['requestedDrugs'])) {
                        foreach ($order['requestedDrugs'] as $i => $requestedDrug) {
                            $line_item = new OrderLineItem();
                            $line_item->order_id = $item->id;
                            $line_item->line_number = $i + 1;
                            $line_item->product_id = $product_id;
                            $line_item->product_ndc = $requestedDrug['ndc'];
                            $line_item->product_display_name = isset($requestedDrug['productDisplayName']) ? $requestedDrug['productDisplayName'] : null;
                            $line_item->quantity = isset($requestedDrug['quantity']) ? $requestedDrug['quantity'] : 0;
                            $line_item->save();

                            if (isset($requestedDrug['rxId'])) {
                                $item->prescription_id = $requestedDrug['rxId'];
                                $item->save();
                            }
                        }
                    } elseif (isset($order['orderLine'])) {
                        foreach ($order['orderLine'] as $i => $line) {
                            $prescription = null;
                            if (isset($line['rxId'])) {
                                $prescription = Prescription::find($line['rxId']);

                                if ($prescription) {
                                    $line_item = new OrderLineItem();
                                    $line_item->order_id = $item->id;
                                    $line_item->line_number = $i + 1;
                                    $line_item->product_id = $product_id;
                                    $line_item->product_ndc = $prescription->ndc;
                                    $line_item->quantity = isset($line['qtyOrdered']) ? $line['qtyOrdered'] : 1;
                                    $line_item->save();
                                }
                            }
                        }
                    }

                    if ($item->payment) {
                        $item->payment->delete();
                    }
                    if (isset($order['orderTxn'])) {
                        $payment = new Payment();
                        $payment->order_id = $item->id;
                        $payment->cc_id = $order['orderTxn']['ccId'];
                        $payment->trans_amount = $order['orderTxn']['txnAmount'];
                        $payment->trans_number = $order['orderTxn']['txnNumber'];
                        $payment->save();
                    }

                    DB::connection()->getPdo()->commit();
                } catch (\Exception $e) {
                    DB::connection()->getPdo()->rollBack();
                    echo $e->getMessage() . PHP_EOL;
                }
            }
        }
    }

    private function migrateUsers($data) {
        $data['role'] = User::mapMdvRoles($data['role']);
        $data['phone'] = $data['phone'] ? $data['phone'] : null;
        $data['zendesk_id'] = $data['zendesk_id'] ? $data['zendesk_id'] : null;

        $user = User::getOneBy('email', $data['email']);

        if ($data['role'] && $data['role'] != User::ROLE_CONSUMER) {
            try {
                DB::connection()->getPdo()->beginTransaction();

                $data['active'] = 0;

                if (!$user) {
                    $user = UserRepository::register($data);

                    if (in_array($data['role'], [User::ROLE_PARTNER_ADMIN, User::ROLE_PARTNER_USER])) {
                        $data['id'] = $user->id;
                        Partner::create($data);
                    }
                }

                DB::connection()->getPdo()->commit();
            } catch (\Exception $e) {
                DB::connection()->getPdo()->rollBack();
                echo $e->getMessage().PHP_EOL;
            }
        }

        if ($user) {
            $user->created_at = $data['created_at'];
            $user->save();
        }
    }
}
