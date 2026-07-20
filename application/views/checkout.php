<!DOCTYPE html>
<html>

<head>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

</head>

<body>

<form
action="<?=site_url('register/verify')?>"
method="POST"
name="paymentForm">

<input
type="hidden"
name="razorpay_payment_id"
id="razorpay_payment_id">

<input
type="hidden"
name="razorpay_order_id"
value="<?=$order_id;?>">

<input
type="hidden"
name="razorpay_signature"
id="razorpay_signature">

</form>

<script>

var options={

key:"<?=$key;?>",

amount:"<?=$amount;?>",

currency:"INR",

name:"Demo Payment",

description:"Interview Demo",

order_id:"<?=$order_id;?>",

prefill:{

name:"<?=$name;?>",

email:"<?=$email;?>",

contact:"<?=$mobile;?>"

},

handler:function(response){

document.getElementById('razorpay_payment_id').value=response.razorpay_payment_id;

document.getElementById('razorpay_signature').value=response.razorpay_signature;

document.paymentForm.submit();

}

};

var rzp=new Razorpay(options);

rzp.open();

</script>

</body>

</html>