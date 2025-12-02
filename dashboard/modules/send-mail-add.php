<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$subject 	= "";	$message 	= "";
$emails		= "";	$metting_password = "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		$arr_get_emails = [];
		if(!empty($_POST['emails'])){
			foreach($_POST['emails'] as $selected){
			  $arr_get_emails[] = $selected;
			}
		}

		$subject     	= strip_tags($_POST['subject']);
		$message     	= strip_tags($_POST['message']);

	    $params = [
        	"subject"      	=> $subject,
        	"message"      	=> $message,
			"emails"	  	=> implode(',', $arr_get_emails),
	    ];

		$result     	 = $obj_db->insert('mails', $params);
		$msg  	    	 = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('send-mail-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('send-mail-add-11') ."</label>";
		foreach($arr_get_emails as $email){
			$row_user       = $obj_db->get('users',"*",array('email',"=",$email));
			if($row_user->count() > 0 ){
				$row_user		= $row_user->first();
				$r_email = email::sendMessageStudent($row_user->name." ".$row_user->lastname, $row_user->email, $message , $subject );
			}
		}
		
		if($result == true){
			$subject = "";
			$message = "";
		}
	}
}

$res_users       = $obj_db->get('users',"*",array('id',">","0"));
$arr_users          = $res_users->results();
$html_users  = "";
if(count( $arr_users ) > 0){
  foreach(  $arr_users as $row ){
	if($row->email != ""){
		$html_users .= '<label class="contain_check" style="margin: 5px;  max-width: 278px; display: inline-block;">'  . $row->email;
		$html_users .= '<input type="checkbox" value="' . $row->email . '" name="emails[]">';  // checked="checked"
		$html_users .= '<span class="checkmark"></span>';
		$html_users .= '</label>';
	}
    
  }
}

view::replace("[subject]",     		$subject);
view::replace("[message]",     		$message);
view::replace("[msg]",         		$msg);
view::replace("[img_err]",     		$img_err);
view::replace("[html_users]",     	$html_users);

view::replace("[pagename]",    		$pagename);
view::display();
?>
