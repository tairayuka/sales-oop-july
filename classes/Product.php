<?php

require_once "Datebase.php";

class Product extends Database
{
    // contains the logic of the app, CRUD

    #CREATE
    public function store($request)
    { //$request is equal to $_POST
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO products(`product_name`, `price`, `quantity`) VALUES('$product_name', '$price', '$quantity')";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error creating the product: ' . $this->conn->error);
        }
    }

    # READ (all)
    public function getALLProducts()
    {
        $sql = "SELECT * FROM products";

        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die('Error retrieving products: ' . $this->conn->error);
        }
    }

    # Read (specific)
    public function getProduct($id)
    {
        $sql = "SELECT * FROM products WHERE id = $id";

        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die('Error retrieving the product: ' . $this->conn->error);
        }
    }

    # UPDATE
    public function update($request)
    {
        $id = $request['id'];
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "UPDATE products
                SET product_name = '$product_name',
                    price = '$price',
                    quantity = '$quantity'
                WHERE id = $id";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error updating the product: ' . $this->conn->error);
        }
    }

    # DELETE
    public function delete($id)
    {
        $sql = "DELETE FROM products WHERE id = $id";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error deleting the product: ' . $this->conn->error);
        }
    }
}
?>