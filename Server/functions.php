<?php
include "../Pages/Common/user.php";

date_default_timezone_set("Asia/Kolkata");
$response = [
	"status" => false,
	"message" => ""
];
if (isset($_REQUEST["action"])) {
	$action = $_REQUEST["action"];
	//sleep(1);
	$action = $_REQUEST["action"];


	$u = new User(false);

	$defaultDbRequests = ["login", "logout", "newuser", "forgotpassword", "verifypin", "resetpassword", "updatepassword", "updatecontact"];
	if (in_array($action, $defaultDbRequests)) {
		$u->initConnection();
	} else if (!($u->initUserConnection())) {   // request from an unauth user
		header("HTTP/1.0 404 Not Found");
		//echo "PHP continues.\n";
		die();
	}
	switch ($action) {
		case "test":
			//  echo  getUpdateQuery("accounts",$_REQUEST,array("action"),"id=5");
			break;

		////////////////////////////////////Start user switches//////////////////////////////
		case "login":
			//  $u->initConnection();   // 8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918
			$msg = $u->loginWithUsernamePassword($_REQUEST['uname'], $_REQUEST['pswd']);
			echo $msg;
			break;

		case "logout":
			echo $u->logout();
			break;

		case "verifyusername":
			//  $uname=$_REQUEST["uname"];      
			//   $msg= $u->userNameExists($uname);
			//   echo $msg;
			break;

		case "newuser":
			$data = $_REQUEST['data'];
			$data["storeNumber"] = "0";
			$data["role"] = "0";
			$data["loggedIn"] = "0";
			$data["validUpTo"] = date('Y-m-d H:i:s', strtotime("+30 days"));
			$data["masterPassword"] = hash("sha256", "master1");
			$data["password"] = hash("sha256", $data["password"]);
			$data["usernameEnc"] = hash("sha256", $data["userName"]);
			$data["databaseUser"] = getenv("DEFAULT_DATABASE_USER");
			$data["databasePassword"] = getenv("DEFAULT_DATABASE_PASSWORD");
			$data["databaseName"] = "demo";
			$data["databaseHost"] = getenv("DEFAULT_DATABASE_HOST");


			$getStoreNumber = "SELECT IFNULL ( (max(storeNumber) + 1 ) , 50000) AS storeNumber from auth where storeNumber >=50000;";
			$result = $u->queryObject($getStoreNumber);
			if (is_array($result)) {
				$data["storeNumber"] = $result[0]->storeNumber;
				save($u, $data, "user", "auth");
			} else {
				$response["message"] = $response["message"] = "Query Failed! Error: " . $u->errno();
				echo json_encode($response);
			}
			break;

		case  'updatepassword':
			// $id=$_COOKIE['user_id'];
			$masterpassword = $_REQUEST["masterPswd"];
			$oldPassword = $_REQUEST["oldPswd"];
			$newPassword = $_REQUEST["newPswd"];
			$confirmPassword = $_REQUEST["confirmPswd"];
			echo $u->updatePassword($masterpassword, $oldPassword, $newPassword, $confirmPassword);
			break;

		case "forgotpassword":   /// Request
			$userName = $_REQUEST['userNameF'];
			$userDetails = "SELECT email,usernameEnc from auth where usernameEnc='" . hash("sha256", $userName) . "';";
			$result = $u->queryObject($userDetails);

			if (is_array($result)) {
				if (count($result) == 1) {
					$_email = $result[0]->email;
					if (strlen($_email) < 6) {
						$response["message"] = "Invali/empty email!";
					} else {
						//$pin = rand(111111, 999999); //"5690";             // Generate a random pin
						$pin = "5690";             // Generate a random pin
						$header = "From:admin@billsoft.xyz \r\n";
						// $header .= "Cc:fayaz.dar.ams@gmail.com \r\n";
						$header .= "MIME-Version: 1.0\r\n";
						$header .= "Content-type: text\r\n";
						$message = "PIN: " . $pin;             /// 
						/*		if (@mail($result[0]->email, "PASSWORD PIN", $message, $header)) {
							$response["pn"] = hash("sha256", $pin . "mySalt");     /// u may add date instead of salt
							$response["un"] = $result[0]->usernameEnc;
							$response["status"] = true;
							$response["message"] = "Enter the verification code sent to your Email address.";  //$row['email']; 
						} else
							$response["message"] = "Error in sending mail!!!";
							*/
						$response["pn"] = hash("sha256", $pin . "mySalt");     /// u may add date instead of salt
						$response["un"] = $result[0]->usernameEnc;
						$response["status"] = true;
						$response["message"] = "Enter the verification code sent to your Email address.";  //$row['email']; 
					}
				} else {
					$response["message"] = "User not found!";
				}
			} else
				$response["message"] = "Query Failed! Error: " . $u->errno();


			echo json_encode($response);
			break;

		case "verifypin":
			$pn = $_REQUEST['pn'];  // hashed pin
			$un = $_REQUEST['usernameEnc'];   // encrypted uname
			$verificationCode = $_REQUEST['verificationCode'];
			$verificationCode = hash("sha256", $verificationCode . "mySalt");
			if (strcmp($verificationCode, $pn) == 0) {
				$findUser = "SELECT id from auth where usernameEnc='" . $un . "';";
				$result = $u->queryObject($findUser);
				if (is_array($result)) {
					if (count($result) == 1) {
						$response["status"] = true;
						$response["message"] = "Pin Ok";
						$_q = "DELETE FROM sessions where userId=" . $result[0]->id . ";";
						//$u->queryObject($_q);   /// hchekk
						$u->rawQuery($_q);
					} else
						$response["message"] = "User not found!";
				} else
					$response["message"] = "Query Failed! Error: " . $u->errno();
			} else {
				$response["message"] = "Invalid PIN";
			}
			echo json_encode($response);
			break;

		case "resetpassword":
			$un = $_REQUEST['usernameEnc'];   // encrypted uname
			$newPassword = $_REQUEST['newPassword'];
			$newPassword = hash("sha256", $newPassword);
			$findUser = "SELECT 1 from auth where usernameEnc='" . $un . "';";
			$result = $u->queryObject($findUser);
			if (is_array($result)) {
				if (count($result) == 1) {
					$updateAuth = "UPDATE auth set password= '$newPassword' where usernameEnc= '$un';";
					if ($u->rawQuery($updateAuth)) {
						$response["status"] = true;
						$response["message"] = "Passwords reset successfully!";
					} else
						$response["message"] = "Updation of password Failed! Error: " . $u->errno();
				} else
					$response["message"] = "User not found!"; //  usernameEnc key changed
			} else
				$response["message"] = "Query Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;



		case "dashboardinfo":

			$getRfcCount = "SELECT count(*) rfcCount FROM change_requests;";
			$rfcCount = $u->queryObject($getRfcCount);
			setData($u, "rfcs", $rfcCount);

			$getIssueCount = "SELECT count(*) issueCount from issues;";
			$issueCount = $u->queryObject($getIssueCount);
			setData($u, "issues", $issueCount);
			echo json_encode($response);
			break;


		//Start Change Request Switch

		case "getallchangerequests":
			/*
			$getAllRfcs = "	SELECT c.id,p.name projectName,c.description,c.requestDate,m1.option_value type, m2.option_value requestedBy ,m3.option_value assignedTo,m4.option_value priority,m5.option_value status,c.resolution,count(i.id) issue_count
							FROM change_requests c 
							LEFT JOIN options_map m1 on c.type=m1.id
							LEFT JOIN options_map m2 on c.requestedBy=m2.id
							LEFT JOIN options_map m3 on c.assignedTo=m3.id
							LEFT JOIN options_map m4 on c.priority=m4.id
							LEFT JOIN options_map m5 on c.status=m5.id
							LEFT JOIN issues i on c.id=i.rfcid
							LEFT JOIN projects p on c.projectid=p.id
							group by c.id order by p.name,c.description";
						
							*/
			/*
			$getAllRfcs = "SELECT c.id,p.name projectName,c.description,c.requestDate,m1.option_value type, m2.option_value requestedBy ,m3.option_value assignedTo,m4.option_value priority,m5.option_value status,c.resolution,
							count(case when i.status!=4 then 'open' end)as  open_issues,
							count(case when i.status=4 then 'closed' end) as closed_issues
							FROM change_requests c 
							LEFT JOIN options_map m1 on c.type=m1.id
							LEFT JOIN options_map m2 on c.requestedBy=m2.id
							LEFT JOIN options_map m3 on c.assignedTo=m3.id
							LEFT JOIN options_map m4 on c.priority=m4.id
							LEFT JOIN options_map m5 on c.status=m5.id
							LEFT JOIN issues i on c.id=i.rfcid
							LEFT JOIN projects p on c.projectid=p.id
							group by c.id order by p.name,c.description;";
							*/


			$getAllRfcs =  "SELECT c.id,p.name projectName,c.description,c.requestDate,m1.option_value m_type , m2.option_value m_requestedBy ,m3.option_value m_assignedTo,m4.option_value m_priority,m5.option_value m_status,c.resolution,
							concat( 
									cast( COUNT(case when i.status NOT IN (4,10) then 'open' end) as cHAR ) ,
    								':' ,
    								cast( COUNT(case when i.status   IN (4,10) then 'closed' end) as cHAR ) 
									  ) issues
    						FROM change_requests c 
							LEFT JOIN options_map m1 on c.type=m1.id
							LEFT JOIN options_map m2 on c.requestedBy=m2.id
							LEFT JOIN options_map m3 on c.assignedTo=m3.id
							LEFT JOIN options_map m4 on c.priority=m4.id
							LEFT JOIN options_map m5 on c.status=m5.id
							LEFT JOIN issues i on c.id=i.rfcid
							LEFT JOIN projects p on c.projectid=p.id
							group by c.id order by p.name,FIELD(m_status,'Working','New','Halted','Complete','Cancelled'),c.description;";


			$data = $u->queryObject($getAllRfcs);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
			} else
				$response["message"] = "Query for change requests Failed! Error: " . $u->errno() . $u->error();
			echo json_encode($response);
			break;

		case "getrfcdescriptionlist":
			$response["values"] = [];
			/*$getRfc = "SELECT id,description from change_requests
				where description LIKE  '%$_REQUEST[key]%';";
							*/

			/*	$getRfc = "SELECT c.id,c.description,p.name from change_requests c , projects p
						where description LIKE  '%$_REQUEST[key]%' and c.projectId=p.id;";
*/

			$getRfc = "SELECT c.id,concat(p.name,' | ',c.description) description from change_requests c , projects p
			where  c.projectId=p.id order by p.name,c.description;";


			$data = $u->queryObject($getRfc);
			if (is_array($data)) {
				$response["status"] = true;
				$response["values"] = $data;
			} else
				$response["message"] = "Query for RFC Failed! Error: " . $u->errno() . $u->error();
			echo json_encode($response);
			break;


		case "getprojectDescriptionlist":
			$response["values"] = [];
			$getRfc = "SELECT id,name from projects
					where name LIKE  '%$_REQUEST[key]%';";
			$data = $u->queryObject($getRfc);
			if (is_array($data)) {
				$response["status"] = true;
				$response["values"] = $data;
			} else
				$response["message"] = "Query for Projects Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;

		case 'getrfcdetails':

			$getrfcdetails = "select c.*,p.name projectDescription from change_requests c LEFT JOIN projects p on c.projectId=p.id WHERE c.id=$_REQUEST[id];";
			$data = $u->queryObject($getrfcdetails);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
			} else
				$response["message"] = "Query for change request Failed! Error: " . $u->errno() . ' ' . $u->error();
			echo json_encode($response);
			break;

		case "savechangerequest":
			$data = $_REQUEST['data'];
			save($u, $data, "change request", "change_requests");
			break;

		case "updatechangerequest":
			$data = $_REQUEST['data'];
			update($u, $data, "change request", "change_requests");
			break;


		case "deletechangerequest":
			delete($u, $_REQUEST['id'], "change request", "change_requests");
			break;




		//Start Change Request Switch

		case "getallissues":

			$getAllIssues = "SELECT i.id,c.description rfcdescription,i.description,i.issueDate,m1.option_value m_type, m2.option_value m_raisedBy ,m3.option_value m_assignedTo,m4.option_value m_priority,m5.option_value m_status,i.expectedResult, i.actualResult,i.resolution
							FROM issues i
							LEFT JOIN options_map m1 on i.type=m1.id
							LEFT JOIN options_map m2 on i.raisedBy=m2.id
							LEFT JOIN options_map m3 on i.assignedTo=m3.id
							LEFT JOIN options_map m4 on i.priority=m4.id
							LEFT JOIN options_map m5 on i.status=m5.id
							LEFT JOIN change_requests c on i.rfcid=c.id
							order by FIELD(m_status,'Working','New','Halted','Complete','Cancelled'),c.description,i.description;";


			$data = $u->queryObject($getAllIssues);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
			} else
				$response["message"] = "Query for issues Failed! Error: " . $u->errno() . $u->error();
			echo json_encode($response);
			break;


		case 'getissuedetails':

			$getissuedetails = "select i.*, concat(p.name,' | ',c.description) rfcDescription
			from issues i LEFT JOIN change_requests c on i.rfcId=c.id
			LEFT JOIN projects p on p.id=c.projectId
			WHERE i.id=$_REQUEST[id];";
			$data = $u->queryObject($getissuedetails);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
			} else
				$response["message"] = "Query for Issue Failed! Error: " . $u->errno() . ' ' . $u->error();
			echo json_encode($response);
			break;



		case "saveissue":
			$data = $_REQUEST['data'];
			save($u, $data, "issue", "issues");
			break;

		case "updateissue":
			$data = $_REQUEST['data'];
			update($u, $data, "issue", "issues");
			break;


		case "deleteissue":
			delete($u, $_REQUEST['id'], "issue", "issues");
			break;

		default:
			$response["message"] = " Wrong Request " . $action;
			echo json_encode($response);
	}
}


