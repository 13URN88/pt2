<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $this->renderStaffs();
    }

    public function edit($id = '') {
        $staff = $id === '' ? false : $this->model->readById($id);
        if (!$staff) {
            http_response_code(404);
            $this->renderStaffs(['formError' => 'Staff not found.']);
            return;
        }

        $this->renderStaffs([
            'astaff' => $staff,
            'originalStaffNum' => $staff['fld_staff_num'],
        ]);
    }

    public function save() {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return;
        }

        $data = $_POST;
        $originalStaffNum = $data['original_staff_num'] ?? '';
        try {
            if ($originalStaffNum === '') {
                $this->model->create($data);
            } else {
                $this->model->update($data);
            }
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            http_response_code(409);
            $this->renderStaffs([
                'formError' => 'That Staff ID already exists. Choose a unique Staff ID and try again.',
                'originalStaffNum' => $originalStaffNum,
                'astaff' => [
                    'fld_staff_num' => $data['staff_num'],
                    'fld_staff_name' => $data['staff_name'],
                    'fld_staff_phone' => $data['staff_phone'],
                    'fld_staff_email' => $data['staff_email'],
                ],
            ]);
            return;
        }

        header('Location: ' . BASE_URL . 'staffcontroller', true, 303);
    }

    public function update() {
        $this->save();
    }

    public function delete($id = '') {
        if ($id === '') {
            http_response_code(404);
            $this->renderStaffs(['formError' => 'Staff not found.']);
            return;
        }

        $this->model->delete($id);
        header('Location: ' . BASE_URL . 'staffcontroller', true, 303);
    }

    private function renderStaffs($data = []) {
        $data['staffs'] = $this->model->readAll();
        $this->view('staffs', $data);
    }
}

?>
