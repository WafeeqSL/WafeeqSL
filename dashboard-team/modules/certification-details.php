<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 50);
$msg = "";

$html_more_details = '';
$params = explode("/" , $_GET["url"]);
$request_id = $params[count($params) - 1];

$arr_cols = [
	"id"			=> "certification-details-1",
	"name_en"		=> "certification-details-2",
	"name_ar"		=> "certification-details-3",
	"image"			=> "certification-details-4",
	"team_id"		=> "certification-details-5",
	"is_active"		=> "certification-details-6",
	"datecreated"	=> "certification-details-7",
	"dateupdated"	=> "certification-details-8",
];

$obj_row = $obj_db->get('team_certification',"*",array('id',"=",$request_id));
if($obj_row->count() > 0){
	$row = $obj_row->first();

	// Check if certificate belongs to this team
	if($row->team_id != $obj_user->id) {
		$html_more_details = '<div class="alert alert-danger" style="border-radius: 8px; border-left: 4px solid #dc3545; background: #f8d7da; color: #721c24; padding: 20px; margin: 20px 0;"><i class="fa fa-exclamation-triangle" style="margin-right: 10px;"></i>Access denied. This certificate does not belong to your team.</div>';
	} else {
		$html_more_details .= '<div class="row">';
		$html_more_details .= '<div class="col-md-12">';
		$html_more_details .= '<div class="shadow-reset bg-card" style="border-radius: 8px; padding: 0; overflow: hidden;">';
		// RTL support for header
		$header_align = ($obj_lg->GETLANG() == "ar") ? "text-align: right; direction: rtl;" : "text-align: left; direction: ltr;";
		$header_icon_margin = ($obj_lg->GETLANG() == "ar") ? "margin-left: 10px;" : "margin-right: 10px;";

		$html_more_details .= '<div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; margin: 0; border: none; ' . $header_align . '">';
		$html_more_details .= '<h4 style="margin: 0; font-weight: 600; font-size: 1.3rem;"><i class="fa fa-certificate" style="' . $header_icon_margin . '"></i>Certificate Details</h4>';
		$html_more_details .= '</div>';
		$html_more_details .= '<div class="card-body" style="padding: 30px; background: #fff;">';

		$i = 1;
		foreach($arr_cols as $k => $col_name){
			$col_val = $row->$k;

			// Special handling for specific fields
			if($k == "image"){
				if($row->$k != ""){
					$col_val = "<img class='img-output' src='../".$row->$k."' style='max-width: 200px; border: 1px solid #ddd; padding: 5px;' />";
				} else {
					$col_val = "<span class='text-muted'>No image uploaded</span>";
				}
			}
			else if($k == "is_active"){
				$col_val = ($row->$k == "1") ?
					"<span class='badge badge-success'>Active</span>" :
					"<span class='badge badge-warning'>Inactive</span>";
			}
			else if($k == "team_id"){
				// Get team name
				$team_result = $obj_db->get('teams', '*', array('id', '=', $row->$k));
				if($team_result && $team_result->count() > 0) {
					$team = $team_result->first();
					$team_name = ($obj_lg->GETLANG() == "en") ? $team->name_en : $team->name_ar;
					$col_val = $team_name . " (ID: " . $row->$k . ")";
				}
			}

			if($i == 1){
				$html_more_details .= '<div class="row" style="margin-bottom:25px;">';
			}

			$html_more_details .= '<div class="col-md-6" style="margin-bottom: 25px;">';
			$html_more_details .= '<div class="form-group">';
			// Check if Arabic language for RTL alignment
			$text_align = ($obj_lg->GETLANG() == "ar") ? "text-align: right; direction: rtl;" : "text-align: left; direction: ltr;";
			$icon_margin = ($obj_lg->GETLANG() == "ar") ? "margin-left: 5px;" : "margin-right: 5px;";
			$border_side = ($obj_lg->GETLANG() == "ar") ? "border-right: 4px solid #667eea;" : "border-left: 4px solid #667eea;";

			$html_more_details .= '<label class="control-label" style="color: #555; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px; ' . $text_align . '"><i class="fa fa-info-circle" style="' . $icon_margin . ' color: #667eea;"></i>' . $obj_lg->get($col_name) . '</label>';
			$html_more_details .= '<div class="form-control-static" style="background: #f8f9fa; padding: 12px 15px; border-radius: 5px; ' . $border_side . ' min-height: 45px; display: flex; align-items: center; font-size: 1rem; color: #333; ' . $text_align . '">' . $col_val . '</div>';
			$html_more_details .= '</div>';
			$html_more_details .= '</div>';

			if($i == 2){
				$html_more_details .= '</div>';
				$i = 0;
			}
			$i++;
		}

		if($i == 2){
			$html_more_details .= '<div class="col-md-6"></div></div>';
		}

		$html_more_details .= '</div>'; // card-body
		// RTL support for buttons
		$button_direction = ($obj_lg->GETLANG() == "ar") ? "direction: rtl;" : "direction: ltr;";
		$back_icon_margin = ($obj_lg->GETLANG() == "ar") ? "margin-left: 5px;" : "margin-right: 5px;";
		$edit_icon_margin = ($obj_lg->GETLANG() == "ar") ? "margin-left: 5px;" : "margin-right: 5px;";
		$back_arrow = ($obj_lg->GETLANG() == "ar") ? "fa-arrow-right" : "fa-arrow-left";

		$html_more_details .= '<div class="card-footer" style="background: #f8f9fa; padding: 20px; border-top: 1px solid #e9ecef; text-align: center; ' . $button_direction . '">';
		$html_more_details .= '<div class="btn-group" role="group">';
		$html_more_details .= '<a href="'.$obj_lg->GETLANG().'/certification" class="btn btn-secondary" style="padding: 10px 20px; border-radius: 5px 0 0 5px; font-weight: 500;"><i class="fa ' . $back_arrow . '" style="' . $back_icon_margin . '"></i>Back to Certificates</a>';
		$html_more_details .= '<a href="'.$obj_lg->GETLANG().'/certification-edit/'.$request_id.'" class="btn btn-primary" style="padding: 10px 20px; border-radius: 0 5px 5px 0; font-weight: 500; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;"><i class="fa fa-edit" style="' . $edit_icon_margin . '"></i>Edit Certificate</a>';
		$html_more_details .= '</div>';
		$html_more_details .= '</div>';
		$html_more_details .= '</div>'; // card
		$html_more_details .= '</div>'; // col-md-12
		$html_more_details .= '</div>'; // row
	}
} else {
	$html_more_details = '<div class="alert alert-danger" style="border-radius: 8px; border-left: 4px solid #dc3545; background: #f8d7da; color: #721c24; padding: 20px; margin: 20px 0;"><i class="fa fa-exclamation-triangle" style="margin-right: 10px;"></i>Certificate not found.</div>';
}

view::replace("[html_more_details]", $html_more_details);
view::replace("[msg]", $msg);
view::replace("[certification-details-title]", "Certificate Details");
view::replace("[certification-details-subtitle]", "View detailed information about this certificate");
view::replace("[pagename]", $pagename."/".$request_id);
view::display();
?>