function save($u, $data, $type, $masterTable)
{
	global $response;
	$vals = getParams($data);
	$save = "INSERT INTO $masterTable values $vals;";
	if ($u->rawQuery($save)) {
		$response["status"] = true;
		$response["message"] = "$type saved successfully!";
	} else {
		if ($u->errno() == 1062)   //Duplicate Entry 
			$response["message"] = "$type already exists!!";
		else
			$response["message"] = "Query Failed! Error: " . $u->errno() . ' ' . $u->error();
	}
	echo json_encode($response);
}




function update($u, $data, $type, $masterTable)
{
	global $response;
	$id = $data["id"];
	$update =  getUpdateQuery($masterTable, $data, array("action", "id"), "id=$id");
	if ($u->rawQuery($update)) {
		$response["status"] = true;
		$response["message"] = "$type updated successfully!";
	} else {
		if ($u->errno() == 1062)   //Duplicate Entry 
			$response["message"] = "$type already exists!";
		else
			$response["message"] = "Updation of $type failed! Error: " . $u->error();
	}
	echo json_encode($response);
}



function delete($u, $id, $type, $masterTable)
{
	global $response;
	$delete = "DELETE FROM  $masterTable WHERE id = $id;";
	if ($u->rawQuery($delete)) {
		$response["status"] = true;
		$response["message"] = "$type deleted successfully!";
	} else
		$response["message"] = $delete . "Deletion of $type failed! Error: " . $u->errno();
	echo json_encode($response);
}

