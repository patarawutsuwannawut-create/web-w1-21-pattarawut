<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
        echo "<h1 style='color:blue'>งานที่ 1 ภัทรวุฒิ สุวรรนาวุธ BIT.2/4 เลขที่21</h1>";
    ?>

    <a href="while.php">While Loop</a>

    <form action="">
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="num" id="">
        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET["num"])){
            $num = $_GET["num"];

            echo "สูตรคูณแม่" . $num . "<br>";

            //.เริ่มต้น       สิ้นสุดใ  เพิ่มทีละ1
            for($i = 1; $i <= 12; $i++){
                echo $num . " x " . $i . " = " . $num * $i ."<br>";
            }
        }
    ?>
    
</body>
</html>