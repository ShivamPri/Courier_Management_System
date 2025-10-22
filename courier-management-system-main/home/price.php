<?php
session_start();
if(isset($_SESSION['uid'])){
    echo "";
    }else{
    header('location: ../index.php');
    }

?>
<?php
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing</title>
</head>
<body>
    <table width='30%' border="5px solid" style="margin-top:35px;margin-left:auto ;margin-right:auto ;font-weight:bold;border-spacing: 50px 50px;border-collapse: collapse;">
    <tr style="background-color: green;font-size:40px">
    <th>Weight in Kg</th><th>Price</th>
    </tr>
    <tr>
    <td>0-1</td><td>160</td>
    </tr>
    <tr>
    <td>1-2</td><td>390</td>
    </tr>
    <tr>
    <td>2-4</td><td>500</td>
    </tr>
    <tr>
    <td>4-5</td><td>600</td>
    </tr>
    <tr>
    <td>5-7</td><td>700</td>
    </tr>
    <tr>
    <td>7-above</td><td>1000</td>
    </tr>
    </table>
    <h3 align="center" style="margin-top:40px;"> As per your courier's weight pay the amount on:</h3>
    <div style="margin-left:45% ;margin-right:auto ;font-weight:bold;">
    <ol>
    <li>UPI: shivamsavaratkar@oksbi.com</li>
    <li>GPay: 8329558231</li>
    <li>PhonePay: 3565656555</li>
    </ol>
    </div>
</body>
</html>