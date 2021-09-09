<?php
//("America/New_York");
set_time_limit(0);   // MAX 
include "../user.php";
header("Cache-Control: no-cache");
header("Content-Type: text/event-stream");
$u=new User();
$u->initConnection();
$counter = 0;
while (true) {
  // Every second, send a "ping" event.
 if ( connection_aborted() )
   break;
   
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

  sleep(2);
  $counter++;

  if($counter>=4){
    $counter=0;
   // echo "event: retry\n";  
   // echo "data: 2000\n";  
   // echo "\n\n";
   //  if (ob_get_length()){
   //    ob_end_flush();
   //  }
   //  flush();
     break;
  }


   
}

if (ob_get_length()){
		ob_end_flush();
	}

//ob_end_flush();

?>
