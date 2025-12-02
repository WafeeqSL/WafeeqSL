<?php
// temporary prevent team register by redirecting
	$lang = $obj_lg->GETLANG();	
	$redirect_url = "https://wafeeq.com/{$lang}/register-choose";
	header("Location: $redirect_url");
	exit;
	// end of redirection code
	view::readfile($pagename);
	view::replace("[language]", $obj_lg->GETLANG());
	view::replace("[lang]",         $obj_lg->GETLANG());
	view::replacepage($pagename, $obj_lg, 50);
	$msg			= "";		$job   				= "";
	$email 			= "";		$brief 				= "";
	$password 		= "";		$facebook 			= "";
	$name			= "";		$twitter			= "";
	$mobile			= "";		$instagram			= "";
	$whatsapp		= "";		$youtube			= "";
	$_html_categories		= '';
	$res_cat        = $obj_db->get('categories',"*",array('id',">",0));
	foreach($res_cat->results() as $row_cat)
	{
		$cat_name 		= ($obj_lg->GETLANG() == "en") ? $row_cat->name_en : $row_cat->name_ar;
	
		$_html_categories	.= '<label class="contain_check contain_check_small">' . $cat_name;
		$_html_categories	.= '<input type="checkbox" name="categories[]" value="'.$row_cat->id.'" />';
		$_html_categories	.= '<span class="checkmark"></span>';
		$_html_categories	.= '</label>';
		
	}

	if(isset($_POST['save'])){
		if($_POST['save'] && $_POST['register'] == "save" ){
			$name				 = strip_tags($_POST['name']);
			$mobile				 = strip_tags($_POST['mobile']);
			$email				 = strip_tags($_POST['email']);
			$password 		 	 = md5(strip_tags($_POST['password']));

			$facebook		= strip_tags($_POST['facebook']);
			$twitter		= strip_tags($_POST['twitter']);
			$instagram		= strip_tags($_POST['instagram']);
			$youtube		= strip_tags($_POST['youtube']);
			$whatsapp		= strip_tags($_POST['whatsapp']);
			$brief			= strip_tags($_POST['brief']);
			$job			= strip_tags($_POST['job']);

			$radio_question_1	= (isset($_POST["radio_question_1"])) ? strip_tags( $_POST['radio_question_1'] ) : "0";
			$radio_question_2	= (isset($_POST["radio_question_2"])) ? strip_tags( $_POST['radio_question_2'] ) : "0";
			$radio_question_3	= (isset($_POST["radio_question_3"])) ? strip_tags( $_POST['radio_question_3'] ) : "0";

			$categories			= (isset($_POST["categories[]"])) ? $_POST['categories[]'] : "0";
			$result_register    = $obj_db->get('teams',"*",array('email',"=",$email));
			if($result_register->count() > 0){
				$msg   = "<p class='err_p'>" . $obj_lg->get('team-register-10') . "</p>";
			}else{

				$result_register     = $obj_db->get('teams',"*",array('mobile',"=",$mobile));
				if($result_register->count() > 0){
					$msg   = "<p class='err_p'>" . $obj_lg->get('team-register-11') . "</p>";
				}else{

					$image	= "";
					if (! ($_FILES['imgprofile']['name'] == "")){
						$path  =  upload::UploadImagePath( $_FILES['imgprofile'] , "uploads/teams/");
						if($path == "error002"){
							$img_err = "The image you try to upload is too large try another one. err002";
							$path = "";
						}
						elseif($path == "error001"){
							$img_err = "The image you try to upload is not valid,try another one. err001";
							$path = "";
						}else{
						  $image = str_replace("../","",$path) ;
						}
					}

						$params  = [
							"categories"	=> $categories,
							"certification"	=> "",
							"skills"		=> "",
							"address"		=> "",
							"name_en"		=>  $name,
							"name_ar"		=>  $name,
							"email"			=>  $email,
							"mobile"		=>  $mobile,
							"password"  	=>  $password,
							"facebook"  	=>  $facebook,
							"twitter"  		=>  $twitter,
							"youtube"  		=>  $youtube,
							"whatsapp"  	=>  $whatsapp,
							"instagram"		=>  $instagram,
							"brief_en"  	=>  $brief,
							"brief_ar"  	=>  $brief,
							"job_en"  		=>  $job,
							"job_ar"  		=>  $job,
							"image"			=>  $image,
						];
						
						$res_teams    = $obj_db->insert('teams', $params );
						if($res_teams == true){
							$row_teams  = $obj_db->get('teams',"*",array('email',"=",$email));
							$row_teams	= $row_teams->first();

							$params = [
								"team_id"				=> $row_teams->id,
								"question_id"		=> "1",
								"answer_choose_id" 	=> $radio_question_1,
							];
							$res_teams_q    = $obj_db->insert('teams_answer_questions', $params );
							
							$params = [
								"team_id"				=> $row_teams->id,
								"question_id"		=> "2",
								"answer_choose_id" 	=> $radio_question_2,
							];
							$res_teams_q    = $obj_db->insert('teams_answer_questions', $params );
							
							$params = [
								"team_id"				=> $row_teams->id,
								"question_id"		=> "3",
								"answer_choose_id" 	=> $radio_question_3,
							];
							$res_teams_q    = $obj_db->insert('teams_answer_questions', $params );
							
							$_SESSION['userdata_team'] = $row_teams;
							header("Location: ".URL_HOST_Team);
							exit();
						}
				}
			}
		}
	}

	view::replace("[msg]" , 		$msg);
	view::replace("[email]" , 		$email);
	view::replace("[password]" , 	$password);
	view::replace("[name]" , 		$name);
	view::replace("[mobile]" , 		$mobile);
	view::replace("[job]" , 		$job);
	view::replace("[brief]" , 		$brief);
	view::replace("[facebook]" , 	$facebook);
	view::replace("[twitter]" , 	$twitter);
	view::replace("[instagram]" , 	$instagram);
	view::replace("[youtube]" , 	$youtube);
	view::replace("[html_categories]" , 	$_html_categories);
	view::replace("[whatsapp]" , 	$whatsapp);
	//
	view::replace("[pagename]",         $pagename);
	view::display();
?>
