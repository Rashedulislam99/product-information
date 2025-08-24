<?php

class Product {
    public $id;       
    public $name;     
    public $price;
    public $offer_price;


public function __construct($_id, $_name, $_price, $_offer_price)
{
    $this->id =$_id;
    $this->name =$_name;
    $this->price =$_price;
    $this->offer_price =$_offer_price;
}

 
public function save(){
    $data= "$this->id, $this->name, $this->price,$this->offer_price";
    if (filesize("product_Data.txt")>0) {
       $data =PHP_EOL.$data;
    }
    file_put_contents("product_Data.txt",$data,FILE_APPEND);
    return "Data  successfully save";
}

public static function showProduct(){
    $data = file("product_Data.txt", FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
    $html= "<table>";
    $html.="<tr>  <th>ID</th> <th>Name</th> <th>Price</th> <th>offer Ptice</th> <th>Action</th> </tr>";

    foreach ($data as $key =>$row){
        list($id, $name,$price, $offer_price)= explode(",", $row);
        $html.= "<tr> <td>{$id}</td> <td>{$name}</td> <td>{$price}</td> <td>{$offer_price}</td> <td>  <button> <a href='index.php?EditId={$id}'>Edit</a></button>  <button> <a href='index.php?id={$id}'>Delete</a></button> </td> </tr>";
    }
    $html.="</table>";
    return $html;

}



public static function delete($_id)  {
    $data = file("product_Data.txt");
    $product ="";
    foreach ($data as $key =>$value){
        list($id)= explode(",", $value);
        if($id !=$_id){
            $product.= $value;
        }
    }
  file_put_contents("product_Data.txt", $product);
  return true;
}


public function update(){
    $data = file("product_Data.txt");
    $product="";
    foreach ($data as $key=>$value){
    list($id)= explode(",", $value);
    if($this->id == $id){
        $product.= $this->id.",".$this->name.",".$this->price.",".$this->offer_price;
    }else{
        $product.= $value;
    }
}

file_put_contents("product_Data.txt", $product);
return true;

}


public static function search($_id){
    $data = file("product_Data.txt");
    foreach ($data as $key=>$value){
        list ($id, $name, $price, $offer_price)=explode(",", $value);
        if($id == $_id){
            $product = ["id"=>$id, "name"=>$name, "price"=>$price, "offer_price"=>$offer_price ];
            break;
        }
    }
    return $product;
}




}

//  $product= new Product(1, "Potato", "15","10"); 
//  $product= new Product(1, "Banana", "10","9"); 


//  echo $product-> save();





// echo Product::showProduct();

//  echo Product::delete(4);


// $product =new  Product(5,"water","20","18");
//  $product->update();


// print_r (Product::search(5));
 





?>











