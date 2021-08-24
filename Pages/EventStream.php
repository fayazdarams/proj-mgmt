<?php
//("America/New_York");
set_time_limit(0);   // MAX 
include "../user.php";
header("Cache-Control: no-cache");
header("Content-Type: text/event-stream");
$u=new User();
$counter = rand(1, 10);
while (true) {
  // Every second, send a "ping" event.

  $curDate = date(DATE_ISO8601);

  //echo "event: ping\n";
  //echo 'data: {"time": "' . $curDate . '"}';
  //echo "\n\n";

  // Send a simple message at random intervals.

  //$counter--;
  $res=$u->authWithCookies();
 
if(!$res){
  $u->clearCookies();
  $url="http://www.youtube.com";
  $obj=[
      "loggedIn" =>  $res,
      "redirect" => $url,
      "time" => $curDate 
      ];
  echo "data: " . json_encode($obj) ;
  echo "\n\n";
  ob_end_flush();
  flush();
  break;
}
 
  
  if ( connection_aborted() )
   break;

  sleep(2);
}

ob_end_flush();

?>
