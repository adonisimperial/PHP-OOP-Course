<?php
    session_start();

    require_once "config/Database.php";
    require_once "class/Product.php";
    require_once "partials/header.php";

    $database = new Database();
    $db = $database->getConnection();

    // SQL Injection: URL Method
    //$item = $_GET['search'];
    //$stmt2 = $db->prepare("SELECT * from products WHERE name LIKE '%" . $item . "%'");
    //$stmt2->execute();
    //var_dump($stmt2);
    //http://oopclass.test/product.php?search=Laptop'; DROP TABLE users;    // for a string value input, put a single quote (') before the semicolon (;) to terminate the string before implementing the SQL injection.
    //http://oopclass.test/product.php?search=1; DROP TABLE users;    // for a numeric value input, just put a semicolon (;) after the number to terminate the statement then implement the SQL injection.
    $stmt = new Product($db);

    if (isset($_POST["btnSearch"])) {
        $item = $_POST["search"];
        $search = $stmt->search($item);
        // SQL Injection: Input Box Method (POST-based SQL Injection)
        // In the search field, input/type this -> Laptop'; DROP TABLE users; -> and click the search/submit button
        //var_dump($stmt2);
        $products = $search->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $products = $stmt->read()->fetchAll(PDO::FETCH_ASSOC);
    }

    if (isset($_POST["btnSave"])) {
        $stmt->name = $_POST["name"];
        $stmt->price = $_POST["price"];
        $stmt->photo = $_POST["photo"];

        if ($stmt->create()) {
            $_SESSION["success_msg"] = "Product saved successfully.";
        } else {
            $_SESSION["failed_msg"] = "Product failed to save. Please check your input";
        }

        header("Location: product.php");
        exit();
        //echo "<script>window.location.href = 'product.php';</script>";
    }

    //echo "<pre>";
    //var_dump($products);
    //echo "</pre>";
?>

    <h1>Product CRUD</h1>

    <?php if (isset($_SESSION["success_msg"])) : ?>
        <div class="card theme-success">
            <div class="card-body alert theme-success">
                <?= $_SESSION["success_msg"] ?>
            </div>
        </div>
        <?php unset($_SESSION["success_msg"]) ?>
    <?php endif ?>
    <?php if (isset($_SESSION["failed_msg"])) : ?>
        <div class="card theme-danger">
            <div class="card-body alert theme-danger">
                <?= $_SESSION["failed_msg"] ?>
            </div>
        </div>
        <?php unset($_SESSION["failed_msg"]) ?>
    <?php endif ?>

    <form action="" method="post">
        <label for="search" class="form-label mb-2">Search</label>
        <input type="text" class="form-control" id="search" name="search" placeholder="Search product">
        
        <button type="submit" name="btnSearch" class="btn">Search</button>
    </form>

    <button type="button" name="btnAdd" class="btn-solid" commandfor="invokerDialog" command="show-modal">
        New Product
    </button>

    <form action="" method="post">
        <dialog class="dialog" id="invokerDialog" aria-labelledby="invokerDialogLabel">
            <div class="dialog-header">
                <h1 class="dialog-title" id="invokerDialogLabel">Add Product</h1>
                <button type="button" class="btn-close" commandfor="invokerDialog" command="close" aria-label="Close"></button>
            </div>
            <div class="dialog-body">
                <p>
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter name of product">
                    <label for="price" class="form-label">Price</label>
                    <input type="text" class="form-control" id="price" name="price" placeholder="Enter the price of product">
                    <label for="photo" class="form-label">Photo</label>
                    <input type="text" class="form-control" id="photo" name="photo" placeholder="Enter photo link">
                </p>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn-solid theme-secondary" commandfor="invokerDialog" command="close">Cancel</button>
                <button type="submit" name="btnSave" class="theme-primary btn-solid btn-styled">Save</button>
            </div>
        </dialog>
    </form>
    
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Product</th>
                <th scope="col">Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $product) : ?>
                <tr>
                    <th scope="row"><?= $product["id"] ?></th>
                    <td><?= $product["name"] ?></td>
                    <td><?= $product["price"] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
</table>
    
<?php require_once "partials/footer.php"; ?>