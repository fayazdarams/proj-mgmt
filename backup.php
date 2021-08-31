<?php

$str="";
$index=0;

$defaultDatabaseHost=getenv("DEFAULT_DATABASE_HOST");
$backupDatabaseUser=getenv("BACKUP_DATABASE_USER");
$backupDatabasePassword=getenv("BACKUP_DATABASE_PASSWORD");
$defaultDatabaseName=getenv("DEFAULT_DATABASE_NAME");

$backupfile="";
$records=array();
$con=mysqli_connect($defaultDatabaseHost,$backupDatabaseUser,$backupDatabasePassword); // default Database , Will all databases have same user name  / password ???
if($con){
     if (mysqli_select_db($con,$defaultDatabaseName) ){
          $q="SELECT distinct databaseHost,databaseName from auth;" ;
          if($res= mysqli_query($con,$q)){
             // mysqli_close($con);
                if(($count=mysqli_num_rows($res))>0){
                      while($record = mysqli_fetch_array($res,MYSQLI_ASSOC))
                        array_push($records,$record);
                      foreach($records as $row){
                               // $id=$row["id"];
                                $databaseHost=$row["databaseHost"];                               
                                $databaseName=$row["databaseName"];
                                $file= "F:/". date("d-m-Y",time()) . hash("sha256",$databaseName ."salt".time()).".gz";  //  /usr/bin/mysqldump
                                exec("c:/xampp/mysql/bin/mysqldump --routines -h $databaseHost -u $backupDatabaseUser -p$backupDatabasePassword $databaseName", $arrayOutput,$ret);
                              
                                 switch($ret){
                                     case 0:
                                        $h=fopen($file, "w+");
                                        foreach( $arrayOutput as $l)
                                            fputs($h, $l ."\n");
                                        fclose($h);
                                        $d = date("Y-m-d",time());    
                                    mysqli_select_db($con,$databaseName);
                                    if(!(mysqli_query($con,"INSERT INTO backups VALUES('$d','$file')"))){
                                                echo "error in insertion for " . $id . " " . mysqli_error($con) . "\n";
                                                $index++;
                                            }
                                            break;
                                     case 1:

                                       break; 

                                       default:
                                            echo 'backup of ' .   $databaseName . '@'  . $databaseHost  . ' failed!! error code: ' . $ret;
                                            $index++;
                                        break; 
                                 }
                               
                               /* 
                                if (! mysqldump -u $username -p'$password' $databaseName | gzip  > /home/cqjkgznz/backup/$file ) 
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
                          if(!$index){
                                    echo 'backup successfull';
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