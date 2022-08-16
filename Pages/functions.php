<?php
include "user.php";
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
	if (in_array($action, $defaultDbRequests))
		$u->initConnection();
	else if (!($u->initUserConnection())) {   // request from an unauth user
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
			$data["masterPassword"] = hash("sha256", "master1");
			$data["validUpTo"] = date('Y-m-d H:i:s', strtotime("+30 days"));
			$data["databaseUser"] = getenv("DEFAULT_DATABASE_USER");
			$data["databasePassword"] = getenv("DEFAULT_DATABASE_PASSWORD");
			$data["databaseName"] = "demo";
			$data["databaseHost"] = getenv("DEFAULT_DATABASE_HOST");
			$data["password"] = hash("sha256", $data["password"]);
			$data["usernameEnc"] = hash("sha256", $data["userName"]);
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
			// $id=$_COOKIE['usr_i'];
			$masterpassword = $_REQUEST["masterPswd"];
			$oldPassword = $_REQUEST["oldPswd"];
			$newPassword = $_REQUEST["newPswd"];
			$confirmPassword = $_REQUEST["confirmPswd"];
			echo $u->updatePassword($masterpassword, $oldPassword, $newPassword, $confirmPassword);
			break;

		case "forgotpassword":   /// Request
			$userName = $_REQUEST['userName'];
			$userDetails = "SELECT email,usernameEnc from auth where usernameEnc='" . hash("sha256", $userName) . "';";
			$result = $u->queryObject($userDetails);

			if (is_array($result)) {
				if (count($result) == 1) {
					$_email = $result[0]->email;
					if (strlen($_email) < 6) {
						$response["message"] = "Invali/empty email!";
					} else {
						$pin = rand(111111, 999999); //"5690";             // Generate a random pin
						$header = "From:admin@billsoft.xyz \r\n";
						// $header .= "Cc:fayaz.dar.ams@gmail.com \r\n";
						$header .= "MIME-Version: 1.0\r\n";
						$header .= "Content-type: text\r\n";
						$message = "PIN: " . $pin;             /// 
						if (@mail($result[0]->email, "PASSWORD PIN", $message, $header)) {
							$response["pn"] = hash("sha256", $pin . "mySalt");     /// u may add date instead of salt
							$response["un"] = $result[0]->usernameEnc;
							$response["status"] = true;
							$response["message"] = "Enter the verification code sent to your Email address.";  //$row['email']; 
						} else
							$response["message"] = "Error in sending mail!!!";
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
						$u->queryObject($_q);   /// hchekk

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
			$confirmNewPassword = $_REQUEST['confirmNewPassword'];
			if (strlen($newPassword) > 4) {
				$newPassword = hash("sha256", $newPassword);
				$confirmNewPassword = hash("sha256", $confirmNewPassword);
				if (strcmp($newPassword, $confirmNewPassword) == 0) {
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
				} else {
					$response["message"] = "Passwords must be same!";
				}
			} else {
				$response["message"] = "Password must be more than 4 characters!";
			}
			echo json_encode($response);
			break;

		case 'updatecontact':
			$storeName = $_REQUEST["storeName"];
			$email = $_REQUEST["email"];
			$contact = $_REQUEST["contact"];
			$whatsApp = $_REQUEST["whatsApp"];
			$id = $_COOKIE['usr_i'];
			$id = User::decrypt($id);
			$updateAuth = "UPDATE auth SET storeName='$storeName', email='$email', mobile='$contact', whatsApp='$whatsApp' WHERE id='$id';";
			if ($u->rawQuery($updateAuth)) {
				$response["status"] = true;
				$response["message"] = "Contact updated successfully!";
			} else {
				$response["message"] = "Updation of contact failed! Error: " . $u->errno();
			}
			echo json_encode($response);
			break;


			////////////////////////////////////Start save switches//////////////////////////////
		case "saveitem":
			$data = $_REQUEST['data'];
			save($u, $data, "item", "items");
			break;

		case "saveitempromo":
			$data = $_REQUEST['data'];
			save($u, $data, "item promotion", "item_promotion");
			break;

		case "savegroupitems":
			if (isset($_POST['group']) && isset($_POST['groupItems'])) {
				$group = json_decode($_POST['group']);
				$groupItems = json_decode($_POST['groupItems']);
				$getgroupId = "SELECT ( IFNULL(MAX(id),0) + 1  ) id from Groups;";
				$groupid = $u->queryObject($getgroupId);
				if (is_array($groupid)) {
					$group->id = $groupid[0]->id;
					saveGroupItems($u, $group, $groupItems);
				} else {
					$response["message"] = "Query for group Failed! Error: " . $u->errno();
					echo json_encode($response);
				}
			} else {
				$response["message"] = "Invalid Parameters";
				echo json_encode($response);
			}
			break;

		case "savegrouppromo":
			$data = $_REQUEST['data'];
			save($u, $data, "group promotion", "group_promotion");
			break;

		case "savereceiptpromo":
			$data = $_REQUEST['data'];
			save($u, $data, "receipt promotion", "receipt_promotion");
			break;

		case "saveaccount":
			$data = $_REQUEST['data'];
			save($u, $data, "account", "accounts");
			break;

		case "savesale":
		case "savepurchase":
			$master = json_decode($_POST['master']);
			$details = json_decode($_POST['details']);
			$sundry = json_decode($_POST['sundry']);
			$imeisMaster = json_decode($_POST['imeiMaster']);
			$master->dateTimestamp = date("Y-m-d H:i:s");
			$isSale = ($action == "savesale");
			$res = $isSale ? getNewSaleNumber($u) : getNewPurchaseNumber($u);
			if (!$res["status"])
				echo  json_encode($res);
			else {
				$master->id = $res["vchrNo"];
				($isSale ? saveSale($u, $master, $details, $sundry,$imeisMaster) : savePurchase($u, $master, $details, $sundry,$imeisMaster));
			}

			break;

		case "savereceipt":
		case "savepayment":
			$data = json_decode($_POST['data']);
			if ($action == "savereceipt")
				saveReceipt($u, $data);
			else
				savePayment($u, $data);
			break;


		case "savefeedback":
			$message = $_REQUEST["message"];
			$id = $_COOKIE['usr_i'];
			$id = User::decrypt($id);
			$getStoreNumber = "SELECT storeNumber from auth where id= $id";
			if ($rows = $u->queryObject($getStoreNumber)) {
				if (count($rows) == 1) {
					$_st = $rows[0]->storeNumber;

					$saveFeedback = "INSERT into feedback values($_st, NULL ,'$message')";
					if ($u->rawQuery($saveFeedback)) {
						$response["status"] = true;
						$response["message"] = "Thanks For Your Feedback!";
						$to = "admin@billsoft.xyz";
						$subject = "Feedback from $_st@billsoft.xyz";
						$header = "From:$_st@billsoft.xyz \r\n";
						$header .= "Cc:fayaz.dar.ams@gmail.com \r\n";
						$header .= "MIME-Version: 1.0\r\n";
						$header .= "Content-type: text\r\n";
						@mail($to, $subject, $message, $header); //We are not interested in the return code.
					} else {
						$response["message"] = "Insertion of feedback failed! Error: " . $u->error();
					}
				}
			} else {
				$response["message"] =  "StoreNumber not available!";
			}
			echo json_encode($response);

			break;


			////////////////////////////////////Start update switches//////////////////////////////

		case "updateitem":
			$data = $_REQUEST['data'];
			update($u, $data, "item", "items");
			break;
		case "updateitempromo":
			$data = $_REQUEST['data'];
			update($u, $data, "item promotion", "item_promotion");
			break;


		case "updategroupitems":
			if (isset($_POST['groupId']) && isset($_POST['groupItems']) && isset($_POST['groupItemsDeleted'])) {
				$groupId = json_decode($_POST['groupId']);
				$groupItems = json_decode($_POST['groupItems']);
				$groupItemsDeleted = json_decode($_POST['groupItemsDeleted']);
				updateGroupItems($u, $groupId, $groupItems, $groupItemsDeleted);
			} else {
				$response["message"] = "Invalid Parameters";
				echo json_encode($response);
			}
			break;

		case "updategrouppromo":
			$data = $_REQUEST['data'];
			update($u, $data, "group promotion", "group_promotion");
			break;

		case "updatereceiptpromo":
			$data = $_REQUEST['data'];
			update($u, $data, "receipt promotion", "receipt_promotion");
			break;

		case "updateaccount":
			$data = $_REQUEST['data'];
			update($u, $data, "account", "accounts");
			break;

		case "updatesale":
		case "updatepurchase":
			$master = json_decode($_POST['master']);
			$details = json_decode ($_POST['details']);
			$imeiMaster =  json_decode($_POST['imeiMaster']);
			$sundry = json_decode($_POST['sundry']);
			$detailsDeleted = json_decode($_POST['detailsDeleted']);
			$sundryDeleted = json_decode($_POST['sundryDeleted']);
			$imeisDeleted = json_decode($_POST['imeisDeleted']);
			//$master->dateTimestamp = date("Y-m-d H:i:s");
			if ($action == "updatesale")
				updateSale($u, $master, $details, $sundry,$imeiMaster, $detailsDeleted, $sundryDeleted,$imeisDeleted);
			else
				updatePurchase($u, $master, $details, $sundry, $imeiMaster , $detailsDeleted, $sundryDeleted,$imeisDeleted);
			break;

		case "transfersale":
		case "transferpurchase":
			$transactionId = $_REQUEST["id"];
			$accountId = $_REQUEST["accountId"];
			if ($action == "transfersale")
				transferSale($u, $accountId, $transactionId);
			else
				transferPurchase($u, $accountId, $transactionId);
			break;

		case "updatereceipt":
		case "updatepayment":
			$data = json_decode($_POST['data']);
			if ($action == "updatereceipt")
				updateReceipt($u, $data);
			else
				updatePayment($u, $data);
			break;

		case "updatekeyconfiguration":
			$data = $_REQUEST['data'];
			updateMultipleRows($u,  $data, "key configuration", "key_configuration");
			break;

		case "updateoptions":
			$data = $_REQUEST['data'];
			updateMultipleRows($u,  $data, "options", "options");
			break;


			////////////////////////////////////Start delete switches//////////////////////////////

		case "deleteitem":
			delete($u, $_REQUEST['id'], "item", "items");
			break;

		case "deleteitempromo":
			delete($u, $_REQUEST['id'], "item promotion", "item_promotion");
			break;

		case "deletegroupitems":
			delete($u, $_REQUEST['id'], "group", "groups");
			break;

		case "deletegrouppromo":
			delete($u, $_REQUEST['id'], "group promotion", "group_promotion");
			break;

		case "deletereceiptpromo":
			delete($u, $_REQUEST['id'], "receipt promotion", "receipt_promotion");
			break;

		case "deleteaccount":
			delete($u, $_REQUEST['id'], "account", "accounts");
			break;

		case "deletesale":
			delete($u, $_REQUEST['id'], "sale", "sales");
			break;

		case "deletepurchase":
			delete($u, $_REQUEST['id'], "purchase", "purchase");
			break;

		case "deletereceipt":
			delete($u, $_REQUEST['id'], "receipt", "receipts");
			break;

		case "deletepayment":
			delete($u, $_REQUEST['id'], "payment", "payments");
			break;

			////////////////////////////////////Start get switches//////////////////////////////

		case "getitemdetails":

			if (isset($_REQUEST["id"]))
				$getItemDetails = "SELECT  * from items WHERE id=$_REQUEST[id]; ";
			else
			$getItemDetails = "SELECT '' stockBalance,items.* from items ORDER BY name; ";
			/*	$getItemDetails = "SELECT  items.openingStockQuantity + IFNULL(CEIL(SUM(item_ledger.quantityin)),0)  - IFNULL(CEIL(SUM(item_ledger.quantityout)),0) stockBalance, 
				items.* FROM items LEFT JOIN   item_ledger 
				ON items.id = item_ledger.itemId GROUP BY items.id ORDER BY name;";
				*/ 
			//$pt= round(microtime(true)*1000);
			$data = $u->queryObject($getItemDetails);
			//$el= round(microtime(true)*1000) -$pt;
			if (is_array($data)) {
				$response["status"] = true;
			//	$response["el"]=$el;
				$response["itemDetails"] = $data;
					
				if (isset($_REQUEST["id"])) // We are expecting only one record
				{
					if (count($data) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($data) < 1) {
						$response["status"] = false;
						$response["message"] = "Item does not exist";
					}
				}
			} else
				$response["message"] = "Query for Item Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;

		case "getitemlistname": //This case needs to be sent by queryServer not sendJSON since sendJSON will not allow sending multiple database requests concurrently.
			$response["values"] = [];
		/*	$getItem = "SELECT  items.openingStockQuantity + IFNULL(CEIL(SUM(item_ledger.quantityin)),0)  - IFNULL(CEIL(SUM(item_ledger.quantityout)),0) stockBalance, 
			items.* FROM items LEFT JOIN   item_ledger 
			ON items.id = item_ledger.itemId
			where items.name LIKE  '%$_REQUEST[key]%' GROUP BY items.id ORDER BY items.name LIMIT 10;";
			*/
			$getItem = "SELECT  100 stockBalance,items.* FROM items WHERE items.name LIKE  '%$_REQUEST[key]%' ORDER BY items.name LIMIT 10;";

			$data = $u->queryObject($getItem);
			if (is_array($data)) {
				$response["status"] = true;
				$response["values"] = $data;
			} else
				$response["message"] = "Query for Items Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;


		case "getitemledger":
			if (isset($_REQUEST["id"])) {
				$getItemDetails = "SELECT * FROM items WHERE id=$_REQUEST[id];";
				$getItemLedger = "SELECT accounts.name AS party, item_ledger.* FROM item_ledger,accounts  WHERE accounts.id=item_ledger.accountId AND item_ledger.itemId=$_REQUEST[id] ORDER BY item_ledger.date;";

				$itemDetails = $u->queryObject($getItemDetails);
				if (is_array($itemDetails)) {
					if (count($itemDetails) > 1)  // We are expecting only one record
						$response["message"] = "Query returned too many rows ";
					elseif (count($itemDetails) < 1)
						$response["message"] = "Item does not exist";
					else {
						$response["itemDetails"] = $itemDetails;
						$itemLedger = $u->queryObject($getItemLedger);
						if (is_array($itemLedger)) {
							$response["status"] = true;
							$response["itemLedger"] = $itemLedger;
						} else
							$response["message"] = "Query for Item Ledger Failed! Error: " . $u->errno();
					}
				} else
					$response["message"] = "Query for Item Failed! Error: " . $u->errno();
			} else
				$response["message"] = "Item is not specified!";

			echo json_encode($response);
			break;

		case "gettopitems":
			$getTopSellingItems = "SELECT
			name,sum(quantity) total ,
			sum(quantity * overridenPrice) revenue FROM 
			items a , sales b , sales_detail c 
			where a.id=c.itemid
			and b.id=c.transactionId
			and c.type=1
			and DATE_FORMAT(b.dateTimestamp,'%Y-%m-%d')
			between   
			DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 3 MONTH),'%Y-%m-01')  and   current_date
			group by name order by total desc limit 10;";

			$getTopRevenueItems = "SELECT
			name,sum(quantity) total ,
			sum(quantity * overridenPrice) revenue FROM 
			items a , sales b , sales_detail c 
			where a.id=c.itemid
			and b.id=c.transactionId
			and c.type=1
			and DATE_FORMAT(b.dateTimestamp,'%Y-%m-%d')
			between   
			DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 3 MONTH),'%Y-%m-01')  and   current_date
			group by name order by revenue desc limit 10;";

			$topSellingItems = $u->queryObject($getTopSellingItems);
			setData($u, "topSellingItems", $topSellingItems);
			$topRevenueItems = $u->queryObject($getTopRevenueItems);
			setData($u, "topRevenueItems", $topRevenueItems);
			$response["status"]=true;
			echo json_encode($response);
			break;

		case "getitemtrend":
			$id = $_REQUEST["id"];
			//$fromDate = $_REQUEST["from"];
			//$toDate = $_REQUEST["to"];
			$getItemTrend = "SELECT
				month(datetimestamp)mon, sum(quantity)total,sum(quantity * overridenPrice) revenue
				from 
				items a, sales b , sales_detail c  
				where a.id=c.itemid
			and b.id=c.transactionId
			and c.type=1
			and a.id =$id
			and DATE_FORMAT(b.dateTimestamp,'%Y-%m-%d')
			between   
			DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 11 MONTH),'%Y-%m-01')  and   current_date
			group by mon order by mon;";

			$itemTrend = $u->queryObject($getItemTrend);
			if (is_array($itemTrend)) {
				$response["status"] = true;
				$response["data"] = $itemTrend;
			} else {
				$response["message"] = "Query for Item Trend Failed! Error: " . $u->errno();
			}
			echo json_encode($response);
			break;


		case "gettopaccounts":
			$getTopBuyingFrequencyAccounts = "SELECT
				name,count(*) total ,
				sum(amount) revenue FROM 
				accounts a, sales b 
				where  a.id=b.accountId
				and DATE_FORMAT(b.dateTimestamp,'%Y-%m-%d')
				between   
				DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 3 MONTH),'%Y-%m-01')  and   current_date
				group by a.name order by total desc limit 10;";

			$getTopRevenueAccounts = "SELECT
			name,count(*) total ,
			sum(amount) revenue FROM 
			accounts a, sales b 
			where  a.id=b.accountId
			and DATE_FORMAT(b.dateTimestamp,'%Y-%m-%d')
			between   
			DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 3 MONTH),'%Y-%m-01')  and   current_date
			group by a.name order by revenue desc limit 10;";

			$topBuyingFrequencyAccounts = $u->queryObject($getTopBuyingFrequencyAccounts);
			setData($u, "topBuyingFrequencyAccounts", $topBuyingFrequencyAccounts);
			$TopRevenueAccounts = $u->queryObject($getTopRevenueAccounts);
			setData($u, "topRevenueAccounts", $TopRevenueAccounts);
			echo json_encode($response);
			break;


		case "getaccounttrend":
			$id = $_REQUEST["id"];
			$getAccountTrend = "
				SELECT
				month(datetimestamp)mon, sum(amount)total
				from 
				accounts a ,	sales b
				where  a.id=b.accountId
				and a.id =$id
				and DATE_FORMAT(b.dateTimestamp,'%Y-%m-%d')
				between   	DATE_FORMAT(DATE_SUB(NOW(),INTERVAL 11 MONTH),'%Y-%m-01')  and   current_date
				group by mon order by mon;";
			$accountTrend = $u->queryObject($getAccountTrend);
			if (is_array($accountTrend)) {
				$response["status"] = true;
				$response["data"] = $accountTrend;
			} else {
				$response["message"] = "Query for Account Trend Failed! Error: " . $u->errno();
			}
			echo json_encode($response);
			break;





		case "getitempromo":
			$getItemPromotion = "SELECT a.*
			,b.name 'itemName',b.salesPrice
			FROM item_promotion a
			left join items b
			on a.itemid=b.id ";

			if (isset($_REQUEST["id"]))
				$getItemPromotion .=  " WHERE a.id=$_REQUEST[id];";
			else
				$getItemPromotion .=  " ORDER BY a.validFrom desc;";

			$data = $u->queryObject($getItemPromotion);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
				if (isset($_REQUEST["id"])) // We are expecting only one record
				{
					if (count($data) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($data) < 1) {
						$response["status"] = false;
						$response["message"] = "Promotion does not exist";
					}
				}
			} else
				$response["message"] = "Query for Item Promotion Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;

		case "getgrouplistname": //This case needs to be sent by queryServer not sendJSON since sendJSON will not allow sending multiple database requests concurrently.
			$response["values"] = [];
			$getItem = "SELECT  a.id,a.name groupName FROM groups a
						where  a.name LIKE  '%$_REQUEST[key]%' ORDER BY a.name LIMIT 10;";
			$data = $u->queryObject($getItem);

			if (is_array($data)) {
				$response["status"] = true;
				$response["values"] = $data;
			} else
				$response["message"] = "Query for groups Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;


		case "getgroupitemslist":
			$getgroupitemsList = "SELECT 
			groups.id
			,groups.name groupName
			,group_items.itemid
			,items.name as itemName
			,group_items.serialNumber,group_items.threshQuantity
			,group_items.validFrom
			,group_items.validTo
			FROM items,groups,group_items
			WHERE group_items.itemId=items.id
			AND group_items.groupId=groups.id ORDER BY groups.name, group_items.serialNumber;";

			$data = $u->queryObject($getgroupitemsList);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
				if (isset($_REQUEST["id"])) // We are expecting only one record
				{
					if (count($data) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($data) < 1) {
						$response["status"] = false;
						$response["message"] = "Group does not exist";
					}
				}
			} else
				$response["message"] = "Query for Group Items Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;


		case "getgroupitems":

			$getGroup = "SELECT  id , name from groups where id=$_REQUEST[id];";

			$getGroupItems = "SELECT 
				group_items.groupId,group_items.itemId
				,items.name as itemName
				,group_items.serialNumber,group_items.threshQuantity
				,validFrom
				,validTo
				FROM items,group_items
				WHERE group_items.itemId=items.id and groupid=$_REQUEST[id] order by serialNumber;";

			$group = $u->queryObject($getGroup);
			if (is_array($group)) {
				if (isset($_REQUEST["id"])) // We are expecting only one record
				{
					if (count($group) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($group) < 1) {
						$response["status"] = false;
						$response["message"] = "Group does not exist";
					}
				}
				$groupItems = $u->queryObject($getGroupItems);
				if (is_array($groupItems)) {
					$response["status"] = true;
					$response["group"] = $group;
					$response["groupItems"] = $groupItems;
				} else
					$response["message"] =  "Query for Items Failed! Error: " . $u->errno();
			} else
				$response["message"] =  "Query for group Failed! Error: " . $u->errno();

			echo json_encode($response);
			break;

		case "getgrouppromo":
			$getGroupPromotion = "SELECT a.*
				,b.name  groupName
				FROM group_promotion a
				left join groups b
				on a.groupid=b.id ";

			if (isset($_REQUEST["id"]))
				$getGroupPromotion .=  " WHERE a.id=$_REQUEST[id];";
			else
				$getGroupPromotion .=  " ORDER BY a.validFrom desc;";

			$data = $u->queryObject($getGroupPromotion);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
				if (isset($_REQUEST["id"])) // We are expecting only one record
				{
					if (count($data) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($data) < 1) {
						$response["status"] = false;
						$response["message"] = "Promotion does not exist";
					}
				}
			} else
				$response["message"] = $getGroupPromotion . "Query for Group Promotion Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;



		case "getreceiptpromo":
			$getReceiptPromotion = "SELECT a.* FROM receipt_promotion a";

			if (isset($_REQUEST["id"]))
				$getReceiptPromotion .=  " WHERE a.id=$_REQUEST[id];";
			else
				$getReceiptPromotion .=  " ORDER BY a.validFrom desc;";

			$data = $u->queryObject($getReceiptPromotion);
			if (is_array($data)) {
				$response["status"] = true;
				$response["data"] = $data;
				if (isset($_REQUEST["id"])) // We are expecting only one record
				{
					if (count($data) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($data) < 1) {
						$response["status"] = false;
						$response["message"] = "Promotion does not exist";
					}
				}
			} else
				$response["message"] = "Query for Receipt Promotion Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;


		case "getaccountdetails":

			if (isset($_REQUEST["id"]))
				$getAccountDetails = "SELECT * FROM accounts WHERE id=$_REQUEST[id];";
			else
				//$getAccountDetails = "SELECT * FROM accounts;";
				$getAccountDetails = "SELECT   IFNULL(accounts.openingBalanceDr,0) + IFNULL(CEIL(SUM(account_ledger.debit)),0)  - IFNULL(accounts.openingBalanceCr,0) - IFNULL(CEIL(SUM(account_ledger.credit)),0) accountBalance , accounts.*
				from 	accounts LEFT JOIN   account_ledger	ON accounts.id = account_ledger.accountId GROUP BY accounts.id ORDER BY accounts.name;";

			$data = $u->queryObject($getAccountDetails);
			if (is_array($data)) {
				$response["status"] = true;
				$response["accountDetails"] = $data;
				if (isset($_REQUEST["Id"])) // We are expecting only one record
				{
					if (count($data) > 1) {
						$response["status"] = false;
						$response["message"] = "Query returned too many rows ";
					} else if (count($data) < 1) {
						$response["status"] = false;
						$response["message"] = "Account does not exist";
					}
				}
			} else
				$response["message"] = "Query for Account Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;

		case "getaccountlistname": //This case needs to be sent by queryServer not sendJSON since sendJSON will not allow sending multiple database requests concurrently.
			$response["values"] = [];
			$getAccount = "SELECT 
         IFNULL(CEIL(SUM(account_ledger.debit)),0) AS 'debit', 
         IFNULL(CEIL(SUM(account_ledger.credit)),0) AS 'credit',
         IFNULL(MAX(lastpayment.amount),0) AS 'lastPayment', 
         accounts.* FROM accounts
         LEFT JOIN 
         account_ledger 
         ON accounts.id = account_ledger.accountId
         LEFT JOIN 
         lastpayment
         ON accounts.id=lastpayment.accountId    
         WHERE accounts.name LIKE '%$_REQUEST[key]%' GROUP BY id ORDER BY accounts.name LIMIT 10";
			$data = $u->queryObject($getAccount);
			if (is_array($data)) {
				$response["status"] = true;
				$response["values"] = $data;
			} else
				$response["message"] = "Query for Accounts Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;

		case "getaccountledger":
			if (isset($_REQUEST["id"])) {
				$accountId= $_REQUEST['id'];
				
				//SELECT * FROM account_ledger WHERE accountid=83 AND (date BETWEEN '1990-01-01' AND '2022-02-01' );
				$initialDate= date("Y-m-d",0);  // 1970-01-01
				$currentDate= date("Y-m-d");  //  TOday 
				$PRE_RECORDS=isset($_REQUEST["from"]);
				$fromDate= $PRE_RECORDS? $_REQUEST["from"] : $initialDate;  // 1970-01-01

				$POST_RECORDS=isset($_REQUEST["to"]);
				$toDate= $PRE_RECORDS? $_REQUEST["to"] : $currentDate;  //  TOday

				
				//DATE_FORMAT(a.dateTimestamp,'%Y-%m-%d')  between  '$fromDate'  and   '$toDate' 
				$getAccountDetails = "SELECT * FROM accounts WHERE id=$accountId;";
				$getAccountLedger = "SELECT * FROM account_ledger WHERE accountId=$accountId  AND (DATE_FORMAT(date,'%Y-%m-%d') BETWEEN '$fromDate' AND '$toDate') ORDER BY date; ";
				$accountDetails = $u->queryObject($getAccountDetails);
				if($PRE_RECORDS)
				   $preRecord= $u->queryObject("SELECT accountId,'' AS narration, '' AS particulars,'' AS vchrNo, 'Prev Bal' AS type, SUM(credit) AS credit, '' AS date, SUM(debit) AS debit FROM account_ledger WHERE accountid=$accountId AND (DATE_FORMAT(date,'%Y-%m-%d') >= '$initialDate' AND DATE_FORMAT(date,'%Y-%m-%d') < '$fromDate' );");
				//if($POST_RECORDS)
				//   $postRecord= $u->queryObject("SELECT accountId, 'Current Bal' AS type, SUM(credit) AS credit, '' AS date, SUM(debit) AS debit FROM account_ledger WHERE accountid=$accountId AND (DATE_FORMAT(date,'%Y-%m-%d') > '$toDate' AND DATE_FORMAT(date,'%Y-%m-%d') <= '$currentDate' );");
				
				   if (is_array($accountDetails)) {
					if (count($accountDetails) > 1)  // We are expecting only one record
						$response["message"] = "Query returned too many rows ";
					elseif (count($accountDetails) < 1)
						$response["message"] = "Account does not exist";
					else {
						$response["party"] = $accountDetails;
						$accountLedger = $u->queryObject($getAccountLedger);
						if (is_array($accountLedger)) {
							$dt=[];
							if(isset($preRecord) && is_array($preRecord) && count($preRecord)==1 ){
								$record=$preRecord[0];
								if($record->credit || $record->debit) 
							  array_push($dt,$record);
							}
							  $dt=array_merge($dt,$accountLedger);
							if(isset($postRecord) && is_array($postRecord) && count($postRecord)==1 ){
								$record=$postRecord[0];
								if($record->credit || $record->debit) 
							  array_push($dt,$record);
							}
							$response["status"] = true;
							$response["accountLedger"] = $dt;  //$accountLedger;
						} else
							$response["message"] = "Query for Account Ledger Failed! Error: " . $u->errno();
					}
				} else
					$response["message"] = "Query for Account Failed! Error: " . $u->errno();
			} else
				$response["message"] = "Account is not specified!";
			echo json_encode($response);
			break;

		case "getsale":
			$transactionId = $_REQUEST["id"];
			getSale($u, $transactionId);
			break;

		case "getpurchase":
			$transactionId = $_REQUEST["id"];
			getPurchase($u, $transactionId);
			break;

		case "getsaleslist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			getSaleList($u, $fromDate, $toDate);
			break;

		case "getpurchaselist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			getPurchaseList($u, $fromDate, $toDate);
			break;


		case "getsalesreturnlist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			$type = $_REQUEST["type"];
			getSaleReturnList($u, $fromDate, $toDate, $type);
			break;

		case "getpurchasereturnlist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			$type = $_REQUEST["type"];
			getPurchaseReturnList($u, $fromDate, $toDate, $type);
			break;


		case "getsalesimeilist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			getSaleImeiList($u, $fromDate, $toDate);
			break;
	
		case "getpurchaseimeilist":
				$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			getPurchaseImeiList($u, $fromDate, $toDate);
			break;

		case "getnewsaledetails":
		case "getnewpurchasedetails":
			$response = ($action == "getnewsaledetails" ? getNewSaleNumber($u) : getNewPurchaseNumber($u));
			$response["date"] = date("d/m/Y", time());
			echo json_encode($response);
			break;

		case "getreceipt":
			if (isset($_REQUEST["id"]))
				getReceipt($u, "a.id=$_REQUEST[id]");
			else if (isset($_REQUEST["accountId"]))
				getReceipt($u, "accountId=$_REQUEST[accountId]");
			else if (isset($_REQUEST["from"]) && isset($_REQUEST["to"]))
				getReceipt($u, "DATE_FORMAT(transactionDate, '%Y-%m-%d')   between  '$_REQUEST[from]'	and  '$_REQUEST[to]'");
			else {
				$response["message"] = "Invalid Request";
				echo json_encode($response);
			}
			break;

		case "getpayment":
			if (isset($_REQUEST["id"]))
				getPayment($u, "a.id=$_REQUEST[id]");
			else if (isset($_REQUEST["accountId"]))
				getPayment($u, "accountId=$_REQUEST[accountId]");
			else if (isset($_REQUEST["from"]) && isset($_REQUEST["to"]))
				getPayment($u, "DATE_FORMAT(transactionDate, '%Y-%m-%d')   between  '$_REQUEST[from]'	and  '$_REQUEST[to]'");
			else {
				$response["message"] = "Invalid Request";
				echo json_encode($response);
			}
			break;

		case "gettransactionslist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			$getTransactionList = "SELECT accounts.name AS name, transactions.*
			from transactions 
			left join accounts 
			ON transactions .accountid = accounts.id
			where DATE_FORMAT(transactions.Date,'%Y-%m-%d') between  '$fromDate'
			and   '$toDate' 
			order by transactions.date ASC,transactions.accountid;";

			$transactionlist = $u->queryObject($getTransactionList);
			if (is_array($transactionlist)) {
				$response["status"] = true;
				$response["data"] = $transactionlist;
			} else
				$response["message"] = "Query for Accounts Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;




		case "getfootfalldailylist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			$getFootFallList = "select WEEKDAY(dateTimestamp) AS Day,
								HOUR(dateTimestamp) div 2  AS Hour,
								COUNT(*) numberOfcustomers, sum(Amount) amount
								FROM  sales	WHERE    date_format(dateTimestamp,'%Y-%m-%d') BETWEEN '$fromDate'
								and   '$toDate' GROUP BY   Day, Hour ORDER BY Day,Hour;";


			$footfalllist = $u->queryObject($getFootFallList);
			if (is_array($footfalllist)) {
				$response["status"] = true;
				$response["data"] = $footfalllist;
			} else
				$response["message"] =  "Query for sales Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;




		case "getfootfallmonthlylist":
			$fromDate = $_REQUEST["from"];
			$toDate = $_REQUEST["to"];
			$getFootFallList = "select month(dateTimestamp) AS month,
				HOUR(dateTimestamp) div 2  AS Hour,
				COUNT(*) numberOfcustomers ,sum(Amount) amount
				FROM  sales	WHERE    date_format(dateTimestamp,'%Y-%m-%d') 
				BETWEEN '$fromDate'	and   '$toDate'
				GROUP BY   month, Hour ORDER BY month,Hour;";


			$footfalllist = $u->queryObject($getFootFallList);
			if (is_array($footfalllist)) {
				$response["status"] = true;
				$response["data"] = $footfalllist;
			} else
				$response["message"] =  "Query for sales Failed! Error: " . $u->errno();
			echo json_encode($response);
			break;


		case "getsettings":

			$getKeys = "SELECT * FROM key_configuration;";
			$keys = $u->queryObject($getKeys);
			setData($u, "keyConfiguration", $keys);

			$getBackups = "SELECT * FROM backups ORDER BY date DESC;";
			$backups = $u->queryObject($getBackups);
			setData($u, "backups", $backups);

			$getOptions = "SELECT * FROM options;";
			$options = $u->queryObject($getOptions);
			setData($u, "options", $options);

			echo json_encode($response);
			break;

			////////////////////////////////////Start miscellaneous switches//////////////////////////////

		case "init":
			if ($_REQUEST["days"] >= 0) // 0 Delete all records except of today
			{
				$deleteSale = "DELETE from sales where datetimestamp <  DATE_SUB(CURDATE(), INTERVAL " . $_REQUEST["days"] . " DAY) and exists ( SELECT 1 from accounts where upper(name)='CASH' and id=sales.accountId );";
				if ($u->rawQuery($deleteSale)) {
					$response["status"] = true;
					$response["message"] = mysqli_affected_rows($u->getConnection()) . " rows deleted!";
				} else
					$response["message"] = "Deletion of sales failed! Error: " . $u->errno();
			} else {
				$response["message"] = "Deletion not executed.";
			}
			echo json_encode($response);;
			break;

		case "dashboardinfo":

			$getAccountCount = "SELECT count(*) accountCount FROM accounts;";
			$accountCount = $u->queryObject($getAccountCount);
			setData($u, "accounts", $accountCount);

			$getProductCount = "SELECT count(*) productCount from items;";
			$productCount = $u->queryObject($getProductCount);
			setData($u, "products", $productCount);

			$getSales = "SELECT IFNULL(ceil(SUM(amount)),0) salesAmount, count(*) salesCount from sales	where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE;";
			$sales = $u->queryObject($getSales);
			setData($u, "sales", $sales);

			$getPurchase = "SELECT IFNULL(ceil(SUM(amount)),0) purchaseAmount, count(*) purchaseCount from purchase where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE;";
			$purchase = $u->queryObject($getPurchase);
			setData($u, "purchase", $purchase);

			$getReceipts = "SELECT case  when mode = 0 then 'Cash'   when mode = 1 then 'Bank' when mode = 2 then 'Cheque'  when mode = 3 then 'Waived Off' end as 'mode1',sum( ceil(amount) ) amount,count(*) count from   
			receipts  where DATE_FORMAT(transactionDate, '%Y%m%d') = CURRENT_DATE  group by mode1;";
			$receipts = $u->queryObject($getReceipts);
			setData($u, "receipts", $receipts);

			$getPayments = "SELECT case when mode = 0 then 'Cash'   when mode = 1 then 'Bank' when mode = 2 then 'Cheque'  when mode = 3 then 'Waived Off' end as 'mode1',sum( ceil(amount) ) amount,count(*) count from 
			payments  where DATE_FORMAT(transactionDate, '%Y%m%d') = CURRENT_DATE  group by mode1;";
			$payments = $u->queryObject($getPayments);
			setData($u, "payments", $payments);

			echo json_encode($response);
			break;

		case "downloadfile":
			$path = $_REQUEST["link"];  //"backups/my.zip";
			$fileName = basename($path);
			header("Content-Type: application/octet-stream");
			header("Content-Transfer-Encoding: Binary");
			header('Content-disposition: attachment; filename="file.gzip"');
			header("fileName:$fileName");
			echo file_get_contents($path);
			break;

		default:
			$response["message"] = "Wrong Request" . $action;
			echo json_encode($response);
	}
}


