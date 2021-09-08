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
        $backupDatabaseUser=$config['BACKUP_DATABASE_USER'];
        $backupDatabasePassword=$config['BACKUP_DATABASE_PASSWORD'];
        $defaultDatabaseName=$config['DEFAULT_DATABASE_NAME'];
        $backUpPath=$config['BACKUP_PATH'];
        $ExpireDays=$config['EXPIRE_DAYS'];
        
        $fileExpireDays='-' . $ExpireDays . 'DAYS';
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
        echo  $newline . $file . ' deleted!'; //On production this will send  mail to admin only
        
        } //END Remove old files



        $con=mysqli_connect($defaultDatabaseHost,$backupDatabaseUser,$backupDatabasePassword); // default Database , Will all databases have same user name  / password ???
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
                                    $zipFile= $backupFile . ".gz";
                                    $encryptedFile= $zipFile . ".enc";
                                                                      
                                    if ( $environment == 'production')
                                        $cmd="/usr/bin/mysqldump  --defaults-file=$configFile  --no-tablespaces --routines -h  $databaseHost $databaseName > $backupFile"; 
                                    else //Development,Test  Environment
                                        $cmd="C:\\xampp\mysql\bin\mysqldump.exe  --defaults-file=$configFile  --no-tablespaces --routines -h  $databaseHost $databaseName > $backupFile";  
                                    system($cmd,$ret);
                                    
                                    
                                    if ($ret) 
                                    {
                                        
                                        $adminmessage = 'backup failed!! error: ' . $ret ;
                                        $clientmessage = 'backup failed!! error : ' . $ret ;
                                        $error++;
                                        unlink($backupFile); //Remove residue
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
                                            unlink($backupFile); //Remove any residue
                                            unlink($zipFile); //Remove any residue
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
                                                unlink($backupFile); //Remove any residue
                                                unlink($zipFile); //Remove any residue
                                            
                                            }
                                            else    //All went Ok 
                                            {
                                                unlink($backupFile); //Remove the intermediatory  file 
                                                unlink($zipFile); //Remove the intermediatory  file 
                                                $con=mysqli_connect($databaseHost,$backupDatabaseUser,$backupDatabasePassword); 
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
                                                                $q="select value from settings where lower(optionName)='backuphistory'";
                                                                
                                                                if($rlt=mysqli_query($con,$q))
                                                                {    
                                                                    if(($count=mysqli_num_rows($rlt))>0)
                                                                    {
                                                                        $val = mysqli_fetch_array($rlt, MYSQLI_ASSOC);
                                                                        $q="delete from backups where date <  DATE_SUB(CURDATE(), INTERVAL '" . $val["value"] . "' DAY) ;";
                                                                        if(!(mysqli_query($con,$q)))
                                                                        {
                                                                            $adminmessage='Could not delete records before ' . $val["value"] . ' days. error: ' . mysqli_error($con);
                                                                            $clientmessage='Could not delete records before ' . $val["value"] . ' days. error: ' . mysqli_error($con);
                                                                            $error++;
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

