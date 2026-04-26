<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Settings</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Custom styles */
    .bg-image {
      background-image: url(https://mdbcdn.b-cdn.net/img/Photos/Others/background3.webp);
    }
  </style>
</head>

<body>

  <section class="p-4 p-md-5 bg-image">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-5">
          <div class="card rounded-3">
            <div class="card-body p-4">
              <div class="text-center mb-4">
                <h3>Payment</h3>
              </div>
              <form action="">

                <div class="form-group">
                  <label for="cardNumbers">Card Numbers</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <img class="img-fluid" src="https://img.icons8.com/color/48/000000/mastercard-logo.png" />
                    </div>
                    <input type="text" id="cardNumber1" class="form-control form-control-lg mr-2"
                      placeholder="Enter Card Number 1" />
                    <img class="img-fluid" src="https://img.icons8.com/color/48/000000/visa.png" />
                    <input type="text" id="cardNumber2" class="form-control form-control-lg ml-2"
                      placeholder="Enter Card Number 2" />
                  </div>
                </div>

                <div class="form-group">
                  <label for="cardholderName">Cardholder's Name</label>
                  <input type="text" id="cardholderName" class="form-control form-control-lg" value="Anna Doe" />
                </div>

                <button class="btn btn-success btn-lg btn-block">Add card</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