function getParams($arr, $exclude=[])
{
	if (!in_array("action", $exclude)) 
	      array_push($exclude,"action");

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



function save($u, $data, $type, $masterTable)
{
	global $response;
	$vals = getParams($data);
	$save = "INSERT INTO $masterTable values $vals;";
	if ($u->rawQuery($save)) {
		$response["status"] = true;
		$response["message"] = "$type saved successfully!";
	} else {
	//	if ($u->errno() == 1062)   //Duplicate Entry 
	//		$response["message"] = "$type with same name already exists!!";
	//	else
			$response["message"] = "Insertion of $type failed! Error: " . $u->error();
	}
	echo json_encode($response);
}

function saveGroupItems($u, $group, $groupItems)
{
	global $response;
	$err = false;
	$str = getParams($group);
	if (strlen($str) > 0)
		$insertGroup = "INSERT INTO Groups VALUES" . $str . ";";

	$index = 0;
	$str = "";
	$serialNumber = 0;
	foreach ($groupItems as $row) {
		$row->groupId = $group->id;
		$serialNumber++;
		$row->serialNumber = $serialNumber;
		if ($index > 0)
			$str .= ",";
		$str .= getParams($row);
		$index++;
	}
	if (strlen($str) > 0)
		$insertGroupItems = "INSERT INTO Group_Items VALUES" . $str . ";";

	$u->autocommit(FALSE);
	try {
		$u->beginTransaction();
		if (isset($insertGroup)) {
			if (!$u->rawQuery($insertGroup))
				throw new Exception($u->errno());
		}
		if (isset($insertGroupItems)) {
			if (!$u->rawQuery($insertGroupItems))
				throw new Exception($u->errno());
		}
		$u->commit();
		$response["status"] = true;
		$response["message"] = "Group saved successfully!";
		echo json_encode($response);
	} catch (Exception $exception) {
		$u->rollback();
		if ($exception->getMessage() == 1062)
			$response["message"] = "A group with same name already exists!";
		else
			$response["message"] = "Insertion of Group Failed! Error: " . $exception->getMessage();
		echo json_encode($response);
	}
}


function saveSaleOrPurchase($u, $master, $details, $sundry, $imeisMaster, $transactionType)
{
	global $response;
	if ($transactionType == "sale") {
		$masterTableName = "sales";
		$detailsTableName = "sales_detail";
		$sundryTableName = "sales_sundry";
		$imeisTableName = 'sales_imei';
		$imeisDetailsTableName = 'sales_imei_details';
	} else {
		$masterTableName = "purchase";
		$detailsTableName = "purchase_detail";
		$sundryTableName = "purchase_sundry";
		$imeisTableName = 'purchase_imei';
		$imeisDetailsTableName = 'purchase_imei_details';
	}
	$err = false;
	$response["vno"] = $master->id;

	$str = getParams($master);
	if (strlen($str) > 0)
		$insertMaster = "INSERT INTO $masterTableName VALUES" . $str . ";";

	$index = 0;
	$str = "";
	$imei_str="";     /// IMEI
	$imei_index=0;    /// IMEI
	$serialNumber = 0;
	foreach ($details as $row) {
		$row->transactionId = $master->id;
		$serialNumber++;
		$row->serialNumber = $serialNumber;
        if(isset($row->IMEIs) && count($row->IMEIs)>0){
			$imeis=$row->IMEIs;
			   foreach($imeis as $imei) {
						$imei->transactionId = $row->transactionId;
						$imei->serialNumber = $serialNumber;
						$imei->itemId= $row->itemId;
						//$imei->transactionDate=$master->dateTimestamp;  // DEFAULT TIMESTAMP
						if ($imei_index > 0)
							$imei_str .= ",";
							$imei_index++;	
						$imei_str .= getParams($imei);
						
			        } 
		} 
	
	 if(isset($row->IMEIs))
		 unset($row->IMEIs);

		if ($index > 0)
			$str .= ",";
		$str .= getParams($row);
		$index++;
	}
	//echo $imei_str;
	if (strlen($str) > 0)
		$insertDetails = "INSERT INTO $detailsTableName VALUES" . $str . ";";
    
	if (strlen($imei_str) > 0)
			$insertimeis = "INSERT INTO $imeisDetailsTableName VALUES" . $imei_str . ";";

	$index = 0;
	$str = "";

	$serialNumber = 0;
	foreach ($sundry  as $row) {
		$row->transactionId = $master->id;
		$serialNumber++;
		$row->serialNumber = $serialNumber;
		if ($index > 0)
			$str .= ",";
		$str .= getParams($row);
		$index++;
	}
	if (strlen($str) > 0)
		$insertSundry = "INSERT INTO $sundryTableName VALUES" . $str . ";";

	$u->autocommit(FALSE);
	try {
		$u->beginTransaction();
		if (isset($insertMaster)) {
			if (!$u->rawQuery($insertMaster))
				throw new Exception($u->error());
		}
		if (isset($insertDetails)) {
			if (!$u->rawQuery($insertDetails))
				throw new Exception($u->error());
		}
		  // $insertimeis
		  $imeisMaster->transactionId= $master->id; 
		  if (isset($insertimeis)) {
			 if($u->rawQuery("INSERT INTO $imeisTableName VALUES " . getParams($imeisMaster))){ 
			  if (!$u->rawQuery($insertimeis))
			    	throw new Exception($u->error()); 
			}
			else 
			throw new Exception($u->error() .  getParams($imeisMaster)); 
		}

		if (isset($insertSundry)) {
			if (!$u->rawQuery($insertSundry))
				throw new Exception($u->errno());
		}
		$u->commit();
		$response["status"] = true;
		$response["message"] = "$transactionType saved successfully!";
		echo json_encode($response);
	} catch (Exception $exception) {
		$u->rollback();
		$response["message"] = "Insertion of " . $transactionType . " Failed! Error: " . $exception->getMessage();
		echo json_encode($response);
	}
}

function saveSale($u, $master, $details, $sundry,$imeisMaster)
{
	saveSaleOrPurchase($u, $master, $details, $sundry, $imeisMaster,"sale");
}

function savePurchase($u, $master, $details, $sundry,$imeisMaster)
{
	saveSaleOrPurchase($u, $master, $details, $sundry,$imeisMaster, "purchase");
}


function saveReceiptOrPayment($u, $data, $transactionType)
{
	global $response;
	if ($transactionType == "receipt")
		$masterTableName = "receipts";
	else
		$masterTableName = "payments";
	$str = "";
	$next = 0;

	foreach ($data as $row) //Preparing In Clause Here
	{
		if (strtotime($row->transactionDate) != strtotime(date("Y-m-d", time()))) {
			if ($next)
				$str .= ",";
			$str .= " concat($row->accountId,DATE_FORMAT('$row->transactionDate','%d/%m/%Y')) ";
			$next = 1;
		}
	}
	$err = false;
	$index = 0;
	$maxdata = [];

	if (strlen($str)) {
		$select = "SELECT a.accountid accountId,  a.date date
  from 
  (SELECT accountId, max(transactionDate) date from $masterTableName";
		$where = " where concat(accountid,DATE_FORMAT(transactionDate, '%d/%m/%Y') )";
		$in = " in( " . $str . ")";
		$groupby = "  group by accountId,DATE_FORMAT(transactionDate, '%d/%m/%Y') ) a ";
		$orderby = "order by a.accountId,a.date;";

		$getData = $select . $where . $in . $groupby . $orderby;

		$maxdata = $u->queryObject($getData);
	}

	if (is_array($maxdata)) {
		$str = "";
		$found = false;
		$prevAccountId = -1;
		$prevTransactionDate = -1;
		$addsecondsintoday = 0;
		$addsecondsinmaxdate = 0;
		foreach ($data as $row) //Read All receipts 
		{
			$accountId = $row->accountId;
			$transactionDate = strtotime($row->transactionDate);
			if ($transactionDate == strtotime(date("Y-m-d", time()))) //The payment is received and recorded on the same day (i.e today) -- There is no time in $row->transactionDate
			{
				$addsecondsinmaxdate = 0; // Reset $addsecondsinmaxdate
				if ($accountId != $prevAccountId) {
					$prevAccountId = $accountId;
					$addsecondsintoday = 0;
				}
				$addsecondsintoday++;
				$row->transactionDate = date("Y-m-d H:i:s", time() + $addsecondsintoday);
			} else // //The receipt was received earlier but is recorded today -- There is no time in $row->transactionDate
			{

				$addsecondsintoday = 0;  // Reset $addsecondsintoday
				foreach ($maxdata as $r) // Is there  an entry of this account with same date
				{
					$maxDate = strtotime(explode(" ", $r->date)[0]);

					if ($r->accountId == $accountId && $maxDate == $transactionDate) {
						if ($prevAccountId !=  $accountId) {
							$addsecondsinmaxdate = 0;
							$prevAccountId =  $accountId;
							$prevTransactionDate =  $transactionDate;
						} else if (($prevTransactionDate !=  $transactionDate)) {
							$addsecondsinmaxdate = 0;
							$prevTransactionDate =  $transactionDate;
						}
						$addsecondsinmaxdate++;
						$row->transactionDate = date("Y-m-d H:i:s", strtotime($r->date) + $addsecondsinmaxdate);
						$found = true;
						// Break the loop here
					}
				}
				if (!$found) // No entry is found in the receipts table for this customer on this date
				{

					if ($prevAccountId !=  $accountId) {
						$addsecondsinmaxdate = 0;
						$prevAccountId =  $accountId;
						$prevTransactionDate =  $transactionDate;
					} else if (($prevTransactionDate !=  $transactionDate)) {
						$addsecondsinmaxdate = 0;
						$prevTransactionDate =  $transactionDate;
					}
					$addsecondsinmaxdate++;
					$row->transactionDate = date("Y-m-d H:i:s", strtotime($row->transactionDate) + (22 * 60 * 60) + $addsecondsinmaxdate);
				}
			}
			$found = false;
			if ($index > 0)
				$str .= ",";
			$str .= getParams($row);
			$index++;
		} // All receipts/payments are read and time added

		$insertMaster = "INSERT INTO $masterTableName VALUES$str;";
		if ($u->rawQuery($insertMaster)) {
			$response["status"] = true;
			$response["message"] = "$transactionType saved successfully!";
		} else
			$response["message"] =  "Insertion of " . $transactionType . " Failed: Error: " . $u->errno();
	} else
		$response["message"] =  "Query for " . $transactionType . " Failed! Error: " . $u->errno();
	echo json_encode($response);
}

function saveReceipt($u, $data)
{
	saveReceiptOrPayment($u, $data, "receipt");
}

function savePayment($u, $data)
{
	saveReceiptOrPayment($u, $data, "payment");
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
			$response["message"] = "$type with the same name already exists!";
		else
			$response["message"] = "Updation of $type failed! Error: " . $u->error();
	}
	echo json_encode($response);
}

function updateMultipleRows($u, $data, $type, $masterTable)
{
	$str = "";
	$index = 0;
	foreach ($data as $row) {
		if ($index > 0)
			$str .= ",";
		$str .= getParams($row);
		$index++;
	}
	if ($masterTable == "key_configuration") {
		$insertMaster = "INSERT INTO `key_configuration` 
				VALUES $str 
				ON DUPLICATE KEY UPDATE
				functionalityCode= VALUES(functionalityCode),
				functionality= VALUES( functionality);";
	} else if ($masterTable == "options") {
		$insertMaster =	"INSERT INTO `options` 
				VALUES $str 
				ON DUPLICATE KEY UPDATE
				optionName= VALUES(optionName),
				value = VALUES(value);";
	}
	if (isset($insertMaster)) {
		if ($u->rawQuery($insertMaster)) {
			$response["status"] = true;
			$response["message"] = "keys reconfigured successfully!";
		} else
			$response["message"] = "Updation of" . $type . " failed! Error: " . $u->errno();
	} else
		$response["message"] = "Bad Parameter!";
	echo json_encode($response);
}


function updateGroupItems($u, $groupId, $groupItems, $itemsDeleted)
{
	global $response;
	$str = "";
	$index = 0;


	$itemsDeletedCount = count((array)$itemsDeleted);

	if ($itemsDeletedCount > 0)
		$deletedGroupItems = "DELETE  FROM `group_items` WHERE groupid=$groupId and serialNumber IN " . getParams($itemsDeleted) . ";";


	$getNextSerialNumber = "SELECT ( IFNULL(MAX(serialNumber),0) + 1  ) serialNumber from Group_Items where groupid=$groupId;";
	$nextserialNumber = $u->queryObject($getNextSerialNumber);
	if (is_array(($nextserialNumber))) {
		$serialNumber = $nextserialNumber[0]->serialNumber;
		foreach ($groupItems as $row) {

			if ($row->serialNumber === "") {
				$row->serialNumber = $serialNumber;
				$serialNumber++;
			}
			if ($index > 0)
				$str .= ",";
			$str .= getParams($row);
			$index++;
		}
		if (strlen($str) > 0)

			$updateGroupItems = "
				INSERT into `group_items` 
					 VALUES
					 $str
				  ON DUPLICATE KEY UPDATE
			   serialNumber= VALUES(serialNumber),
			   groupId=VALUES(groupId),
			   itemId = VALUES(itemId),
			   threshQuantity=  VALUES(threshQuantity),
			   validFrom =VALUES(validFrom),
			   validTo = VALUES(validTo) ;
			   ";

		$u->autocommit(FALSE);
		try {
			$u->beginTransaction();

			if (isset($updateGroupItems))
				if (!$u->rawQuery($updateGroupItems))
					throw new Exception($u->errno());

			if (isset($deletedGroupItems))
				if (!$u->rawQuery($deletedGroupItems))
					throw new Exception($u->errno());

			$u->commit();
			$response["status"] = true;
			$response["message"] = "Group updated successfully!";
			echo json_encode($response);
		} catch (Exception $exception) {
			$u->rollback();
			$response["message"] = "Updation of Group Failed! Error: " . $exception->getMessage();
			echo json_encode($response);
		}
	} else {
		$response["message"] = "Query of Group Failed! Error: " . $u->errno();
		echo json_encode($response);
	}
}

function updateSaleOrPurchase($u, $master, $details, $sundry, $imeiMaster,  $detailsDeleted, $sundryDeleted,$imeisDeleted, $transactionType)
{
	global $response;
	if ($transactionType == "sale") {   //sales
		$masterTableName = "sales";
		$detailsTableName = "sales_detail";
		$sundryTableName = "sales_sundry";
		//$imeisTableName = 'sales_imei_details';
		
		$imeisTableName = 'sales_imei';
		$imeisDetailsTableName = 'sales_imei_details';
	} else {
		$masterTableName = "purchase";
		$detailsTableName = "purchase_detail";
		$sundryTableName = "purchase_sundry";
		//$imeisTableName = 'purchase_imei_details';
		
		$imeisTableName = 'sales_imei';
		$imeisDetailsTableName = 'purchase_imei_details';
	}

	$detailsDeletedCount = count((array)$detailsDeleted);
	$sundryDeletedCount = count((array)$sundryDeleted);
    $imeisDeletedCount = count((array)$imeisDeleted);
	$err = false;


	$updateMaster = "UPDATE $masterTableName  Set  amount =$master->amount , discount = $master->discount,
    		taxAmount = $master->taxAmount , retAmount= $master->retAmount where id=$master->id;";

	if ($detailsDeletedCount > 0)
		// $deleteDetails = "DELETE  FROM $detailsTableName WHERE serialNumber IN " . getParams($detailsDeleted) . ";";
		$deleteDetails = "DELETE  FROM $detailsTableName WHERE transactionId=$master->id and serialNumber IN " . getParams($detailsDeleted) . ";";
	
	if ($imeisDeletedCount > 0)
		$deleteImeis = "DELETE  FROM $imeisDetailsTableName WHERE id IN " . getParams($imeisDeleted) . ";";


	if ($sundryDeletedCount > 0)
		$deleteSundry = "DELETE  FROM $sundryTableName WHERE transactionId=$master->id and serialNumber IN " . getParams($sundryDeleted) . ";";
  
	$str = "";
	$index = 0;
	$imei_str = "";
	$imei_index = 0;

	$getNextSerialNumber = 0;
	$getNextSerialNumber = "SELECT ( IFNULL(MAX(serialNumber),0) + 1  ) serialNumber from $detailsTableName where transactionId=$master->id;";
	$nextserialNumber = $u->queryObject($getNextSerialNumber);
	if (is_array(($nextserialNumber))) {
		$serialNumber = $nextserialNumber[0]->serialNumber;
		foreach ($details as $row) {
			if ($row->serialNumber === "") {
				$row->serialNumber = $serialNumber;
				$serialNumber++;
			}

			if(isset($row->IMEIs) && count($row->IMEIs)>0){
				$imeis=$row->IMEIs;
				   foreach($imeis as $imei) {
					         if(! $imei->id){
								$imei->transactionId = $row->transactionId;
								$imei->serialNumber = $row->serialNumber;
								$imei->itemId= $row->itemId;
								//$imei->transactionDate='';   // DEFAULT TIMESTAMP
								if ($imei_index > 0)
									$imei_str .= ",";
									$imei_index++;	
								$imei_str .= getParams($imei);
							}
						} 
			} 

			if(isset($row->IMEIs))
			    unset($row->IMEIs);
			
				if ($index > 0)
				$str .= ",";
			$str .= getParams($row);
			$index++;
		}
		$insertimeis= "INSERT INTO $imeisDetailsTableName VALUES $imei_str"; 
		if (strlen($str) > 0)
			$updateDetails = "
				INSERT INTO $detailsTableName
				VALUES
				$str
				ON DUPLICATE KEY UPDATE
				transactionId= VALUES(transactionId),
				type = VALUES(type), 
				itemId = VALUES(itemId),
				promoId=  VALUES(promoId),
				quantity =VALUES(quantity),
				orgPrice = VALUES(orgPrice),
				overridenPrice = VALUES(overridenPrice) ; ";

		$str = "";
		$index = 0;
		$getNextSerialNumber = 0;
		$getNextSerialNumber = "SELECT ( IFNULL(MAX(serialNumber),0) + 1  ) serialNumber from $sundryTableName where transactionId=$master->id;";
		$nextserialNumber = $u->queryObject($getNextSerialNumber);
		if (is_array(($nextserialNumber))) {
			$serialNumber = $nextserialNumber[0]->serialNumber;
			foreach ($sundry as $row) {
				if ($row->serialNumber === "") {
					$row->serialNumber = $serialNumber;
					$serialNumber++;
				}
				if ($index > 0)
					$str .= ",";
				$str .= getParams($row);
				$index++;
			}
			if (strlen($str) > 0)
				$updateSundry = "
				INSERT INTO $sundryTableName 
				VALUES
				$str
				ON DUPLICATE KEY UPDATE
				transactionId= VALUES(transactionId),
				type = VALUES(type), 
				percent = VALUES(percent),
				amount=VALUES(amount);";


			$u->autocommit(FALSE);
			try {
				$u->beginTransaction();
				if (isset($updateMaster))
					if (!$u->rawQuery($updateMaster))
						throw new Exception($u->errno());
				if (isset($updateDetails))
					if (!$u->rawQuery($updateDetails))
						throw new Exception($u->errno());
				if (isset($deleteImeis))
					if (!$u->rawQuery($deleteImeis))
						throw new Exception($u->errno());			
				//  echo $imei_str; 
				if ($imei_str && strlen($imei_str)>10){
					    if(! (isset($imeiMaster->transactionId) && strlen($imeiMaster->transactionId)>0)){
							$imeiMaster->transactionId= $master->id;  
							if( ! ( $u->rawQuery("INSERT INTO $imeisTableName VALUES ". getParams($imeiMaster)) ) )
								throw new Exception($u->error() . getParams($imeiMaster) ); 
							
								
							// HERE
						}
					     if (!$u->rawQuery($insertimeis)) 
					    	throw new Exception($u->error() . $insertimeis); 
					}		
				if (isset($updateSundry))
					if (!$u->rawQuery($updateSundry))
						throw new Exception($u->errno());
				if (isset($deleteDetails))
					if (!$u->rawQuery($deleteDetails))
						throw new Exception($u->errno());
					
				if (isset($deleteSundry))
					if (!$u->rawQuery($deleteSundry))
						throw new Exception($u->errno());

				$u->commit();
				$response["status"] = true;
				$response["message"] = "$transactionType updated successfully!";
				echo json_encode($response);
			} catch (Exception $exception) {
				$u->rollback();
				$response["message"] = "Updation of " . $transactionType . " Failed! Error: " . $exception->getMessage();
				echo json_encode($response);
			}
		} else {
			$response["message"] = "Query for" . $transactionType . " Sundry Failed! Error: " . $u->errno();
			echo json_encode($response);
		}
	} else {
		$response["message"] = "Query for" . $transactionType . " Detail Failed! Error: " . $u->errno();
		echo json_encode($response);
	}
}


function updateSale($u, $master, $details, $sundry, $imeiMaster, $detailsDeleted, $sundryDeleted,$imeisDeleted)
{
	updateSaleOrPurchase($u, $master, $details, $sundry, $imeiMaster, $detailsDeleted, $sundryDeleted,$imeisDeleted, "sale");
}

function updatePurchase($u, $master, $details, $sundry, $imeiMaster, $detailsDeleted, $sundryDeleted,$imeisDeleted)
{
	updateSaleOrPurchase($u, $master, $details, $sundry, $imeiMaster, $detailsDeleted, $sundryDeleted,$imeisDeleted, "purchase");
}


function transferSaleOrPurchase($u, $accountId, $transactionId, $transactionType)
{
	global $response;
	if ($transactionType == "sale")
		$masterTableName = "sales";
	else
		$masterTableName = "purchase";

	$transfermaster = "UPDATE $masterTableName  set accountId= '" . $accountId . "'  WHERE id ='" . $transactionId . "';";
	if ($u->rawQuery($transfermaster)) {
		$response["status"] = true;
		$response["message"] = "$transactionType transferred successfully!";
	} else
		$response["message"] = "Transfer of " . $transactionType . " Failed! Error: " . $u->errno();
	echo json_encode($response);
}

function transferSale($u, $accountId, $transactionId)
{
	transferSaleOrPurchase($u, $accountId, $transactionId, "sale");
}

function transferPurchase($u, $accountId, $transactionId)
{
	transferSaleOrPurchase($u, $accountId, $transactionId, "purchase");
}


function updateReceiptOrPayment($u, $data, $transactionType)
{
	global $response;
	if ($transactionType == "receipt")
		$masterTableName = "receipts";

	else
		$masterTableName = "payments";

	$id = $data->id;
	$updateMaster =  getUpdateQuery($masterTableName, (array)$data, array("id", "accountId"), "id=$id");

	if ($u->rawQuery($updateMaster)) {
		$response["status"] = true;
		$response["message"] =  "$transactionType updated successfully!";
	} else
		$response["message"] = "Updation of " . $transactionType . " Failed! Error: " . $u->errno();
	echo json_encode($response);
}

function updateReceipt($u, $data)
{
	updateReceiptOrPayment($u, $data, "receipt");
}

function updatePayment($u, $data)
{
	updateReceiptOrPayment($u, $data, "payment");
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
	$imeisTableName= $tableName . "_imei";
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

function getNewPurchaseNumber($u)
{
	return getNewSaleOrPurchaseNumber($u, "purchase");
}

function getSaleOrPurchase($u, $transactionId, $transactionType)
{
	global $response;
	if ($transactionType == "sale") {
		$masterTableName = "sales";
		$detailsTableName = "sales_detail";
		$sundryTableName = "sales_sundry";
		$imeisTableName = 'sales_imei';
		$imeiDetailsTableName = 'sales_imei_details';
	} else {
		$masterTableName = "purchase";
		$detailsTableName = "purchase_detail";
		$sundryTableName = "purchase_sundry";
		$imeisTableName = 'purchase_imei';
		$imeiDetailsTableName = 'purchase_imei_details';
	}

	$getMaster = "SELECT  DATE_FORMAT(dateTimestamp, '%d-%m-%Y') as date, $masterTableName.* FROM $masterTableName WHERE id=$transactionId";

	$getAccountDetails = "SELECT
	IFNULL(CEIL(SUM(account_ledger.debit)),0) AS 'debit', 
	IFNULL(CEIL(SUM(account_ledger.credit)),0) AS 'credit',
	IFNULL(MAX(lastpayment.amount),0) AS 'lastPayment', 
	accounts.* FROM accounts
	LEFT JOIN 
	account_ledger 
	ON accounts.id = account_ledger.accountId
	LEFT JOIN 
	lastpayment
	ON accounts.id=lastpayment.accountId ";

	$getDetails = "SELECT units.unit as unitName,
			items.unitId as unit, 
			items.productType as productType, /*  FOR IMEI */ 
			items.name as name,
			items.printName as printName,
			details.quantity *  details.overridenPrice as amount, 
			details.* 
			FROM $detailsTableName details,items,units
			 WHERE details.transactionId=$transactionId
			 AND items.id=details.itemId AND items.unitId=units.id
			;";
     $getimeisMaster= "SELECT * FROM $imeisTableName WHERE transactionId=$transactionId"; 
     $getImeisDetails = "SELECT  * FROM $imeiDetailsTableName WHERE transactionId=$transactionId ORDER BY serialNumber;";

	$getSundry = "SELECT * FROM $sundryTableName WHERE transactionId=$transactionId";

	$master = $u->queryObject($getMaster);
	if (is_array($master)) {
		if (count($master) > 1)
			$response["message"] = "Query returned too many rows ";
		else if (count($master) < 1)
			$response["message"] = "Transaction does not exist";
		else {
			$getAccountDetails .= " WHERE accounts.id=" . $master[0]->accountId . ";";

			$accountDetails = $u->queryObject($getAccountDetails);
			if (is_array($accountDetails)) {
				if (count($accountDetails) > 1)
					$response["message"] = "Query returned too many rows ";
				else if (count($accountDetails) < 1)
					$response["message"] = "Account does not exist";
				else {

					$details = $u->queryObject($getDetails);
					if (is_array($details)) {
						$imeisMaster = $u->queryObject($getimeisMaster);
						if(is_array($imeisMaster)){
							/// IMEI DETILS
							$imeis = $u->queryObject($getImeisDetails);
							if (is_array($imeis)) {
									foreach($details as $detail){
										$sno=$detail->serialNumber;
										foreach($imeis as $imei){
											if($imei->serialNumber== $sno){
												if(!isset($detail->IMEIs))
												$detail->IMEIs=[];
												array_push($detail->IMEIs,$imei); 	
											}
										}
									}
							}

						 }		
							
						$sundry = $u->queryObject($getSundry);
						if (is_array($sundry)) {

							$response["status"] = true;
							$response["party"] = $accountDetails;
							$response["master"] = $master;
							$response["detail"] = $details;
							$response["sundry"] = $sundry;
							$response["imeiMaster"]=  $imeisMaster;
						} else
							$response["message"] = "Query for Discount/Tax .  Failed! Error: " . $u->errno();
					} else
						$response["message"] = "Query for transaction details.Failed! Error: " . $u->errno();
				}
			} else
				$response["message"] = "Query for Account Failed! Error: " . $u->errno();
		}
	} else
		$response["message"] = "Query for Transaction Failed! Error: " . $u->errno();
	echo json_encode($response);
}

function getSale($u, $transactionId)
{
	getSaleOrPurchase($u, $transactionId, "sale");
}

function getPurchase($u, $transactionId)
{
	getSaleOrPurchase($u, $transactionId, "purchase");
}

function getSaleOrPurchaseList($u, $fromDate, $toDate, $transactionType)
{
	global $response;
	if ($transactionType == "sale") {
		$masterTableName = "sales";
		$detailsTableName = "sales_detail";
	} else {
		$masterTableName = "purchase";
		$detailsTableName = "purchase_detail";
	}
	$getMasterDetail = "SELECT  
		c.id 'accountId',
    	c.name 'accountName',
        dateTimestamp 'date',
		a.id , 
        b.quantity, b.overridenPrice,
        ifnull(d.name,'?')'itemName'
    	from 
        $masterTableName a 
        LEFT JOIN  $detailsTableName b
        on a.id = b.transactionId
        LEFT JOIN  accounts c 
        on a.accountId=c.id
        LEFT JOIN  items d
        on b.itemid=d.id
        where   DATE_FORMAT(a.dateTimestamp,'%Y-%m-%d')  between  '$fromDate'
        and   '$toDate' 
        order by a.dateTimestamp desc, c.name, b.serialNumber;";
	$data = $u->queryObject($getMasterDetail);
	if (is_array($data)) {

		$response["status"] = true;
		$response["data"] = $data;
	} else
		$response["message"] = "Query for Transaction Failed! Error: " . $u->errno();

	echo json_encode($response);
}

function getSaleList($u, $fromDate, $toDate)
{
	getSaleOrPurchaseList($u, $fromDate, $toDate, "sale");
}

function getPurchaseList($u, $fromDate, $toDate)
{
	getSaleOrPurchaseList($u, $fromDate, $toDate, "purchase");
}

function getSaleOrPurchaseReturnList($u, $fromDate, $toDate, $type, $transactionType)
{
	global $response;
	if ($transactionType == "sale") {
		$masterTableName = "sales";
		$detailsTableName = "sales_detail";
	} else {
		$masterTableName = "purchase";
		$detailsTableName = "purchase_detail";
	}
	$getMasterDetail = "SELECT  
		c.id 'accountId',
    	c.name 'accountName',
        dateTimestamp 'date',
		a.id , 
        b.quantity, (b.overridenPrice * quantity) total,
        ifnull(d.name,'?')'itemName',
		substr('$transactionType',1,4) 'type'
    	from 
        $masterTableName a 
        LEFT JOIN  $detailsTableName b
        on a.id = b.transactionId
        LEFT JOIN  accounts c 
        on a.accountId=c.id
        LEFT JOIN  items d
        on b.itemid=d.id
        where   DATE_FORMAT(a.dateTimestamp,'%Y-%m-%d')  between  '$fromDate'
        and   '$toDate' 
		and b.type=$type
        order by a.dateTimestamp desc, c.name, b.serialNumber;";
	$data = $u->queryObject($getMasterDetail);
	if (is_array($data)) {

		$response["status"] = true;
		$response["data"] = $data;
	} else
		$response["message"] = $getMasterDetail . "Query for Transaction Failed! Error: " . $u->errno();

	echo json_encode($response);
}


function getSaleReturnList($u, $fromDate, $toDate, $type)
{
	getSaleOrPurchaseReturnList($u, $fromDate, $toDate, $type, "sale");
}

function getPurchaseReturnList($u, $fromDate, $toDate, $type)
{
	getSaleOrPurchaseReturnList($u, $fromDate, $toDate, $type, "purchase");
}


function getSaleOrPurchaseImeiList($u, $fromDate, $toDate, $transactionType)
{
	global $response;
	if ($transactionType == "sale"){ 
		$masterTableName = "sales_imei";
	    $masterDetailsTableName = "sales_imei_details";
	}
	 else {
		$masterTableName = "purchase_imei"; 
	    $masterDetailsTableName = "purchase_imei_details";
	}
	
	
	$getMasterDetail = "SELECT  
		b.imei1 , 
		b.imei2 , 
        ifnull(c.name,'?') 'itemName' ,
		a.name accountName,
		a.contactNumber phoneNumber ,
		a.aadharNumber aadharNumber,
		a.transactionDate
    	from 
        $masterTableName a 
        LEFT JOIN $masterDetailsTableName b
		ON a.transactionId = b.transactionId
		LEFT JOIN  items c
        on b.itemid=c.id 
        where   DATE_FORMAT(a.transactionDate,'%Y-%m-%d')  between  '$fromDate'
        and   '$toDate' 
        order by a.transactionDate desc, a.name;";
	$data = $u->queryObject($getMasterDetail);
	if (is_array($data)) {
		$response["status"] = true;
		$response["data"] = $data;
	} else
		$response["message"] = "Query for imei Failed! Error: " . $u->errno() . $getMasterDetail;

	echo json_encode($response);
}

function getSaleImeiList($u, $fromDate, $toDate)
{
	getSaleOrPurchaseImeiList($u, $fromDate, $toDate, "sale");
}

function getPurchaseImeiList($u, $fromDate, $toDate)
{
	getSaleOrPurchaseImeiList($u, $fromDate, $toDate, "purchase");
}






function getReceiptOrPayment($u, $condition, $transactionType)
{
	global $response;
	if ($transactionType == "receipt")
		$masterTableName = "receipts";
	else
		$masterTableName = "payments";

	$getData = "SELECT  
	a.id 
	,a.accountId 
	,a.entryDate
	,a.transactionDate
	,mode 'codeOfmode'
	,case  when mode = 0 then 'Cash'  when mode = 1 then 'Bank' when mode = 2 then 'Cheque' when a.mode = 3 then 'Waive off' end as 'mode'
	,a.amount 
	,IFNULL(a.remarks,'') remarks
	,b.name
	,b.printName
	,b.address
	,b.mobile
	from  $masterTableName a 
	left join accounts b 
	ON a.accountid = b.id WHERE  $condition  ORDER by a.transactionDate, a.accountId;";
	$data = $u->queryObject($getData);

	if (is_array($data)) {
		$response["status"] = true;
		$response["data"] = $data;
	} else
		$response["message"] = "Query for " . $transactionType . " Failed! Error: " . $u->errno();
	echo json_encode($response);
}

function getReceipt($u, $condition)
{
	getReceiptOrPayment($u, $condition, "receipt");
}

function getPayment($u, $condition)
{
	getReceiptOrPayment($u, $condition, "payment");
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
