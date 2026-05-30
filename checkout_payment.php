<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Total amount from summary page
$total_amount = $_SESSION['total_amount'] ?? 0;

if ($total_amount == 0) {
    die("No amount to pay.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
</head>
<body>

<h2>Select Payment Method</h2>

<label>
    <input type="radio" name="pay" id="pay_upi"> Pay with UPI
</label><br>

<label>
    <input type="radio" name="pay" id="pay_card"> Pay with Card
</label><br><br>

<button id="payBtn">Pay Now</button>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById("payBtn").onclick = function () {

    if (!document.querySelector('input[name="pay"]:checked')) {
        alert("Please select payment method!");
        return;
    }

    fetch("create_order.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "amount=<?= $total_amount ?>"
    })
    .then(res => res.json())
    .then(data => {

        if (!data.success) {
            alert("Error creating order.");
            return;
        }

        var options = {
            "key": "rzp_test_RhcwCdsFHRkH5C",
            "amount": "<?= $total_amount * 100 ?>",
            "currency": "INR",
            "name": "Flower Shop",
            "description": "Order Payment",
            "order_id": data.order_id,

            "handler": function (response) {
                window.location = "payment_success.php?payment_id=" + response.razorpay_payment_id;
            },

            "theme": {
                "color": "#3399cc"
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    });
};
</script>

</body>
</html>
