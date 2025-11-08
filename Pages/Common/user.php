<?php
date_default_timezone_set("Asia/Kolkata");
class User
{

	public $con;
	public $defaultDatabaseHost;
	public $defaultDatabaseUser;
	public $defaultDatabasePassword;
	public $defaultDatabaseName;

	function __construct($user = false)
	{
		//  if($user)
		// $this->initUserConnection();
		// else 
		// $this->initConnection();
	}
	function __destruct()
	{
		$this->closeConnection();
	}


	function initUserConnection()
	{
		if (isset($_COOKIE["database_host"]) && isset($_COOKIE["database_user"]) && isset($_COOKIE["database_password"]) && isset($_COOKIE["database_name"])) {

			// $hash=$User::encrypt($hash);  
			// $id=$User::encrypt($id);
			//$sessionValue=User::decrypt($sessionValue);
			$databaseHost = User::decrypt($_COOKIE["database_host"]);
			$databaseUser = User::decrypt($_COOKIE["database_user"]);
			$databasePasswd = User::decrypt($_COOKIE["database_password"]);
			$databaseName = User::decrypt($_COOKIE["database_name"]);

			if (!($this->con = @mysqli_connect($databaseHost, $databaseUser, $databasePasswd)))
				return false;
			if (!(mysqli_select_db($this->con, $databaseName)))
				return false;
			return true;
		} else
			return false;  //die("Invalid cookies");
	}

	function initConnection()
	{
		$this->defaultDatabaseHost = getenv("DEFAULT_DATABASE_HOST");
		$this->defaultDatabaseUser = getenv("DEFAULT_DATABASE_USER");
		$this->defaultDatabasePassword = getenv("DEFAULT_DATABASE_PASSWORD");
		$this->defaultDatabaseName = getenv("DEFAULT_DATABASE_NAME");

		if (($this->con = @mysqli_connect($this->defaultDatabaseHost, $this->defaultDatabaseUser, $this->defaultDatabasePassword)) or die("Can not connect to the default database server: "))
			mysqli_select_db($this->con, $this->defaultDatabaseName) or die("Can not select default Database!");
	}


	function loginWithUsernamePassword($uname, $pswd)
	{

		$ct = 0;
		$databaseHost = "";
		$databaseName = "";
		$databaseUser = "";
		$databasePasswd = "";
		$response = [
			"verified" => false,
			"redirect" => "pages/main.php",
			"expiryAlert" => false
		];
		$hash = hash("sha256", $pswd);
		$uname = hash("sha256", $uname);

		$q = "SELECT id, 
          DATE_FORMAT(IFNULL(validUpTo,CURRENT_DATE+100), '%Y%m%d')  validUpTo ,
          databaseHost,
          databaseUser,
          databasePassword,
          databaseName
          from auth WHERE usernameEnc='" . $uname . "' AND password='" . $hash . "';";
		if ($res = mysqli_query($this->con, $q)) {
			if (($count = mysqli_num_rows($res)) > 0) {

				$row = mysqli_fetch_array($res, MYSQLI_ASSOC);
				$id = $row["id"];
				$databaseHost = $row["databaseHost"];
				$databaseUser = $row["databaseUser"];
				$databasePasswd = $row["databasePassword"];
				$databaseName = $row["databaseName"];
				//$schemaName=$row["schemaName"];
				$createdOn = date("Y-m-d H:i:s", time());
				$validUpTo = date("Y-m-d H:i:s", time() +  (43200));
				$sessionValue = hash("sha256", $id . $hash . $createdOn);    //// CREATE NEW SESSION
				$insertSessions = "INSERT INTO sessions VALUES($id,'$sessionValue','$createdOn','$validUpTo');";
				if ($this->rawQuery($insertSessions)) {
					$id = User::encrypt($id);
					$databaseHost = User::encrypt($databaseHost);
					$databaseUser = User::encrypt($databaseUser);
					$databasePasswd = User::encrypt($databasePasswd);
					$databaseName = User::encrypt($databaseName);
					setcookie("user_id", $id, time() + (43200), "/");
					setcookie("user_session", $sessionValue, time() + (43200), "/");
					setcookie("database_host",  $databaseHost, time() + (43200), "/");
					setcookie("database_user", $databaseUser, time() + (43200), "/");
					setcookie("database_password",  $databasePasswd, time() + (43200), "/");
					setcookie("database_name",  $databaseName, time() + (43200), "/");
					$response["verified"] = true;
					$response["message"] = " successful!";
				} else
					$response["message"] = $this->error();
			} else
				$response["message"] = "Invalid credentials!";
		} else {
			$response["message"] = $this->error();
		}
		echo json_encode($response);
	}

