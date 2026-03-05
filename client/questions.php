<div class="container">
    <div class="row">
        <div class="col-8">
            <h1 class="heading">Questions</h1>
            <?php
            include("./common/db.php");

            if (isset($_GET["category_id"])) {
                $cid = $_GET["category_id"];
                $questions = $conn->conn->prepare("select * from question where categoryId = $cid");
            } else if (isset($_GET["u_id"])) {
                $uid = $_GET["u_id"];
                $questions = $conn->conn->prepare("select * from question where userId = $uid");
            } else if (isset($_GET["latest"])) {
                $questions = $conn->conn->prepare("select * from question order by id desc");
            } else if (isset($_GET["search"])) {
                $search = $_GET["search"];
                $questions = $conn->conn->prepare("select * from question where qsTitle like '%$search%'");
            } else {
                $questions = $conn->conn->prepare("select * from question");
            }

            $questions->execute();
            $result = $questions->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $qs) {
                $qs_title = $qs["qsTitle"];
                $id = $qs["id"];
                ?>
                <div class="qsa">
                    <h5 class='questions-a'><a href='?qs_id=<?php echo $id ?>'><?php echo $qs_title ?></a></h5>
                    <?php if (isset($_GET["u_id"])) { ?>
                        <button type='button' class='btn btn-danger dlt-btn'><a
                                href="?delete=<?php echo $id ?>">Delete</a></button>
                    <?php } ?>
                </div>


            <?php } ?>

        </div>
        <div class="col-4">
            <h1 class="heading">Categories</h1>
            <?php
            $category = $conn->conn->prepare("select * from category");
            $category->execute();
            $result = $category->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $row) {
                $cat_title = ucFirst($row["categories"]);
                $id = $row["id"];
                echo "<div><h5 class='questions text-center'><a href='?category_id=$id'>$cat_title</a></h5></div>";
            }

            ?>
        </div>
    </div>

</div>