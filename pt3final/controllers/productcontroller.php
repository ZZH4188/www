<?php

require_once __DIR__ . '/../core/image_upload.php';

class ProductController extends Controller {
    private $model;

    public function __construct() {

    requireLogin();

        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        // The constructor already requires login.

        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

   public function save()
{
    requireAdmin();

    $data = $_POST;

    try {

        $data['product_image'] =
            uploadProductImage(
                $_FILES['product_image'] ?? []
            ) ?? '';

    } catch (RuntimeException $e) {

        $this->flash(
            $e->getMessage(),
            'danger'
        );

        $this->index();

        return;
    }

    $this->model->create($data);

    $this->flash(
        'Product created successfully.',
        'success'
    );

    $this->index();
}

    public function edit($id) {
        requireAdmin();
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

public function update()
{
    requireAdmin();

    $data = $_POST;

    $originalId =
        $data['original_product_num'] ?? '';

    $oldProduct =
        $this->model->readById($originalId);

    if (!$oldProduct) {
        exit('Product not found.');
    }

    try {

        $newImage = uploadProductImage(
            $_FILES['product_image'] ?? []
        );

        $data['product_image'] =
            $newImage
            ?? $oldProduct['fld_product_image'];

    } catch (RuntimeException $e) {

        $this->flash(
            $e->getMessage(),
            'danger'
        );

        $this->index();

        return;
    }

    $this->model->update($data);

    $this->flash(
        'Product updated successfully.',
        'success'
    );

    $this->index();
}

    public function delete($id) {
        
    requireAdmin();
    
    $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }
        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}



?>