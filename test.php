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
		width:600px;
		font-size: 2em;
		text-align: center;
		background: #fff;
		border: 1px solid #333;
	}
	tr:hover {
		background: #f5f5f5;
	}
	input {
		font-size: 0.75em;
		text-align: center;
		width:100%;
	}
	input[type=text] {
		background: yellow;
		text-transform: capitalize;
	}
	input[type=submit] {
		width:100%;
	}
	#player {
		font-size: 3.5em;
	}
	#player audio {
		margin: 20px 0px;
	}
</style>
</head>
<body>
<?php
session_start();
$i = 1;
$j = 0;
$file = 'vocab_a1.txt';
$myfile = fopen($file, "r") or die("Unable to open file!");

$start = 1;
$end = substr_count(file_get_contents($file), "\n");
if(isset($_GET['start']) && isset($_GET['end'])) {
	if($_GET['start']!='' || $_GET['end']!= '') {
		$start = $_GET['start'];
		$end = $_GET['end'];
	}
}
?>
	
<h1><center>Oxford 3000 A1 :: Quiz</center></h1><hr/>

<?php
$words = [$end];
while(!feof($myfile)) {
	$word = fgets($myfile);
	if($word != '' && $i>= $start && $i<=$end ) {
		$words[$i] = $word;
		$j++;
	}
	$i++;
}
fclose($myfile);
if(!isset($_SESSION['count'])) {
		$_SESSION['count'] = 0;
}
//echo $j;
?>

<table align="center">
<tr>
		<form method="get">
		<th><input type="number" name="start" value="<?php echo $start; ?>" /></th>
		<th><input type="number" name="end" value="<?php echo $end; ?>" /></th>
		<th><input type="submit" value="&#10004;" /></th>
		</form>
</tr>
</table>
<table align="center" id="player">
<form method="get">
<tr>
	<td colspan="2">
		<input type="hidden" name="start" value="<?php echo $start; ?>" />
		<input type="hidden" name="end" value="<?php echo $end; ?>" />
		<?php 
		if(isset($_GET['typed']) && isset($_GET['word']) && isset($_GET['index'])) {
			if(sha1(strtolower($_GET['typed'])) == $_GET['word']) {
				$temp = (int)($_SESSION['count']) + 1;
				//echo $temp.'<br>';
				//echo $j.'<br>';
				echo 'Remaining : <b>' . $j- $temp .'</b>';
				$_SESSION['count'] = $temp;
				$_SESSION['index_'. $_GET['index']] = 'x';
				
				do {
					$index = rand($start,$end);
					if($j == $temp) {
						echo 						
						session_destroy();
						session_start();
						$_SESSION['msg'] = 'Congratulations! You have earned <u>' . $temp . '</u> Point(s)';
						header("Location:" . "test.php?start=".$start."&end=".$end);
						exit;
						break;
					}											
				} while (isset($_SESSION['index_'.$index]));
				
			} else {
				echo 'Try Again';
				$index = $_GET['index'];
			}
		}
		if(!isset($_GET['typed']) && !isset($_GET['word']) && !isset($_GET['index']))  {
			$index = rand($start,$end);
		}
		//echo '<p>'.$words[$index].'</p>'; 
		?>
		<input type="hidden" name="index" value="<?php echo $index; ?>" />
		<input type="hidden" name="word" value="<?php echo sha1(preg_replace('/\s+/', ' ', trim(strtolower($words[$index])))) ?>" />
	</td>
</tr>
<tr>
	<td colspan="2"><audio controls autoplay><source src="speech_without_spellings/<?php echo $words[$index] ?>.mp3" type="audio/mpeg"></audio></td>
</tr>
<tr>
	<td colspan="2"><input type="text" name="typed" autocomplete="off" autofocus/></td>
</tr>
<tr>
	
	<td><input type="submit" value="&#9989;" /></td>
	<td><input type="reset" value="&#10062;" /></td>
</tr>

</form>
</table>
<h2><center>
<?php 
if(isset($_SESSION['msg'])) {
	echo $_SESSION['msg'];
	unset($_SESSION['msg']);
}
?>
</center></h2>
</body>
</html>
