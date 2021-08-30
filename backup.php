<?php

$str="";
$index=0;
$host="localhost";
$username="cqjkgznz_bill";
$password="SjoFIguauVj*";
$defaultDb="cqjkgznz_bill";
$backupfile="";
$records=array();
$con=mysqli_connect($host,$username,$password); // default Database , Will all databases have same user name  / password ???
if($con){
     if (mysqli_select_db($con,$defaultDb) ){
          $q="SELECT * from auth;" ;
          if($res= mysqli_query($con,$q)){
             // mysqli_close($con);
                if(($count=mysqli_num_rows($res))>0){
                      while($record = mysqli_fetch_array($res,MYSQLI_ASSOC))
                        array_push($records,$record);
                      foreach($records as $row){
                                $id=$row["id"];
                                $databaseHost=$row["databaseHost"];
                                $databaseUsername=$row["databaseUsername"];
                                $databasePassword=$row["databasePassword"];
                                $databaseName=$row["databaseName"];
                                $file= "D:/". date("d-m-Y",time()) . hash("sha256",$id ."salt".time()).".gz";  //  /usr/bin/mysqldump
                                exec("D:/xampp/mysql/bin/mysqldump --routines -h $databaseHost -u $databaseUsername -p$databasePassword $databaseName", $arrayOutput,$ret);
                              
                                 switch($ret){
                                     case 0:
                                        $h=fopen($file, "w+");
                                        foreach( $arrayOutput as $l)
                                            fputs($h, $l ."\n");
                                        fclose($h);
                                        $d = date("Y-m-d",time());    
                                    mysqli_select_db($con,$databaseName);
                                    if(!(mysqli_query($con,"INSERT INTO backups VALUES('$d','$file')"))){
                                                echo "err";
                                            }
                                       break; 
                                 }
                               
                               /* 
                                if (! mysqldump -u $username -p'$password' $databaseName | gzip > /home/cqjkgznz/backup/$file ) 
                                {
                                       //encrypt the zipped file here (gpg is voted higher than openssl) or in the command line itself
                                        // Append hashed string to the filename
                                       if($index>0)
                                                $str.=",";
                                        $str.="("; 
                                        $str.=$username . "," . $fileName ; 
                                        $index++;
                                        echo $databaseName . ": backup succeeded.";
                                }
                                else    
                                        echo $databaseName . ": backup failed .";
                                        */
                                
                            }
                            
                          //  if(!$->mysqli_query("INSERT INTO backups VALUES ($str);")) 
                          //      echo "Insert Failed..." .mysqli_error($con);
                }
                else
                {
                    echo "No Databases found!!" .mysqli_error($con);
                }

               
         }
         else
         echo "Query Failed: " .mysqli_error($con);
        
     }
     else
     echo "Failed to select default database: " ;
}
else
    echo "Failed to connect: " .mysqli_connect_errno();


?>