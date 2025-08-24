<?php
include_once("product_Table.php");

if( isset($_POST['btn_Name'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $offer_price = $_POST['offer_price'];

    $product = new Product($id, $name, $price,$offer_price);
    $save= $product->save();
    if ($save){
        echo $save;
        unset($_POST['id']);
        unset($_POST['name']);
        unset($_POST['price']);
        unset($_POST['offer_price']);
    }

}


// delete function

  if(isset($_GET['id'])){
    $id= $_GET['id'];
    Product::delete($id);
  }



  // Edit/serarch function
$search_Product=null;
  if(isset($_GET['EditId'])){
    $id= $_GET['EditId'];
    $search_Product =  Product::search($id);

    //  print_r( $search_Product);
  }


//  update function 

if(isset($_POST['btn_update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $offer_price = $_POST['offer_price'];
    
   $product= new Product($id,$name,$price, $offer_price);
    $update= $product->update();
    if($update){
      echo $update;
      unset($_POST['id']);
        unset($_POST['name']);
        unset($_POST['price']);
        unset($_POST['offer_price']);
     
    } 

 }









?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <style>
        body{
            display: flex;
            place-content: center;
            gap: 20px;
        }
        table,th,td{
            border-collapse: collapse;
            border: 1px solid black;
            padding: 10px;
        }

        tr:nth-child(even){
           background-color: lightgrey;
        }
     </style>
</head>
<body>
     <div>
            <h1>Product Table </h1>
             <a href="index.php">Product Table</a>
            <?php 
               echo  Product::showProduct(); 
            ?>
       </div>


         <?php 
          if( is_null($search_Product) ) {

         
        
        ?>

       <div>
         <h1> new product</h1>
            <form action="" method="POST">
            <label for="n">Id</label> <br>
            <input type="text" name="id" id="id"> <br> <br>
            <label for="n">Give Your Name</label> <br>
            <input type="text" name="name" id="name"> <br> <br>
            <label for="n">price</label> <br>
            <input type="text" name="price" id="price"> <br> <br>
            <label for="n"> Offer price</label>
            <input type="text" name="offer_price"id="offer_price" > <br><br>
    
            <input type="submit" name="btn_Name" >
            </form>
       </div>
        <?php 
        
         }else{

       
        
        ?>

       <div>
         <h1> Update Product</h1>
            <form action="" method="POST">
            <label for="n">Id</label> <br>
            <input type="text" name="id" id="id"  value="<?php echo $search_Product['id'] ?>"> <br> <br>
            <label for="n">Give Your Name</label> <br>
            <input type="text" name="name" id="name" value="<?php echo $search_Product['name'] ?>"  > <br> <br>
            <label for="n">price</label> <br>
            <input type="number" name="price" id="price" value="<?php echo $search_Product['price'] ?>"  > <br> <br>
            
            <label for="n">Offer price</label>
            <input type="number" name="offer_price" id="offer_price"value="<?php echo $search_Product['offer_price'] ?>"  > <br> <br> 
            <input type="submit" name="btn_update"  value="Update" >
            </form>
       </div>
  
        
    <?php }?>








</body>
</html>