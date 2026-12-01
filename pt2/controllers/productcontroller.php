<?php
 
class ProductController extends Controller {
    private $model;
 
    public function __construct() {
        $this->model = $this->model("productmodel");
    }
 
    public function index() {
        $this->renderProducts();
    }

    public function edit($id = '') {
        $product = $id === '' ? false : $this->model->readById($id);
        if (!$product) {
            http_response_code(404);
            $this->renderProducts(['formError' => 'Product not found.']);
            return;
        }

        $this->renderProducts([
            'aproduct' => $product,
            'originalProductNum' => $product['fld_product_num'],
        ]);
    }

    public function save() {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return;
        }

        $data = $_POST;
        $originalProductNum = $data['original_product_num'] ?? '';
        try {
            if ($originalProductNum === '') {
                $this->model->create($data);
            } else {
                $this->model->update($data);
            }
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            http_response_code(409);
            $this->renderProducts([
                'formError' => 'That Product ID already exists. Choose a unique Product ID and try again.',
                'originalProductNum' => $originalProductNum,
                'aproduct' => [
                    'fld_product_num' => $data['product_num'],
                    'fld_product_name' => $data['product_name'],
                    'fld_product_price' => $data['product_price'],
                    'fld_product_brand' => $data['product_brand'],
                    'fld_product_warranty_period' => $data['warranty_period'] ?? '',
                    'fld_product_compatibility' => $data['compatibility'],
                    'fld_product_quantity' => $data['product_quantity'],
                    'fld_product_image' => $data['product_image'] ?? '',
                ],
            ]);
            return;
        }

        header('Location: ' . BASE_URL . 'productcontroller', true, 303);
    }

    public function update() {
        $this->save();
    }

    public function delete($id = '') {
        if ($id === '') {
            http_response_code(404);
            $this->renderProducts(['formError' => 'Product not found.']);
            return;
        }

        $this->model->delete($id);
        header('Location: ' . BASE_URL . 'productcontroller', true, 303);
    }

    private function renderProducts($data = []) {
        $data['products'] = $this->model->readAll();
        $this->view('products', $data);
    }
}
 
?>
