<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sparql Queries</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <?php
  include 'global.php';
  require_once('sparql1Queries.php');
  $qid = $_GET["qid"];
  $qid2 = $_GET["qid2"];
  //echo '<h1>qid='. $qid.'</h1>' ;
  $sel1 = $sel2 = $sel3 = $sel4 = $sel5 = $sel6 = $sel7 = "";
$val1 ='1';
$val2 ='2';
$val3 ='3';
$val4 ='4';
$val5 ='5';
$val6 ='6';
$val7 ='7';
 if ($qid==$val1) {$sel1='selected';}
 if ($qid==$val2) {$sel2='selected';}
 if ($qid==$val3) {$sel3='selected';}
 if ($qid==$val4) {$sel4='selected';}
 if ($qid==$val5) {$sel5='selected';}
 if ($qid==$val6) {$sel6='selected';}
 if ($qid==$val7) {$sel7='selected';}
 $sel21 = $sel22 = "";
 if ($qid2==1) {$sel21='selected';}
 if ($qid2==0) {$sel22='selected';}
?>
<section class="card">
<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
        <h1>Sparql Queries</h1>
        <label for="qid">Select :</label>
        <select name="qid" id="qid">
            <?php echo '<option value="1" '.$sel1.'>1 - Show named graphs</option>'?>
            <?php echo '<option value="2" '.$sel2.'>2 - model list of classes</option>'?>
            <?php echo '<option value="3" '.$sel3.'>3 - model list of object properties</option>'?>
            <?php echo '<option value="4" '.$sel4.'>4 - model list of data properties</option>'?>
            <?php echo '<option value="5" '.$sel5.'>5 - concepts where hasFather = immortal and hasMother = Mortals</option>'?>
            <?php echo '<option value="6" '.$sel6.'>6 - concepts where hasFather = Mortals and hasMother = immortal</option>'?>
            <?php echo '<option value="7" '.$sel7.'>7 - concepts part of scheme Argonauts</option>'?>
        </select>
        <select name="qid2" id="qid2">
            <?php echo '<option value="1" '.$sel21.'>Abreviated namespaces</option>'?>
            <?php echo '<option value="0" '.$sel22.'>Full namespaces</option>'?>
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
    $display ='';
    //print_r($fields);
    foreach( $fields as $field )
    {
        //echo 'AA'.$row[$field].'BB<br/>';
        //if ($qid2==1 and str_starts_with($row["o"],"http://") ) {$display = getAbrev($row["o"]);} else {$display = $row["o"];}
        
        /*if ($field=='cnt2') {
            $cnt = $row[$field];
            if ($cnt==0) {
              print "<td>0</td>";
            } else {
                echo "<td><a href=getConcepts.php?uri=".urlencode($link)."&name=". str_replace(' ','_',$name). ">".$cnt."</a></td>";
            }
        }
        elseif ($field=='class2')
        {   $link = $row[$field];
            print "<td>$row[$field]</td>";
        }
        elseif ($field=='label2')
        {   $name = $row[$field];
        print "<td>$row[$field]</td>";
        }
        else
        {print "<td>$row[$field]</td>";}
        */
        if ($qid2==1 and str_starts_with($row[$field],"http://") ) {$display = getAbrev($row[$field]);} else {$display = $row[$field];}
        {print "<td>$display</td>";}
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