#!/usr/bin/php
<?php

        $str="";
        $error=0;
        $index=0;

        $today = '"' . date("Y-m-d",time()) . '"';    


        $configFile="/home/cqjkgznz/user.ini";

        if (! ($config = parse_ini_file($configFile) ) )
        {        
            echo "Error reading file user.ini";
            return;
        }


        $defaultDatabaseHost=$config['DEFAULT_DATABASE_HOST'];
        $backupDatabaseUser=$config['BACKUP_DATABASE_USER'];
        $backupDatabasePassword=$config['BACKUP_DATABASE_PASSWORD'];
        $defaultDatabaseName=$config['DEFAULT_DATABASE_NAME'];
        $backUpPath=$config['BACKUP_PATH'];
        $ExpireDays=$config['EXPIRE_DAYS'];
        $fileExpireDays='-' . $fileExpireDays . 'DAYS';
        $backupfile="";
        $records=array();

        //Start Remove old files
        $expire = strtotime($fileExpireDays);

        $files = glob($backUpPath . '/*');

        foreach ($files as $file)
        {
            

            // Skip anything that is not a file
            if (!is_file($file)) 
                continue;
            

            // Skip any files that have not expired
            if (filemtime($file) > $expire)
                continue;
        unlink($file);
        echo  $file . " deleted!\n";
        
        } //END Remove old files



        $con=mysqli_connect($defaultDatabaseHost,$backupDatabaseUser,$backupDatabasePassword); // default Database , Will all databases have same user name  / password ???
        if($con)
        {
            if (mysqli_select_db($con,$defaultDatabaseName) )
            {
                $q="SELECT distinct databaseHost,databaseName from auth;" ;
                if($res= mysqli_query($con,$q))
                {
                    // mysqli_close($con);
                        if(($count=mysqli_num_rows($res))>0)
                        {
                            while($record = mysqli_fetch_array($res,MYSQLI_ASSOC))
                            array_push($records,$record);
                            foreach($records as $row)
                            {
                                    // $id=$row["id"];
                                    $success=1;
                                    $databaseHost=$row["databaseHost"];                               
                                    $databaseName=$row["databaseName"];
                                    $backupFile= $backUpPath . "/" . date("d-m-Y",time()) . hash("sha256",$databaseName ."salt".time());
                                    $zipFile= $backupFile . ".gz";
                                    $encryptedFile= $zipFile . ".enc";
                                    
                                    //exec("/usr/bin/mysqldump  --defaults-file=/home/cqjkgznz/.my.cnf --routines -h $databaseHost $databaseName", $arrayOutput,$ret);
                                    
                                    //$cmd="/usr/bin/mysqldump  --defaults-file=/home/cqjkgznz/.my.cnf--routines -h $databaseHost $databaseName | openssl enc -aes-256-cbc -k crypto | gzip > $backupFile"; // This encryption is  vulnerable to padding oracle attacks.
                                    
                                    $cmd="/usr/bin/mysqldump  --defaults-file=/home/cqjkgznz/sqldump.ini --routines -h  $databaseHost $databaseName > $backupFile"; 
                                    system($cmd,$ret);
                                    
                                    
                                    if ($ret) 
                                    {
                                            echo 'backup of ' .   $databaseName . '@'  . $databaseHost  . ' failed!! error code: ' . $ret . '\n';
                                            $success=0;
                                            $error++;
                                    }
                                    else
                                    {
                                        
                                        $cmd="gzip $backupFile" ; //This will add .gz to  $backupFile
                                        system($cmd,$ret);
                                        if ($ret) 
                                        {
                                            echo 'Compression failed for ' .  $backupFile . 'for ' .  $databaseName . '@'  . $databaseHost . '.error code: ' . $ret . '\n';
                                            $success=0;
                                            $error++;
                                        }
                                        else
                                        {
                                            
                                            $cmd="openssl enc -e -aes-256-cbc -in $zipFile -out $encryptedFile -k cryptalgo" ; // This encryption is  vulnerable to padding oracle attacks.
                                            system($cmd,$ret);
                                            if ($ret) 
                                            {
                                                echo 'Encryption failed for ' .  $zipFile . 'for ' .  $databaseName . '@'  . $databaseHost . '.error code: ' . $ret . '\n';
                                                $success=0;
                                                $error++;
                                            
                                            }
                                            else
                                                unlink($zipFile); //Remove the intermediatory  file 
                                              
                                        }
                                            
                                            
                                    }
                                  
                                        
                                    if ($success)
                                    {
                                            if($index>0)
                                                    $str.=",";
                                            $file='"' . $zipFile . '"';
                                            $str.=$today . "," . $file ; 
                                            $index++;
                                    }
                                    
                            }
                                    
                            if(!$error)
                                    echo "backup successfull";
                                
                            if ( strlen($str) )
                            {
                                    $q="INSERT INTO backups VALUES($str)";
                                    if(!(mysqli_query($con,$q)))
                                            echo "Insert Failed..." .mysqli_error($con);
                                    
                                    $q="delete from backups where date <  DATE_SUB(CURDATE(), INTERVAL $ExpireDays DAY) ;";
                            
                                    if(!(mysqli_query($con,$q)))
                                            echo "Could not delete records before " . $ExpireDays . " days. Error Code: ".mysqli_error($con);
                            }
                            
                        
                        }
                        else
                            echo "No Databases found!!" .mysqli_error($con);
                }
                else
                    echo "Query Failed: " .mysqli_error($con);
            }
            else
                echo "Failed to select default database: " ;
        }
        else
            echo 'Failed to connect ' . $defaultDatabaseName . '@'  . $defaultDatabaseHost  . "error code:"  . mysqli_connect_errno();
        
?>

