<select class="form-control" id="title" name="category" placeholder="Choose Category">
    <option value="6">Select a category</option>
    <?php
    include("./common/db.php");
    $result = $conn->conn->prepare("select * from category");
    $result->execute();
    $result1 = $result->fetchAll(PDO::FETCH_ASSOC);
    foreach ($result1 as $row) {
        echo "<option value=" . $row["id"] . ">" . ucFirst($row["categories"]) . "</option>";
    }

    ?>


</select>