	function logout()
	{
		$response = [
			"status" => false,
			"message" => ""
		];
		$id = $_COOKIE["user_id"];
		$id = User::decrypt($id);
		$deleteSessions = "DELETE FROM sessions WHERE userId='" . $id . "';";
		if ($this->authWithCookies() && $this->rawQuery($deleteSessions)) {
			$this->clearCookies();
			$response["status"] = true;
			$response["message"] = "Logout Successful";
			$response["redirect"] = "https://www.google.com";
		} else
			$response["message"] = $this->error();
		return json_encode($response);
	}
	/*
function getExpiryDate(){
  $id=$_COOKIE['user_id'];
  $id=User::decrypt($id);
  if($res= $this->rawQuery("SELECT validUpTo FROM auth WHERE id='$id'")){
    if(mysqli_num_rows($res)>0)
    return  mysqli_fetch_array($res,MYSQLI_ASSOC)["validUpTo"];
  }
  else
     return "";
}
*/
	function getAuthData()
	{
		if (!isset($_COOKIE['user_id']))
			return "";
		$id = $_COOKIE['user_id'];
		$id = User::decrypt($id);
		if ($res = $this->rawQuery("SELECT * FROM auth WHERE id='$id'")) {
			if (mysqli_num_rows($res) > 0)
				return  mysqli_fetch_array($res, MYSQLI_ASSOC);
		} else
			return "";
	}

	function updatePassword($masterPassword, $oldPassword, $newPassword, $confirmPassword)
	{
		$id = $_COOKIE['user_id'];
		$id = User::decrypt($id);
		$response =	[
			"status" => false,
			"message" => ""
		];
		// $oldPassword=$_REQUEST["oldPswd"];
		// $newPassword=$_REQUEST["newPswd"];
		// $confirmPassword=$_REQUEST["confirmPswd"];
		if (!strcmp($oldPassword, $newPassword))
			$response["message"] = "New Password and Old password can\'t be same";
		else {
			$oldPassword = hash("sha256", $oldPassword);
			$newPassword = hash("sha256", $newPassword);
			$masterPassword = hash("sha256", $masterPassword);
			$updateAuth = "UPDATE auth set password = '" . $newPassword . "'  WHERE id='" . $id . "' and  password = '" . $oldPassword . "' AND masterPassword='" . $masterPassword . "';";
			if ($this->rawQuery($updateAuth)) {
				$ct = mysqli_affected_rows($this->getConnection());
				if ($ct == 1) {
					$this->logout();
					$response["status"] = true;
					$response["message"] = "Password changed successfully!";
				} else
					$response["message"] = "Invalid Master/Old password";
			} else
				$response["message"] = $this->error();
		}
		return json_encode($response);
	}


	function authWithCookies()
	{
		if (!(isset($_COOKIE["user_id"]) && isset($_COOKIE["user_session"])))
			return false;
		$u = $_COOKIE["user_id"];   // user id
		$v = $_COOKIE["user_session"];    /// user session
		$u = User::decrypt($u);
		//$v=User::decrypt($v);
		if ($res = $this->rawQuery("SELECT * from sessions WHERE userId='" . $u . "' AND value='" . $v . "';")) {
			$count = mysqli_num_rows($res);
			$row = false;
			if ($count > 0)
				$row = mysqli_fetch_array($res, MYSQLI_ASSOC);
			return $row;
		} else
			return  FALSE;
	}


