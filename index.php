<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ArdCom</title>
    <link rel="icon" type="image/x-icon" href="images/sword.ico">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/cart.js"></script>
</head>

<body>
    <a href="index.php?page=cart" class="button" title="Go to cart">🛒</a>
    <a href="index.php?page=login" class="login" title="Go to account">👤</a>
    <style>
        .button{
            position: fixed;
            top: 20px;
            right: 20px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.9);
            border: none;
            box-shadow: 0 5px 5px rgba(0,0,0,0.25);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            z-index: 9999;
            text-decoration: none;
        }

        .button:focus{
            outline: 2px solid #000050;
        }

        .login{
            position: fixed;
            top: 20px;
            left: 20px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.9);
            border: none;
            box-shadow: 0 5px 5px rgba(0,0,0,0.25);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            z-index: 9999;
            text-decoration: none;
        }

        .login:focus{
            outline: 2px solid #000050;
        }
    </style>

    <div class="title">
        <h1>ArdCom</h1>
        <p>Your gateway to epic arduino components</p>
    </div>

    <div class="navbar">
        <div class="menu">
            <a class="home" href="index.php?page=home"><h2>Home</h2></a>
            <h2>|</h2>
            <a class="about" href="index.php?page=about"><h2>About</h2></a>
            <h2>|</h2>
            <a class="products" href="index.php?page=products"><h2>Products</h2></a>
            <h2>|</h2>
            <a class="contact" href="index.php?page=contacts"><h2>Contact</h2>
            </a>
        </div>
    </div>

    <div class="content">
        <?php
            $page = $_GET['page'] ?? 'home';

            switch ($page) {
                case 'home':
                    include 'pages/home.php';
                    break;
                case 'about':
                    include 'pages/about.php';
                    break;
                case 'products':
                    include 'pages/products.php';
                    break;
                case 'contacts':
                    include 'pages/contact.php';
                    break;
                case 'cart':
                    include 'pages/cart.php';
                    break;
                case 'login':
                    include 'pages/login.php';
                    break;
                default:
                    include 'pages/404.php';
            }
        ?>
    </div>
</body>

</html>