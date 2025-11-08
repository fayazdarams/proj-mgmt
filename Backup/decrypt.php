#!/usr/bin/php
<?php
$configFile = "/home/cqjkgznz/user.ini";
$environment = "production";
$file_to_decrypt = "";
if (!(file_exists($configFile)))  // Production Environment
{
	$environment = "test";
	$configFile = "C:\\xampp\htdocs\Billing\user.ini";
}
if (!($config = parse_ini_file($configFile))) {
	echo $newline . 'Error reading file ' . $configFile; // On production this will send  mail to admin only
	return;
}
$backUpPath = $config['BACKUP_PATH'];
$link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']
	=== 'on' ? "https" : "http") .
	"://" . $_SERVER['HTTP_HOST'] .
	$_SERVER['REQUEST_URI'];
$url_components = parse_url($link);
parse_str($url_components['query'], $params);
$decryptedFile = $backUpPath . 'decrypted_file.gz';

search_file($backUpPath, $params['file']);

echo $file_to_decrypt;
if ($file_to_decrypt) {
	echo '<br/>' . 'decrypting ' . $file_to_decrypt  . '<br/>' . '<br/>';
	if ($environment == 'production')
		$cmd = "openssl enc -d -aes-256-cbc -k cryptalgo -in $file_to_decrypt -out $decryptedFile";
	else
		$cmd = '"C:\Program Files\Git\usr\bin\openssl.exe" ' .  'enc -aes-256-cbc -d -in ' .  $file_to_decrypt . ' -out ' .  $decryptedFile . ' -k cryptalgo';
	//$cmd = '"C:\Program Files\Git\usr\bin\openssl.exe" ' .  'enc -aes-256-cbc -d  -in F:\\01-12-20210b9855a087ad5d8a8eb8a12d7c21e5accd82b5829117fc46c8b6a922c6bf4345.gz.enc ' .   ' -out F:\\Hello  -k cryptlogo' ;
	echo $cmd . '<br/>' . '<br/>';
	system($cmd, $ret);
	if ($ret)
		echo 'could not decrypt file: ' . $file_to_decrypt . ' error code: ' . $ret;
} else
	echo "File" . $file_to_decrypt . " not Found!!";



function search_file($dir, $file_to_search)
{

	global $file_to_decrypt;

	$files = scandir($dir);

	foreach ($files as $key => $value) {

		$path = realpath($dir . DIRECTORY_SEPARATOR . $value);

		if (!is_dir($path)) {

			if ($file_to_search == $value) {
				$file_to_decrypt = '"' . $path . '"';
				break;
			}
		} else if ($value != "." && $value != "..") {

			search_file($path, $file_to_search);
		}
	}
}


?>