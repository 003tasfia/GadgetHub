<?php
class userModel{
    function validateform($name, $area, $category, $price, $stock, $brand, $warranty){
        $nameErr = $areaErr = $categoryErr =$priceErr = $stockErr = $brandErr = $warrantyErr = "";

        $name = trim($name);
        $area = trim($area);
        $category = trim($category);
        $price = trim($price);
        $stock = trim($stock);
        $brand = trim($brand);
        $warranty = trim($warranty);

        if($name === ""){
            $nameErr = "Product name is required";
        }else{
            if(strlen($name)<10){
                $nameErr  = "Product name should contain atleast 10 characters";
            }
        }

        if($area === ""){
            $areaErr = "Product description is required";
        }else{
            if(strlen($area)<50){
                $areaErr  = "Product description should contain atleast 50 characters.";
            }
        }

        if($category === ""){
            $categoryErr = "Category is required";
        }else{
        if(!(strtolower($category) === "smartphone" || strtolower($category) === "laptop" || strtolower($category) === "wearables" || strtolower($category) === "audio" || strtolower($category) === "accessories")){
            $categoryErr = "Category must be in between Smartphone, Wearables, Laptop, Audio, Accessories";
        }
        }

        if($price === ""){
            $priceErr = "Price is required";
        }

        if($stock === ""){
            $stockErr = "Stock quantity is required";
        }else{
            if($stock < 0){
                $stockErr = "Quantity must be positive numbers";
            }
        }

        if($brand === ""){
            $brandErr = "Brand is required";
        }

        if($warranty === ""){
            $warrantyErr = "Warranty is required";
        }else{
            if($warranty < 0){
                $warrantyErr = "Warranty must be positive numbers";
            }
        }

        $nameValue = $name;
        $areaValue = $area;
        $categoryValue = $category;
        $priceValue = $price;
        $stockValue = $stock;
        $brandValue = $brand;
        $warrantyValue = $warranty;

        return [
            'errors' => ["nameErr" => $nameErr, "areaErr" => $areaErr, "categoryErr" => $categoryErr, "priceErr" => $priceErr, "stockErr" => $stockErr, "brandErr" => $brandErr, "warrantyErr" => $warrantyErr],
            'values' => ["nameValue" => $nameValue, "areaValue" => $areaValue, "categoryValue" => $categoryValue, "priceValue" => $priceValue, "stockValue" => $stockValue, "brandValue" => $brandValue, "warrantyValue" => $warrantyValue]
        ];
    }
}
?>
