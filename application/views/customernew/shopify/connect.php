<!DOCTYPE html>
<html>
<head>

    <title>Connect Shopify</title>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        body {
            background: #f6f7f9;
        }

        .shopify-connect-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shopify-card {
            width: 100%;
            max-width: 500px;
            background: #fff;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .shopify-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            background: #f0fdf4;
            color: #198754;
            font-size: 30px;
        }

        .shopify-card h3 {
            text-align: center;
            margin-bottom: 10px;
        }

        .shopify-description {
            text-align: center;
            color: #6c757d;
            margin-bottom: 30px;
        }

        .connect-btn {
            width: 100%;
            padding: 12px;
            font-weight: 600;
        }

    </style>

</head>

<body>

<div class="shopify-connect-wrapper">

    <div class="shopify-card">

	<?php if (!empty($error)): ?>

    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i>
        <?= html_escape($error); ?>
    </div>

<?php endif; ?>

        <div class="shopify-icon">
            <i class="fa-solid fa-link"></i>
        </div>

        <h3>Connect Shopify</h3>

        <p class="shopify-description">
            Connect your Shopify store to Printadors
            to publish your ready designs directly
            to your Shopify store.
        </p>

        <form method="get"
              action="<?= site_url('shopify/connect'); ?>">

            <div class="mb-3">

                <label class="form-label">
                    Shopify Store
                </label>

                <input
                    type="text"
                    name="shop"
                    class="form-control"
                    placeholder="your-store.myshopify.com"
                    required
                >

                <small class="text-muted">
                    Example: your-store.myshopify.com
                </small>

            </div>

            <button
                type="submit"
                class="btn btn-success connect-btn"
            >
                <i class="fa-solid fa-link"></i>
                Connect Shopify
            </button>

        </form>

    </div>

</div>

</body>
</html>