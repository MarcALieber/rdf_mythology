<!doctype html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css"/>
    <title>Namedspaces</title>
</head>
<body>
<h2>Namespaces abrev list</h2>
<?php 
include 'global.php';
//echo 'aaaa '.getAbrev('http://www.semanticweb.org/mythologies/greek/mortal/Ullllysse'); 
?>
 <main class="page">
     <section class="card">
     <table>
     <tr> <th>Namespace</th><th>Abreviation</th></tr>
<?php 

//echo "Check:". $nspArr['http://www.semanticweb.org/mythologies/greek/mortal/'] . "<br/>";
foreach($GLOBALS['nspArr'] as $x=>$x_value)
{
    echo "<tr><td>".$x."</td><td>".$x_value."</td></tr>";
}
?>
   </table>
  </section>
  <button onclick="location.href='indexMyth.php'" type="button">Home</button>
  </main>

</body>