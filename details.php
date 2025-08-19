<?php include_once("./include/header.php");?>
<?php
if(isset($_GET['id'])){
	$url = "https://dummyjson.com/products/".$_GET['id'];

    $ch = curl_init();
	curl_setopt($ch,CURLOPT_URL,$url);
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

    $result = curl_exec($ch);
    $result = json_decode($result);
    curl_close($ch);
}else{
	header("location:index.php");
}
?>


<!-- content -->
<section class="py-5">
  <div class="container">
    <div class="row gx-5">
      <aside class="col-lg-6">
        <div class="border rounded-4 mb-3 d-flex justify-content-center">
          <a data-fslightbox="mygalley" class="rounded-4" target="_blank" data-type="image" href="https://mdbcdn.b-cdn.net/img/bootstrap-ecommerce/items/detail1/big.webp">
            <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit" src="<?php echo $result->images[0] ?>" alt="" />
          </a>
        </div>
        <!-- thumbs-wrap.// -->
        <!-- gallery-wrap .end// -->
      </aside>
      <main class="col-lg-6">
        <div class="ps-lg-3">
          <h4 class="title text-dark"><?php echo $result->title ?></h4>
          <div class="d-flex flex-row my-3">
            <div class="text-warning mb-1 me-2">
              <span class="ms-1">
                <?php echo $result->rating ?> (<?php echo count($result->reviews) ?> ratings)
              </span>
            </div>
            <span class="text-muted"><i class="fas fa-shopping-basket fa-sm mx-1"></i>154 orders</span>
            <span class="text-success ms-2">In stock</span>
          </div>

          <div class="mb-3">
            <span class="h5"><?php echo $result->price ?></span>
            <span class="text-muted">/per box</span>
          </div>

          <p><?php echo $result->description ?></p>

          <div class="row">
            <dt class="col-3">Category:</dt>
            <dd class="col-9"><?php echo $result->category ?></dd>

            <dt class="col-3">Discount Price</dt>
            <dd class="col-9">$ <?php echo $result->discountPercentage ?></dd>

            <dt class="col-3">Stocks</dt>
            <dd class="col-9"><?php echo $result->stock ?></dd>
          </div>

          <hr />

          
          <a href="#" class="btn btn-warning shadow-0"> Buy now </a>
          <a href="#" class="btn btn-primary shadow-0"> <i class="me-1 fa fa-shopping-basket"></i> Add to cart </a>
          <a href="#" class="btn btn-light border border-secondary py-2 icon-hover px-3"> <i class="me-1 fa fa-heart fa-lg"></i> Save </a>
        </div>
      </main>
    </div>
  </div>
</section>

<!-- Footer -->

<?php include_once("./include/footer.php");?>

