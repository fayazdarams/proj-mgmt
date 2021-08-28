#!/usr/bin/php
<?php


$str="";
$index=0;
$host="locahost";
$username="cqjkgznz_bill";
$password="SjoFIguauVj*";
$defaultDb="cqjkgznz_bill"
$backupfile="";

$this->con=mysqli_connect($host,$username,$password); // default Database , Will all databases have same user name  / password ???
if($this->con)
{
     if (mysqli_select_db($this->con,$defaultDb) )
     {
          $q="SELECT username,databaseServer,databaseName,schemaName from auth;" ;
          if($res= mysqli_query($this->con,$q))
          {
                if(($count=mysqli_num_rows($res))>0)
                {
                          while ($row = mysql_fetch_assoc($res)) 
                            {
                                $username=$row["username"];
                                $databaseServer=$row["databaseServer"];
                                $databaseName=$row["databaseName"];
                                $schemaName=$row["schemaName"];
                                $file="(date +\%d\%m\%Y).gz";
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
                                
                            }
                            
                            if(!$->mysqli_query("INSERT INTO backups VALUES ($str);")) 
                                echo "Insert Failed..." .mysqli_error($con);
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