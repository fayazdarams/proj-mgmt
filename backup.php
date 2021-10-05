#!/usr/bin/php
<?php

        $str="";
        $error=0;
        $index=0;

        $today = '"' . date("Y-m-d",time()) . '"';    
        
        
        $configFile="/home/cqjkgznz/user.ini";
        $environment="production";
        $newline="\n";
        
        if (! (file_exists($configFile) ))  // Production Environment
        {    
            $environment="test";
            $newline='</br>'; 
            $configFile="C:\\xampp\htdocs\busy\user.ini";    
        }
        if (! ($config = parse_ini_file($configFile) ) )
        {        
            echo $newline . 'Error reading file ' . $configFile; // On production this will send  mail to admin only
            return;
        }
       
        $defaultDatabaseHost=$config['DEFAULT_DATABASE_HOST'];
        $databaseUser=$config['user'];
        $databasePassword=$config['password'];
        $defaultDatabaseName=$config['DEFAULT_DATABASE_NAME'];
        $backUpPath=$config['BACKUP_PATH'];
        $records=array();
        $con=mysqli_connect($defaultDatabaseHost,$databaseUser,$databasePassword); // default Database , Will all databases have same user name  / password ???
        if($con)
        {
            if (mysqli_select_db($con,$defaultDatabaseName) )
            {
                $q="SELECT distinct  databaseHost,databaseName from auth order by  databaseHost,databaseName;" ;
                if($res= mysqli_query($con,$q))
                {
                        if(($count=mysqli_num_rows($res))>0)
                        {
                            while($record = mysqli_fetch_array($res,MYSQLI_ASSOC))
                            {
                                $q="select distinct email from auth where databaseHost = '" . $record["databaseHost"] . "' and databaseName = '" . $record["databaseName"] ."';";
                                if($result= mysqli_query($con,$q))
                                {
                                    $first=0;
                                    $emailAddresses = "";
                                    while ($email = mysqli_fetch_array($result,MYSQLI_ASSOC))
                                    {
                                        if  ($first)
                                            $emailAddresses = $emailAddresses . ',';
                                        $emailAddresses = $emailAddresses .  $email["email"];
                                        $first++;
                                        
                                    }
                                    $record["email"]=$emailAddresses;
                                    array_push($records,$record);
                                }
                                
                              
                            }
                            $subject = "Backup";
                            $header = "From:backupmanager@billsoft.xyz \r\n";
                            $header .= "Cc:fayaz.dar.ams@gmail.com \r\n";
                            $header .= "MIME-Version: 1.0\r\n";
                            $header .= "Content-type: text\r\n";
                                                        
                            foreach($records as $row)
                            {
                                    $error=0;
                                    $to = $row["email"];
                                    $message = "";
                                    $databaseHost=$row["databaseHost"];                               
                                    $databaseName=$row["databaseName"];
                                    if ( $environment == 'production')
                                              $backupDir=$backUpPath.$databaseName.'/'; 
                                    else
                                              $backupDir=$backUpPath.$databaseName.'\\\\'; 
                                    
                                    if (! (is_dir($backupDir)) )
                                            mkdir($backupDir, 0755, true);
                                    
                                    
                                    $backupFile= $backupDir  . date("d-m-Y",time()) . hash("sha256",$databaseName ."salt".time());
                                    $errorFile=$backupDir . 'error.log';
                                    $zipFile= $backupFile . ".gz";
                                    $encryptedFile= $zipFile . ".enc";
                                                                      
                                    if ( $environment == 'production')
                                        $cmd="/usr/bin/mysqldump  --defaults-file=$configFile  --no-tablespaces --routines -h  $databaseHost $databaseName > $backupFile"; 
                                    else //Development,Test  Environment
                                        $cmd="C:\\xampp\mysql\bin\mysqldump.exe  --defaults-file=$configFile  --no-tablespaces --routines -h  $databaseHost $databaseName > $backupFile 2>$errorFile";  
                                    system($cmd,$ret);
                                    if ($ret) 
                                    {
                                         
                                        $adminmessage = file_get_contents($errorFile) ;
                                        $clientmessage = 'backup failed!!'  . $ret ;
                                        $error++;
                                    }
                                    else
                                    {
                                        if ( $environment == 'production')
                                        {
                                            $cmd="gzip $backupFile" ; //This will add .gz to  $backupFile
                                        }
                                        else
                                        {   
                                            $cmd='"c:\Program Files\\7-Zip\\7z.exe "  a ' .  $zipFile . ' ' . $backupFile . ' > NUL:';
                                            
                                        }
                                        
                                        system($cmd,$ret);
                                        
                                        if ($ret) 
                                        {
                                            $adminmessage=  'Compression failed for ' .  $backupFile . '. error: ' . $ret ;
                                            $clientmessage= 'Compression failed. error: ' . $ret ;
                                            $error++;
                                            
                                        }
                                        else
                                        {
                                            
                                            if ( $environment == 'production')
                                            {
                                                $cmd="openssl enc -e -aes-256-cbc -in $zipFile -out $encryptedFile -k cryptalgo" ; // This encryption is  vulnerable to padding oracle attacks.
                                                
                                            }
                                            else
                                                $cmd='"C:\Program Files\Git\usr\bin\openssl.exe" ' .  'aes-256-cbc -in ' . $zipFile . ' -out ' . $encryptedFile . ' -k cryptalgo';
                                            system($cmd,$ret);
                                            if ($ret) 
                                            {
                                                $adminmessage= 'Encryption failed for ' .  $zipFile .  '. error: ' . $ret;
                                                $clientmessage='Encryption failed. error: ' . $ret;
                                                $error++;
                                                
                                            }
                                            else    //All went Ok 
                                            {
                                                $con=mysqli_connect($databaseHost,$databaseUser,$databasePassword); 
                                                if($con)
                                                {
                                                    if (mysqli_select_db($con,$databaseName) )
                                                    { 
                                                        $str="";
                                                        $file='"' . $encryptedFile . '"';
                                                        $str.=$today . "," . $file ; 
                                                        
                                                        
                                                        $q="INSERT INTO backups VALUES($str)";
                                                        
                                                        
                                                        if(!(mysqli_query($con,$q)))
                                                        {
                                                            $adminmessage= 'Insert Failed.error: ' . mysqli_error($con);
                                                            $clientmessage= 'Insert Failed.error: ' . mysqli_error($con);
                                                            $error++;
                                                        }
                                                        else
                                                        {
                                                                $q="select value from settings where lower(optionName)='backuphistory' and value >= 0";
                                                                
                                                                if($rlt=mysqli_query($con,$q))
                                                                {    
                                                                    if(($count=mysqli_num_rows($rlt))>0)
                                                                    {
                                                                        $val = mysqli_fetch_array($rlt, MYSQLI_ASSOC);
                                                                        $q="delete from backups where date <=  DATE_SUB(CURDATE(), INTERVAL '" . $val["value"] . "' DAY) ;";
                                                                        if(!(mysqli_query($con,$q)))
                                                                        {
                                                                            $adminmessage='Could not delete records before ' . $val["value"] . ' days. error: ' . mysqli_error($con);
                                                                            $clientmessage='Could not delete records before ' . $val["value"] . ' days. error: ' . mysqli_error($con);
                                                                            $error++;
                                                                        }
                                                                        else
                                                                        {
                                                                              //Start Remove old files  
                                                                                $fileExpireDays='-' . $val["value"] . 'DAYS';
                                                                                $expire = strtotime($fileExpireDays);
                                                                                $files = glob($backupDir . '*');
                                                                                foreach ($files as $file)
                                                                                {
                                                                                    // Skip anything that is not a file
                                                                                    if (!is_file($file)) 
                                                                                        continue;
                                                                                    
                                                                                    // Skip any files that have not expired
                                                                                    if (filemtime($file) > $expire)
                                                                                        continue;
                                                                                unlink($file);
                                                                                echo  $newline . $file . ' deleted!'; //On production this will send  mail to admin only

                                                                                } //END Remove old files
                                                                        }
                                                                    }
                                                                }
                                                        }
                                                                        
                                                    }
                                                    else
                                                    {
                                                            $adminmessage= 'Failed to select database. ' ;
                                                            $clientmessage= 'Failed to select database. ' ;
                                                             $error++;
                                                    }
                                                }
                                                else
                                                {
                                                    $adminmessage= 'Failed to connect. error code: '  . mysqli_connect_errno();
                                                    $clientmessage='Failed to connect. error code: '  . mysqli_connect_errno();
                                                    $error++;
                                                }
                                                    
                                            }
                                              
                                        }
                                            
                                            
                                    }
                                    
                                    if(!$error)
                                    {
                                        $subject = 'your database backup is successfull';
                                        $message='Enjoy your day!';
                                        echo $newline . 'Backup of ' . $databaseName . '@'  . $databaseHost . ' is successfull';
                                         if ( $environment == 'production')
                                                mail($to,$subject,$message,$header);
                                      
                                    }
                                    else
                                    {
                                        $subject = 'your database backup failed!';
                                        $message='Reason: ' .  $clientmessage;
                                        echo $newline . 'Backup of ' .  $databaseName . '@'  . $databaseHost . ' failed.' . $newline . 'Reason: ' . $adminmessage;
                                         if ( $environment == 'production')
                                                mail($to,$subject,$message,$header);
                                    }
                                    //Remove any residue
                                    if (file_exists($backupFile))
                                            unlink($backupFile); 
                                    if (file_exists($zipFile))
                                            unlink($zipFile);
                                    if (file_exists($errorFile))
                                            unlink($errorFile);
                            }
                            
                        }
                        else
                            echo "No Databases found!!" .mysqli_error($con); ////On production this will send  mail to admin only
                }
                else
                    echo "Query Failed: " .mysqli_error($con); ////On production this will send  mail to admin only
            }
            else
                echo "Failed to select default database: " ; ////On production this will send  mail to admin only
        }
        else
            echo 'Failed to connect ' . $defaultDatabaseName . '@'  . $defaultDatabaseHost  . " error code: "  . mysqli_connect_errno(); //On production this will send  mail to admin only
        
?>