	function userNameExists($u)
	{
		// mysqli_select_db($this->con,"test");
		$res = mysqli_query($this->con, "SELECT 1 from auth WHERE username='" . $u . "';");
		$count = mysqli_num_rows($res);
		if ($count)
			return '{"exists" : true}';
		else
			return '{"exists" : false}';
	}

	function clearCookies()
	{
		setcookie("user_session", "", time() - (43200), "/"); // 86400 = 1 day
		setcookie("user_id", "", time() - (43200), "/");
		setcookie("database_host", "", time() - (43200), "/");
		setcookie("database_user", "", time() - (43200), "/");
		setcookie("database_password", "", time() - (43200), "/");
		setcookie("database_name",  "", time() - (43200), "/");
	}

	public static $ciphering = "AES-128-CTR";
	public static $encryption_iv = '1234567891011121';
	public static $encryption_key = '_cookiesKey_';
	public static function encrypt($str)
	{
		// $iv_length = openssl_cipher_iv_length($ciphering);
		$options = 0;
		$encryption = openssl_encrypt($str, User::$ciphering, User::$encryption_key, $options,  User::$encryption_iv);
		return $encryption;
	}

	public static function decrypt($str)
	{
		//$iv_length = openssl_cipher_iv_length($ciphering);
		$options = 0;
		$encryption = openssl_decrypt($str,  User::$ciphering, User::$encryption_key, $options,  User::$encryption_iv);
		return $encryption;
	}

	function query($q)
	{          // ToDo  Fix JSon encoding
		$res = "";
		if ($result = mysqli_query($this->con, $q)) {
			$sz = mysqli_num_rows($result);
			for ($i = 0; $i < $sz; $i++) {
				$row = mysqli_fetch_array($result, MYSQLI_ASSOC);
				if ($i == 0)
					$res = json_encode($row);
				else
					$res = $res .  "," . json_encode($row);
			}
		}
		return  '[' . $res . "]";
	}

	function queryObject($q)
	{          // Perfect
		mysqli_report(MYSQLI_REPORT_OFF);
		$arr = [];
		if ($result = mysqli_query($this->con, $q)) {
			while ($row = mysqli_fetch_object($result))
				array_push($arr, $row);
			// Fetch all
			//$arr=mysqli_fetch_all($result, MYSQLI_ASSOC);

			// Free result set
			mysqli_free_result($result);
		} else
			return false;
		return $arr;              // RETURNS an array of Objects
	}

	function queryArray($q)
	{          // Perfect
		$arr = [];
		if ($result = mysqli_query($this->con, $q))
			while ($row = mysqli_fetch_array($result, MYSQLI_NUM))
				array_push($arr, $row);
		else
			return false;
		return $arr;              // RETURNS an array of Objects
	}


	function rawQuery($q)
	{
		mysqli_report(MYSQLI_REPORT_OFF); //Use this if you want mysqli_query to return false instead of raising exception when query fails
		return  @mysqli_query($this->con, $q);
	}
	function rawMultiQuery($q)
	{
		return  mysqli_multi_query($this->con, $q);
	}
	function autocommit($v)
	{
		mysqli_autocommit($this->con, $v);
	}
	function beginTransaction()
	{
		mysqli_begin_transaction($this->con);
	}
	function commit()
	{
		mysqli_commit($this->con);
	}
	function rollback()
	{
		mysqli_rollback($this->con);
	}

	function error()
	{
		return mysqli_error($this->con);
	}

	function errno()
	{
		return mysqli_errno($this->con);
	}

	function getConnection()
	{
		return $this->con;
	}

	function closeConnection()
	{
		if ($this->con)
			mysqli_close($this->con);
	}
}
