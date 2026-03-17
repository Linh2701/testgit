<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<style type="text/css">
		body {
			font-family: arial;
		}
		form {
			width: 50%;
			height: 400px;
			margin: 0 auto;
			border: 1px solid;
			background-color: lightpink;
		}
		div {
			text-align: center;
		}
		header h1 {
			background-color: blue;
			color: white;
			text-align: center;
		}
		#left {
			width: 50%;
			float: left;
			height: 200px;
			line-height: 2;
		}
		#right {
			width: 50%;
			float: right;
			height: 200px;
			line-height: 2;
		}
		.btn {
			clear:both;
		}
		#xem{
	     display:block;
	     margin:20px auto;
       }
	</style>
</head>
<body>
		<?php
			if(isset($_POST['xem']))
			{
				$chuoi = $_POST['chuoi'];
				$Tugoc = $_POST['Tugoc'];
				$Tuthaythe = $_POST["Tuthaythe"];
				$kq = str_replace($Tugoc,$Tuthaythe,$chuoi);
			}
		?>
	<form name="kqht" method="POST" action="">
		<header><h1> Thay thế chuỗi</h1></header>
		<div id="left">
			<label for="chuoi">Điểm chuoi: </label><br>
			<label for="Tugoc">Điểm Tugoc: </label><br>
			<label for="Tuthaythe">Từ thay thế: </label><br>
			<label for="kq">Kết quả: </label><br>
		</div>
		<div id="right">
			<input type="text" name="chuoi" id="chuoi" value="<?php ECHO $_POST['chuoi']; ?>"><br>
			<input type="text" name="Tugoc" id="Tugoc" value="<?php ECHO $_POST['Tugoc']; ?>"><br>
			<input type="text" name="Tuthaythe" id ="Tuthaythe" value="<?php echo $_POST['Tuthaythe']; ?>"><br>
			<input type="text" name="kq" readonly value="<?php echo $kq; ?>"><br>
		</div>
		<div class="btn"><input type="submit" name="xem" id="xem" value="Thay thế"></div>
	</form>
</body>
</html>