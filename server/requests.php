<?php
if((isset($_GET["delete"]))){
    include("./common/db.php");
    $u_id = $_SESSION["user"]["userId"];
    $delete = $conn->conn->prepare("delete from question where id = '$q_id'");
    $result = $delete->execute();

    $deleteAns = $conn->conn->prepare("delete from answer where question_id = '$q_id'");
    $resultAns = $deleteAns->execute();
    if($result == 1 && $resultAns== 1){
        echo  "qs deleted successfully";
        header("location:/PHPlearning/projects/discussion/?u_id=$u_id");
    }else{
        echo "qs not deleted";
    }

}else{
    include("../common/db.php");
}

if(isset($_POST["signup"])){
    $name= $_POST["name"];
    $email= $_POST["email"];
    $password= $_POST["password"];
    $city= $_POST["city"];


    //password hashing
    $hash =  password_hash($password,PASSWORD_DEFAULT);

    // echo "<br>";
    // echo password_hash($password,PASSWORD_BCRYPT,["cost"=>12]);
    

    $user = $conn->conn->prepare("insert into user (`name`,`email`,`password`,`city`) values ('$name','$email','$hash','$city')");
    $result = $user->execute();
    $userId = $conn->conn->lastInsertId();

    if($result) {
        
        session_start();
        $_SESSION['user'] = ["email"=>$email,"name"=>$name, "userId" => $userId];
        header("location:/PHPlearning/projects/discussion");
    } else{
        echo "Data not inserted";
    }


}else if(isset($_POST["login"])){
    
    // print_r($_POST);
    $email= $_POST["email"];
    $password= $_POST["password"];

    $users = $conn->conn->query("select * from user where email='$email'");
    $result = $users->fetchAll(PDO::FETCH_ASSOC);
    
    $result2 = password_verify($password,$result[0]["password"]);//password verifying

    if($result2){
  
        session_start();
        $_SESSION["user"] =["email"=>$email,"name"=>$result[0]["name"],"userId"=>$result[0]["id"]];
        header("location:/PHPlearning/projects/discussion");
        
    }

}else if(isset($_POST["ask"])){
    session_start();
    $title = $_POST["title"];
    $question = $_POST["description"];
    $categoryId = $_POST["category"];
    $userId = $_SESSION["user"]["userId"];

    $questionData = $conn->conn->prepare("insert into question(`qsTitle`,`questions`,`categoryId`,`userId`) values('$title','$question','$categoryId','$userId')");
    $result = $questionData->execute();

    
    if($result){
        echo "Question added successfully";
        header("location:/PHPlearning/projects/discussion");
    }else{
        echo "error->  Question not added ";
    }
}
else if((isset($_POST["answer"]))){
    session_start();
    $answer = $_POST["ans"];
    $userId = $_SESSION["user"]["userId"];
    $questionId = $_POST["question-id"];

    if($answer !== ""){
        $answer = $conn->conn->prepare("insert into answer(`answers`,`question_id`,`user_id`) values('$answer','$questionId','$userId')");
        $result = $answer->execute();

        if($result){
            echo "answer added Successfully";
            header("location:/PHPlearning/projects/discussion/?qs_id=$questionId");
        }else{
            echo "answer not added successfully";
        }

    }else{
        header("location:/PHPlearning/projects/discussion/?qs_id=$questionId");
    }


}

?>