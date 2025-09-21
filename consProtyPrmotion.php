<?php 
class Product {
    public function __construct(
        public string $name,       // Public property
        protected float $price,    // Protected property
        private bool $inStock      // Private property
    ) {}

    public function getPrice(): float {
        return $this->price;
    }
}
$product = new Product("Laptop", 1200.50, true);

echo $product->name;
?>