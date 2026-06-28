<body>
    <link rel="stylesheet" href="../assets/css/view.css">
    <div class="view-box">
        <h2>Hi Yar</h2>
         <hr>
   
    <div class="val">
    <table class="styled-table">
    <thead class="head-tab">
        <tr><th>ID</th>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>ROLE</th>
        </tr>
    </thead>
    <tbody>
    <?php
    session_start();
    include('../includes/db.php');


    $sql = "SELECT * FROM users";
    $result = mysqli_query($con,$sql);
    while($row=mysqli_fetch_array($result)){
        $id = $row['id'];
        $name= $row["name"];
        $email=$row["email"];
        $role=$row["role"];
        echo"<br><tr>
        <th >$id</th>
        <td>$name</td>
        <td>$email</td>
        <td>$role</td>
        </tr>";
    }
    ?>
    </tbody>
    </table>
    </div>
</div>
</body>