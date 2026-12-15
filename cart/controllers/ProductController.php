<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class ProductController extends Controller
{
    public function index(): void
    {
        $products = (new Product())->all();
        $this->render('product/index', ['products' => $products]);
    }
}
