<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #121212; color: #e0e0e0; height: 100vh; display: flex; align-items: center; }
        .checkout-card { background-color: #1e1e1e; border: 1px solid #333; border-radius: 15px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .form-control { background-color: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus { background-color: #2c2c2c; color: #fff; border-color: #3f51b5; box-shadow: none; }
        .btn-pay { background-color: #3f51b5; border: none; font-weight: bold; }
        .btn-pay:hover { background-color: #303f9f; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="checkout-card">
                    <div class="text-center mb-4">
                        <h3 class="text-white">Güvenli Ödeme</h3>
                        <p class="text-muted small">Kart bilgilerinizi girerek ödemeyi tamamlayın.</p>
                    </div>
                    <form id="payment-form">
                        <div class="mb-3">
                            <label class="form-label">Kart Üzerindeki İsim</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kart Numarası</label>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="0000 0000 0000 0000" required>
                                <span class="input-group-text bg-dark border-secondary"><i class="fa fa-credit-card text-muted"></i></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Son Kullanma</label>
                                <input type="text" class="form-control" placeholder="MM/YY" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">CVV</label>
                                <input type="text" class="form-control" placeholder="123" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-pay btn-lg">Ödemeyi Yap</button>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <img src="https://via.placeholder.com/150x30/1e1e1e/888888?text=Visa+MasterCard+Troy" alt="Payments">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Ödeme başarıyla tamamlandı! (Mock)');
        });
    </script>
</body>
</html>
