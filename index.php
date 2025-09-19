<html>
<head>
<style>
	body {
		background: #f9f9f9;
	}
	h1 {
		font-size: 3em;
		margin: 0px;
		color: maroon;
	}
	table {
		font-size: 2.5em;
		text-align: center;
		background: #fff;
	}
	table {
		border-collapse: collapse;
	}
	tr {
		border: 1px solid #333;
	}
	tr:hover {
		background: #f5f5f5;
	}
	td {
		padding: 0px 10px;
	}
	input {
		font-size: 0.75em;
		text-align: center;
		width:100%;
	}
</style>
</head>
<body>
<?php 

$i = 1;
$file = 'vocab_a1.txt';
$file_en_bn = 'vocab_a1_en_bn.txt';
$file_bn = 'vocab_a1_bn.txt';
$myfile = fopen($file, "r") or die("Unable to open file!");
$myfile_en_bn = fopen($file_en_bn, "r") or die("Unable to open file!");
$myfile_bn = fopen($file_bn, "r") or die("Unable to open file!");

$start = 1;
$end = substr_count(file_get_contents($file), "\n");
if(isset($_GET['start']) && isset($_GET['end'])) {
	if($_GET['start']!='' || $_GET['end']!= '') {
		$start = $_GET['start'];
		$end = $_GET['end'];
	}
}

?>	
	
<h1><center>Oxford 3000 A1</center></h1><hr/>
<table border="0" align="center">
	<tr>
		<form method="get">
		<th colspan="2"><input type="number" name="start" value="<?php echo $start; ?>" /></th>
		<th><input type="number" name="end" value="<?php echo $end; ?>" /></th>
		<th><input type="submit" value="&#10004;" /></th>
		</form>
	</tr>
<?php

while(!feof($myfile_en_bn)) {
	$word_en_bn = fgets($myfile_en_bn);
	$word = fgets($myfile);
	$word_bn = fgets($myfile_bn);
	if($word != '' && $i>= $start && $i<=$end ) {
		echo '<tr>';
		echo '<td>' . $i . '</td>';
		echo '<td>' . $word_en_bn . '</td>';
		echo '<td><audio controls><source src="speech/'. $word .'.mp3" type="audio/mpeg"></audio></td>';
		echo '<td><audio controls><source src="speech_bn/'. $word_bn .'.mp3" type="audio/mpeg"></audio></td>';
		echo '</tr>';
	}
	$i++;
}
fclose($myfile);
fclose($myfile_en_bn);
fclose($myfile_bn);
?>

</table>
<p><center>Developed by <b>Surajit Sarma</b></center></p>
</body>
</html>
