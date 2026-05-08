<?php include "../server/databaseconn.php"; 
include "../language.php";

if(isset($_POST['order_id'])){
    $order_id = $_POST['order_id'];
    mysqli_query($conn, "UPDATE orders SET payment_status='paid' WHERE order_id='$order_id'");
    exit; 
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>ADMIN</title>
    <link rel="shortcut icon" href="./img/admin.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">

    <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

  </style>
</head>

<body style="background-color: #fdf6f0;">
    <div style="margin-left: 90%; margin-top: 20px;">
        <a href="dashboard.php" style="
            font-size: 20px;
            text-decoration: none;
            color: #333;
            background: #f0f0f0;
            padding: 5px 9px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
            &#8592; <?php echo $lang['go-back']; ?>
         </a>
    </div>

    <!-- Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <?php echo $lang['confirm-order']; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="confirmYes"><?php echo $lang['yes']; ?></button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo $lang['cancel']; ?></button>
      </div>
    </div>
  </div>
</div>


    <div class="container mt-0">
    <form method="GET" class="d-flex justify-content-start mb-3">
        <label for="status" class="me-2 fw-bold"><?php echo $lang['filter-order']; ?></label>
        <select name="status" id="status" class="form-select w-auto me-2">
            <option value=""><?php echo $lang['all']; ?></option>
            <option value="paid" <?php if(isset($_GET['status']) && $_GET['status']=='paid') echo 'selected'; ?>><?php echo $lang['paid']; ?></option>
            <option value="pending" <?php if(isset($_GET['status']) && $_GET['status']=='pending') echo 'selected'; ?>><?php echo $lang['pending']; ?></option>
        </select>
        <button type="submit" class="btn btn-primary"><?php echo $lang['filter']; ?></button>
    </form>
</div>

<!-- Orders Table -->
  <div class="table-responsive" style="margin-top: 20px;">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-success">
    <tr>
        <th> <?php echo $lang['cust-name']; ?> </th>
        <th> <?php echo $lang['phone']; ?> </th>
        <th> <?php echo $lang['ship-address']; ?> </th>
        <th> <?php echo $lang['products-ordered']; ?> </th>
        <th> <?php echo $lang['total-amount']; ?> </th>
        <th> <?php echo $lang['paymethod']; ?> </th>       
        <th> <?php echo $lang['payment-status']; ?> </th>
        <th> <?php echo $lang['expected-delivery']; ?> </th>
    </tr>
    </thead>
    <tbody>

<?php 
        $status_filter = "";
        if(isset($_GET['status']) && ($_GET['status']=='paid' || $_GET['status']=='pending')) {
            $status_filter = " WHERE payment_status = '" . $_GET['status'] . "'";
        }

        $sql = "SELECT 
                o.order_id,
                o.customer_name,
                o.phone,
                o.shipping_address,
                o.total_amount,
                o.payment_method,
                o.payment_status,
                o.created_at,
                GROUP_CONCAT(CONCAT(oi.product_name, ' (', oi.quantity, ')') SEPARATOR '<br>') AS products
                FROM orders o
                LEFT JOIN order_items oi ON o.order_id = oi.order_id $status_filter GROUP BY o.order_id";

        $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
      $created_at = $row['created_at']; 
      $expected_delivery = date('Y-m-d', strtotime($created_at . ' +30 days'));
        echo "<tr>
                <td> {$row['customer_name']} </td>
                <td> {$row['phone']} </td>
                <td> {$row['shipping_address']} </td>
                <td> {$row['products']} </td>
                <td> {$row['total_amount']} </td>
                <td> {$row['payment_method']} </td>
                <td>"; 
                    if($row['payment_status']=='paid'){
                    echo "<span class='btn btn-success'>Paid</span>";
                    } 
                    else {
                    echo "<span class='btn btn-danger pending-status' data-id='".$row['order_id']."'>Pending</span>";
                    }
                     echo 
                "</td>
                <td> {$expected_delivery} </td>
        </tr>";
    }
?>
</tbody>
</table>
  </div>

<script src="./js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   var orderIdToUpdate;
      $('.pending-status').click(function(){
      orderIdToUpdate = $(this).data('id');
      $('#confirmModal').modal('show');
      });

      $('#confirmYes').click(function(){
      $.ajax({
        url: 'orders.php',
        type: 'POST',
        data: {order_id: orderIdToUpdate},
        success: function(){
            $('span.pending-status[data-id="'+orderIdToUpdate+'"]')
                .removeClass('btn-danger pending-status')
                .addClass('btn-success')
                .text('Paid');
            $('#confirmModal').modal('hide');
        }
      });
     });

</script>

</body>
</html>