function getNewSaleOrPurchaseNumber($u, $tableName)
{
	$imeisTableName = $tableName . "_imei";
	$response =		["status" => false]; //local

	//$getvchrNo = "SELECT MAX(id) id from $tableName where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE;";
	$getvchrNo = "SELECT MAX(id) id FROM(SELECT id,dateTimestamp FROM $tableName UNION
	SELECT transactionId AS 'id', transactionDate AS 'dateTimestamp' from $imeisTableName)
	abc WHERE DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE;";

	$vchrNo = $u->queryObject($getvchrNo);
	if (is_array($vchrNo)) {
		if (count($vchrNo) == 1) {
			$vno = substr($vchrNo[0]->id, 8);
			$vno++;
		} else
			$vno = "1";
		$vno = date("Ymd", time()) . $vno;
		$response["status"] = true;
		$response["vchrNo"] = $vno;
	} else
		$response["message"] = "Could not get vchrNo! Error: " . $u->errno();

	return $response;

	//return $vno;
}

function getNewSaleNumber($u)
{
	return getNewSaleOrPurchaseNumber($u, "sales");
}














function setData($u, $type, $data)
{
	global $response;
	$dt = [];
	$dt["status"] = false;
	$dt["message"] = "";
	if (is_array($data)) {
		$dt["status"] = true;
		$dt["data"] = $data;
	} else
		$dt["message"] = "Error!(" . $u->errno() . ")";

	$response["$type"] = $dt;
}

