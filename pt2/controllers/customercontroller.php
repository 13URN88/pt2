<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    public function index() {
        $this->renderCustomers();
    }

    public function edit($id = '') {
        $customer = $id === '' ? false : $this->model->readById($id);
        if (!$customer) {
            http_response_code(404);
            $this->renderCustomers(['formError' => 'Customer not found.']);
            return;
        }

        $this->renderCustomers([
            'acustomer' => $customer,
            'originalCustomerNum' => $customer['fld_customer_num'],
        ]);
    }

    public function save() {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return;
        }

        $data = $_POST;
        $originalCustomerNum = $data['original_customer_num'] ?? '';
        try {
            if ($originalCustomerNum === '') {
                $this->model->create($data);
            } else {
                $this->model->update($data);
            }
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            http_response_code(409);
            $this->renderCustomers([
                'formError' => 'That Customer ID already exists. Choose a unique Customer ID and try again.',
                'originalCustomerNum' => $originalCustomerNum,
                'acustomer' => [
                    'fld_customer_num' => $data['customer_num'],
                    'fld_customer_name' => $data['customer_name'],
                    'fld_customer_gender' => $data['customer_gender'],
                    'fld_customer_phone' => $data['customer_phone'],
                    'fld_customer_register_date' => $data['register_date'],
                ],
            ]);
            return;
        }

        header('Location: ' . BASE_URL . 'customercontroller', true, 303);
    }

    public function update() {
        $this->save();
    }

    public function delete($id = '') {
        if ($id === '') {
            http_response_code(404);
            $this->renderCustomers(['formError' => 'Customer not found.']);
            return;
        }

        $this->model->delete($id);
        header('Location: ' . BASE_URL . 'customercontroller', true, 303);
    }

    private function renderCustomers($data = []) {
        $data['customers'] = $this->model->readAll();
        $this->view('customers', $data);
    }
}

?>