<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts()
    {
        return $this->productRepository->getAllProducts();
    }

    public function createProduct(array $data)
    {
        $newProductId = $this->productRepository->create($data);

        return $this->productRepository->findById($newProductId);
    }

    public function getProductById(int $id)
    {
        return $this->productRepository->findById($id);
    }

    public function updateProduct(int $id, array $data)
    {
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id){
        return $this->productRepository->delete($id);
    }
}
