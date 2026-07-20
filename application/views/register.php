<!DOCTYPE html>

<html>

<head>

<title>Razorpay Payment</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">

<h3>Registration</h3>

</div>

<div class="card-body">

<form action="<?=site_url('register/pay')?>"

method="post">

<div class="mb-3">

<label>Name</label>

<input

type="text"

name="name"

class="form-control"

required>

</div>

<div class="mb-3">

<label>Email</label>

<input

type="email"

name="email"

class="form-control"

required>

</div>

<div class="mb-3">

<label>Mobile</label>

<input

type="text"

name="mobile"

class="form-control"

required>

</div>

<div class="mb-3">

<label>Amount</label>

<input

type="number"

name="amount"

class="form-control"

value="10"

required>

</div>

<button class="btn btn-primary">

Pay Now

</button>

</form>

</div>

</div>

</div>

</body>

</html>