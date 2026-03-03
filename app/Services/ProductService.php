<?php

namespace App\Services;

use Illuminate\Support\Str;

class ProductService
{
    protected $filePath;

    public function __construct()
    {
        $this->filePath = storage_path('app/products.json');
        $this->ensureFileExists();
    }

    protected function ensureFileExists()
    {
        if (!file_exists($this->filePath)) {
            $directory = dirname($this->filePath);
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            file_put_contents($this->filePath, json_encode(['products' => []], JSON_PRETTY_PRINT));
        }
    }

    protected function readData()
    {
        $content = file_get_contents($this->filePath);
        $data = json_decode($content, true);
        
        if (json_last_error() !== JSON_ERROR_NONE || !isset($data['products'])) {
            return ['products' => []];
        }
        
        return $data;
    }

    protected function writeData($data)
    {
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function getAllProducts()
    {
        $data = $this->readData();
        $products = $data['products'];
        
        usort($products, function($a, $b) {
            return strtotime($b['datetime_submitted']) - strtotime($a['datetime_submitted']);
        });
        
        return $products;
    }

    public function addProduct($name, $quantity, $price)
    {
        $data = $this->readData();
        
        $product = [
            'id' => Str::uuid()->toString(),
            'product_name' => $name,
            'quantity' => (float) $quantity,
            'price' => (float) $price,
            'total_value' => (float) $quantity * (float) $price,
            'datetime_submitted' => date('Y-m-d H:i:s')
        ];
        
        $data['products'][] = $product;
        $this->writeData($data);
        
        return $product;
    }

    public function updateProduct($id, $name, $quantity, $price)
    {
        $data = $this->readData();
        
        foreach ($data['products'] as $key => $product) {
            if ($product['id'] === $id) {
                $data['products'][$key]['product_name'] = $name;
                $data['products'][$key]['quantity'] = (float) $quantity;
                $data['products'][$key]['price'] = (float) $price;
                $data['products'][$key]['total_value'] = (float) $quantity * (float) $price;
                
                $this->writeData($data);
                return $data['products'][$key];
            }
        }
        
        return null;
    }

    public function deleteProduct($id)
    {
        $data = $this->readData();
        
        foreach ($data['products'] as $key => $product) {
            if ($product['id'] === $id) {
                unset($data['products'][$key]);
                $data['products'] = array_values($data['products']);
                $this->writeData($data);
                return true;
            }
        }
        
        return false;
    }

    public function getTotalSum()
    {
        $products = $this->getAllProducts();
        $sum = 0;
        
        foreach ($products as $product) {
            $sum += $product['total_value'];
        }
        
        return $sum;
    }

    public function getProduct($id)
    {
        $data = $this->readData();
        
        foreach ($data['products'] as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }
        
        return null;
    }
}
