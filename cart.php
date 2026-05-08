<?php
include "language.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; 
}
 
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}
 
$cart = $_SESSION['cart'];
$total = 0; 

if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div style="padding:15px; margin:10px 0; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px;">';
    echo $lang['order-success'];
    echo '</div>';
}


include "./server/databaseconn.php"; 
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); 
    exit();
}
$user_id = $_SESSION['user_id'];
$query = "SELECT email FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$email = $user['email'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Nestopia</title>
  <link rel="shortcut icon" href="./imgs/sofa.favicon.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<style>
     table {
            width: 70%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-remove {
            background-color: #dc3545;
            color: white;
        }
        .btn-remove:hover {
      background-color: #c82333;
        }
        .btn-clear {
            background: #238bc8ff;
            color: white;
            margin-top: 15px;
        }
        .btn-clear:hover {
      background-color: #499dceff;
        }
</style>

<body class="container py-5">
  <a href="products.php" style="
    top: 20px;
    left: 20px;
    font-size: 20px;
    text-decoration: none;
    color: #333;
    background: #f0f0f0;
    padding: 8px 12px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
">
    &#8592; <?php echo $lang['go-back']; ?>
</a>

    <!-- navbar -->
     <br> <br>
    <div class="nav">
        <nav class="navbar navbar-expand-lg me-0" style="background-color: rgb(243, 219, 190); width: 100%;">
             <div class="container-fluid justify-content-center">
                 <h2 class="logo mt-1 pe-4 fs-3"> <?php echo $lang['cart']; ?> </h2> 
                 <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
             </div>
         </nav>
    </div>

<?php if (empty($cart)): ?>
  <p style="font-size: 19px; padding-top:20px;"><?php echo $lang['empty']; ?></p>

<?php else: ?>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th><?php echo $lang['pname']; ?></th>
        <th><?php echo $lang['price']; ?></th>
        <th><?php echo $lang['qty']; ?></th>
        <th><?php echo $lang['subtotal']; ?></th>
        <th><?php echo $lang['action']; ?></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cart as $id => $item): 
         $price = preg_replace('/[^\d]/', '', $item['price']);
         $price = (float)$price;

         $subtotal = $price * $item['quantity'];
         $total += $subtotal;
      ?>
      <tr>
          <td><?php echo $item['name']; ?></td>
          <td>$<?php echo number_format($price); ?></td>
          <td><?php echo $item['quantity']; ?></td>
          <td>$<?php echo number_format($subtotal); ?></td>
          <td>
            <a href="cart.php?remove=<?php echo $id; ?>" class="btn btn-remove"><?php echo $lang['remove']; ?></a>
          </td>
      </tr>
      <?php endforeach; ?>

    </tbody>
  </table>

<h3><?php echo $lang['subtotal']; ?>: $<?php echo number_format($total); ?></h3>
<input type="hidden" id="cartTotal" value="<?php echo $total; ?>">


<a href="cart.php?clear=1" class="btn btn-clear"><?php echo $lang['clear']; ?></a> 
<?php endif; ?>
<br> <br>
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#checkoutModal"> <?php echo $lang['place-order']; ?> </button>

<!-- Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow-lg">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="checkoutModalLabel"><?php echo $lang['payment']; ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="order.php" method="POST"> 
          <div class="mb-3">
            <label class="form-label"><?php echo $lang['fullname']; ?></label>
            <input type="text" name="fullname" class="form-control"
            pattern="[A-Za-z\s]{3,50}" 
            title="<?php echo $lang['validate-name']; ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label"><?php echo $lang['email']; ?></label>
            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($email); ?>"
            oninvalid="this.setCustomValidity('<?php echo $lang['validate-email']; ?>')" 
              oninput="this.setCustomValidity('')">
          </div>
          <div class="mb-3">
            <label class="form-label"><?php echo $lang['phone']; ?></label>
            <input type="phone" name="phone" class="form-control" 
            pattern="[0-9]{11}" 
            title="<?php echo $lang['validate-phone']; ?>" 
            maxlength="11" required>
          </div>
          <div class="mb-3">
            <label class="form-label"><?php echo $lang['address']; ?></label>
            <input type="text" name="address" class="form-control" placeholder="123 Street, City, State"
            pattern="^[0-9]+\s+[A-Za-z\s]+,\s*[A-Za-z\s]+,\s*[A-Za-z\s]+$" 
            title="<?php echo $lang['validate-address']; ?>" required>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
            <label for="total" class="form-label"><?php echo $lang['total']; ?></label>
            <input type="text" class="form-control" name="total" id="totalAmount" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label for="paymentmethod" class="form-label"><?php echo $lang['paymethod']; ?></label>
              <select id="paymentmethod" class="form-select" name="paymentmethod" required>
                <option value="Cash"> <?php echo $lang['cash']; ?> </option>
                <option value="Credit Card"><?php echo $lang['credit']; ?> </option>
              </select>
            </div>
            
    <!-- Credit Card Details (hidden by default) -->
       <div id="card-fields" style="display:none;" class="col-12 mt-3">
        <div class="mb-3">
         <label for="cardNumber" class="form-label"><?php echo $lang['card-num']; ?></label>
         <input type="text" class="form-control" id="cardNumber" name="card_number" placeholder="**** **** **** ****"
            pattern="[0-9]{16}" 
            title="<?php echo $lang['validate-cardnum']; ?>" 
            maxlength="16" >
        </div>
       <div class="mb-3">
         <label for="expiryDate" class="form-label"><?php echo $lang['exp-date']; ?></label>
         <input type="text" class="form-control" id="expiryDate" name="expiry_date" placeholder="MM/YY"
         pattern="^(0[1-9]|1[0-2])\/[0-9]{2}$" 
         title="<?php echo $lang['validate-expirydate']; ?>" 
         maxlength="5" >
       </div>
       <div class="mb-3">
         <label for="cvv" class="form-label"><?php echo $lang['cvv']; ?></label>
         <input type="password" class="form-control" id="cvv" name="cvv" placeholder="***"
         pattern="[0-9]{3,4}" 
         title="<?php echo $lang['validate-cvv']; ?>" 
         maxlength="4" >
       </div>
      </div>
          </div>
          </div>
          <div class="text-center">
            <button type="submit" name="pay_now" class="btn btn-primary w-100"><?php echo $lang['pay-now']; ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
  let total = document.getElementById("cartTotal").value;
  document.getElementById("totalAmount").value = "$" + total;
});
</script>
<script>
  document.getElementById("paymentmethod").addEventListener("change", function() {
    const cardFields = document.getElementById("card-fields");
    const cardInputs = cardFields.querySelectorAll("input");
    if (this.value === "Credit Card") {
      cardFields.style.display = "block";
      cardInputs.forEach(input => input.setAttribute("required", "required"));
    } else {
      cardFields.style.display = "none";
      cardInputs.forEach(input => input.removeAttribute("required"));
    }
  });
</script>


</body>
</html>
