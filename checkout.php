<?php
    require_once "config/Database.php";
    require_once "class/Product.php";
    require_once "class/Checkout.php";
    require_once "partials/header.php";

    $database = new Database();
    $db = $database->getConnection();

    $stmt = new Product($db);
    $products = $stmt->read()->fetchAll(PDO::FETCH_ASSOC);

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        if (isset($_POST["buy"])) {
            $product_name = $_POST["product_name"];
            $price = $_POST["price"];
            $qty = (int) $_POST["quantity"];

            if (!empty($qty) && $qty > 0) {
                $total = Checkout::calculate($qty, $price);
            } else {
                $error = "The quantity must be greater zero.";
            }
        }
    }
?>

    <div class="row">
        <?php foreach($products as $key => $product) : ?>
            <div class="col-3">
                <section class="card" style="max-width: 400px">
                    <img src="<?= $product["photo"] ?>" class="card-img-top" alt="..." style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h4 class="card-title"><?= $product["name"] ?></h4>
                        <p class="card-text"><?= $product["price"] ?></p>
                        <button type="button" class="btn-solid theme-primary" commandfor="invokerDialog<?= $key ?>" command="show-modal">
                            Select Product
                        </button>
                    </div>
                </section>

                <form action="" method="post">
                    <dialog class="dialog" id="invokerDialog<?= $key ?>">
                        <div class="dialog-header">
                            <h1 class="dialog-title">Checkout</h1>
                            <button type="button" class="btn-close" commandfor="invokerDialog<?= $key ?>" command="close" aria-label="Close"></button>
                        </div>
                        <div class="dialog-body">
                            <div class="row">
                                <div class="col-4">
                                    <img src="<?= $product["photo"] ?>" class="img-thumbnail" alt="<?= $product["name"] ?>">
                                </div>
                                <div class="col-8">
                                    <h3><?= $product["name"] ?></h3>
                                    <h4><?= $product["price"] ?></h4>
                                    <input type="text" name="product_name" value="<?= $product["name"] ?>" hidden>
                                    <input type="number" name="price" value="<?= $product["price"] ?>" hidden>
                                    <label for="fieldText" class="form-label">Quantity</label>
                                    <input type="number" class="form-control" id="fieldText" min="0" name="quantity" placeholder="">
                                </div>
                            </div>
                        </div>
                        
                        <div class="dialog-footer">
                            <button type="button" class="btn-solid theme-secondary" commandfor="invokerDialog" command="close">Close</button>
                            <button type="submit" name="buy" class="theme-primary btn-solid btn-styled">Buy</button>
                        </div>
                    </dialog>
                </form>
            </div>
        <?php endforeach ?>
    </div>

    <?php if (isset($_POST["buy"])) : ?>
        <?php if ($error == null) : ?>
            <div class="card">
                <div class="card-body">
                    <h1>Checkout Summary</h1>
                    <h3>Product name: <?= $product_name ?></h3>
                    <p>Price: <?= $price ?></p>
                    <p>Quantity: <?= $qty ?></p>
                    <h4>Total: <?= $total ?></h4>
                </div>
            </div>
        <?php else : ?>
            <p><?= $error ?></p>
        <?php endif ?>
    <?php endif ?>

<?php require_once "partials/footer.php"; ?>