<?php include('../../conection.php');

  $payment_id=$_POST['paymentId'];

  $queryDetails=mysqli_query($con,"SELECT * FROM meddolic_config_payment_details WHERE payment_id='$payment_id'");
  $valDetails=mysqli_fetch_assoc($queryDetails); ?>
  <div class="card card-default">
    <div class="card-header"> <?=$valDetails['paymentName']?> </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-12">
          <?=$valDetails['paymentAddress']?>
        </div>
        <div class="col-md-6">
          <?php if($valDetails['paymentImage']!="") { ?><img src="../<?=$valDetails['paymentImage']?>" class="img-responsive" width="178px" height="100%"><?php } ?>
        </div>
      </div>
    </div>
  </div>