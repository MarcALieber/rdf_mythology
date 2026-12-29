<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QualityChecks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <?php
  include 'global.php';
  require_once('check1Sparql.php');
  $qid = $_GET["qid"];
  //echo '<h1>qid='. $qid.'</h1>' ;
  $sel1 = $sel2 = $sel3 = $sel4 = $sel5 = $sel6 = $sel7 = $sel8 = "";
$val1 ='1';
$val2 ='2';
$val3 ='3';
$val4 ='4';
$val5 ='5';
$val6 ='6';
$val7 ='7';
$val8 ='8';
 if ($qid==$val1) {$sel1='selected';}
 if ($qid==$val2) {$sel2='selected';}
 if ($qid==$val3) {$sel3='selected';}
 if ($qid==$val4) {$sel4='selected';}
 if ($qid==$val5) {$sel5='selected';}
 if ($qid==$val6) {$sel6='selected';}
 if ($qid==$val7) {$sel7='selected';}
 if ($qid==$val8) {$sel8='selected';}
?>
<section class="card">
<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
    
        <h1>Quality checks</h1>
        <label for="qid">Select :</label>
        <select name="qid" id="qid">
            <?php echo '<option value="1" '.$sel1.'>1 - Check Label (en) in metamodel</option>'?>
            <?php echo '<option value="2" '.$sel2.'>2 - Check Label English in entities</option>'?>
            <?php echo '<option value="3" '.$sel3.'>3 - Check Label French in entities</option>'?>
            <?php echo '<option value="4" '.$sel4.'>4 - Missing properties</option>'?>
            <?php echo '<option value="5" '.$sel5.'>5 - Missing Entity</option>'?>
            <?php echo '<option value="6" '.$sel6.'>6 - Check for missing Wikidata</option>'?>
            <?php echo '<option value="7" '.$sel7.'>7 - class not found in metamodel</option>'?>
            <?php echo '<option value="8" '.$sel8.'>8 - Duplicate Wikidata</option>'?>
        </select>
        <button type="submit">Submit</button>
    </form>
<?php
//echo 'qid====='.$qid.'<br/>';
$data = getSparql($qid);

$sparql = $data['a'];
echo '<br/><textarea name="query" rows="7" cols="120">'.$sparql.'</textarea><br/>';
echo '<h1>'.$data['b'].'</h1><br/>';
//echo $data['c'].'<br/>';

$result = sparql_query( $sparql);

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$fields = sparql_field_array( $result );

print "<p>Number of rows: ".sparql_num_rows( $result )."</p>";
print "<table class='example_table'>";
?>
<div class="table-wrap">
    <table>
        <thead>
	<?php print "<tr>";
        foreach( $fields as $field )
        {
        	print "<th>$field</th>";
        }
    ?>
</tr>
  </thead>
 <tbody>
<?php
$link = '';
$cnt=0;
$name= '';
while( $row = sparql_fetch_array( $result ) )
{
    print "<tr>";
    foreach( $fields as $field )
    {
        if ($field=='cnt') {
            $cnt = $row[$field];
            if ($cnt==0) {
              print "<td>0</td>";
            } else {
                echo "<td><a href=getConcepts.php?uri=".urlencode($link)."&name=". str_replace(' ','_',$name). ">".$cnt."</a></td>";
            }
        }
        elseif ($field=='class')
        {   $link = $row[$field];
            print "<td>$row[$field]</td>";
        }
        elseif ($field=='label')
        {   $name = $row[$field];
        print "<td>$row[$field]</td>";
        }
        else 
        {print "<td>$row[$field]</td>";}
    }
    print "</tr>";
}
?>

   </tbody>
 </table>
 </div>
</section>
</main>
<button onclick="location.href='indexMyth.php'" type="button">Home</button>
</body>
</html>