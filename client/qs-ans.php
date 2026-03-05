<div class="container">
    <div class="row">
        <div class="col-8">
            <h1 class="heading">Question</h1>


            <?php
            include("./common/db.php");
            $qs = $conn->conn->prepare("select * from question where id = '$id'");
            $qs->execute();
            $result = $qs->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $_qs) {
                $qs_title = $_qs["qsTitle"];
                $qs_description = $_qs["questions"];
                $qs_id = $_qs["id"];
                $cid = $_qs["categoryId"];
                echo "<h4 class='qs-ans-qs'>Question: $qs_title</h4>";
                echo "<p class='qs-ans-qs-p'>$qs_description</p>";
            }

            ?>
            <div class="ms-5">
                <h3 class="">Answers:</h3>
                <div class="ms-1">

                    <?php
                    $ans = $conn->conn->prepare("select * from answer where question_id = '$id'");
                    $ans->execute();
                    $result = $ans->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($result as $row) {
                        $answer = $row["answers"];
                        echo "<div class='answer-wrapper'>
                    <p class='mb-0'>$answer</p>
                    </div>";
                    }
                    ?>
                </div>
                <?php if (isset($_SESSION["user"])) { ?>

                    <form method="post" action="./server/requests.php">
                        <input type="hidden" name="question-id" value="<?php echo $qs_id ?>">
                        <textarea class="form-control mb-3" name="ans" id="ans" rows="5"
                            placeholder="Write your Answer"></textarea>
                        <button class="btn btn-primary ms-1 mb-3" name="answer">Answer</button>
                    </form>

                <?php } else { ?>
                    <div>
                        <h5>**Plese Login to Answer</h5>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="col-4">
            <?php
            $category = $conn->conn->prepare("select categories from category where id = $cid");
            $category->execute();
            $result = $category->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $row) {
                $ctg = ucFirst($row["categories"]);
                echo "<h1 class='heding text-center'>$ctg</h1>";
            }
            ?>

            <div>
                <div>

                    <?php
                    $questions = $conn->conn->prepare("select * from question where categoryId = $cid and id!=$qs_id");
                    $questions->execute();
                    $result = $questions->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($result as $qs) {
                        $qs_title = $qs["qsTitle"];
                        $id = $qs["id"];
                        echo "<div><h5 class='questions'><a href='?qs_id=$id'>$qs_title</a></h5></div>";
                    }

                    ?>

                </div>

            </div>
        </div>

    </div>