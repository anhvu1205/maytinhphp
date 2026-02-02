<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Máy tính</title>
</head>
<body>
    <div class="container">
        <h1>Máy tính</h1>
        <?php
        $n1 = $n2 = $op = $res = $err = "";
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $n1 = $_POST['num1'];
            $n2 = $_POST['num2']; 
            $op = $_POST['operator'];
            if(!is_numeric($n1) || !is_numeric($n2)){
                $err = "Nhập số hợp lệ!";
            }
        else{switch($op){
                case '+':
                    $res = $n1 + $n2;
                    break;
                case '-':
                    $res = $n1 - $n2;
                    break;
                case '*':
                        $res = $n1 * $n2;
                        break;
                case '/':
                    if($n2 == 0){
                            $err ="Không chia được cho 0!";
                        }
                    else $res = $n1 / $n2;
                    break;
            }
        }
    }
    ?>
<form method = "POST">
<input type="text" name="num1" value="<?php echo $n1; ?>">
<select name="operator">
    <option value="+" <?php if($op == "+") echo "selected"; ?>>+</option>
    <option value="-" <?php if($op == "-") echo "selected"; ?>>-</option>
    <option value="*" <?php if($op == "*") echo "selected"; ?>>*</option>
    <option value="/" <?php if($op == "/") echo "selected"; ?>>/</option>
</select>
<input type="text" name="num2" value="<?php echo $n2; ?>">
<button type="submit">Tính</button>
</form>
<?php echo "<h2>Kết quả:$res</h2>"; ?>
<?php echo "<h2 style='color:red;'>$err</h2>"; ?>
</div>
</body>
</html>