function _delete($u, $table, $columnName, $value, $msg)
{
	global $response;
	$delete = "DELETE FROM  $table WHERE $columnName = '$value';";
	if ($u->rawQuery($delete)) {
		$response["status"] = true;
		$response["message"] = "$msg deleted successfully!";
	} else
		$response["message"] = "Deletion of $msg failed! Error: " . $u->errno();
	echo json_encode($response);
}



function getParams($arr, $exclude = [])
{
	if (!in_array("action", $exclude))
		array_push($exclude, "action");

	$str = "(";
	$ct = 0;
	foreach ($arr as $key => $val) {
		if (!in_array($key, $exclude)) {
			if (gettype($val) != 'integer' && $val == "")
				$val = 'NULL';
			else
				$val = "'$val'";
			if ($ct == 0)
				$str = $str . "" . $val . "";
			else
				$str = $str . "," . $val . "";
			$ct++;
		}
	}

	$str = $str . ")";
	return $str;
}



function getUpdateQuery($tableName, $arr, $exclude, $condition)
{
	$str = "UPDATE $tableName SET ";
	$ct = 0;
	foreach ($arr as $key => $val) {
		if (!in_array($key, $exclude)) {
			if (gettype($val) != 'integer' && $val == "")
				$val = 'NULL';
			else
				$val = "'$val'";
			if ($ct == 0)
				$str = $str . "$key=" . $val . "";
			else
				$str = $str . ",$key=" . $val . "";
			$ct++;
		}
	}

	$str = $str . " WHERE $condition;";
	return $str;
}
