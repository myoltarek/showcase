<?php

define('USER_AVATAR_PATH','user/');
define('DOCTOR_AVATAR_PATH','doctor/');
define('LOGO_PATH','logo/');
define('GENDER',[1=>'Male',2=>'Female',3=>'Others']);
define('STATUS',[1=>'Active',2=>'Inactive']);
define('STATUS_LABEL',[
    1=>'<span class="badge badge-sm badge-success">Active</span>',
    2=>'<span class="badge badge-sm badge-danger">Inctive</span>'
]);
define('DAY',[
    'Saturday'  => 'Saturday',
    'Sunday'    => 'Sunday',
    'Monday'    => 'Monday',
    'Tuesday'   => 'Tuesday',
    'Wednesday' => 'Wednesday',
    'Thursday'  => 'Thursday',
    'Friday'    => 'Friday'
]);

define('DATA_ORDERING',[
    'asc'=>'Ascending',
    'desc'=>'Descending',
]);
define('CORPORATE_CLIENT',[
    1=>'Yes',
    2=>'N/A',
]);
define('EXPORT_TYPE',[
    'csv'=>'CSV',
    'xlsx'=>'XLSX'
]);
define('UNAUTORIZED_BLOCK','Unauthorized Block!');
define('MONTH',[
    1=>'January',
    2=>'February',
    3=>'March',
    4=>'April',
    5=>'May',
    6=>'June',
    7=>'July',
    8=>'August',
    9=>'September',
    10=>'October',
    11=>'November',
    12=>'December'
]);
define('PAYMENT_METHODS',[
    1=>'Cash On Delivery',
    2=>'bKash',
    3=>'Nagad',
    4=>'Bank Transfer',
]);
define('CUSTOMER_TYPE',[
    1=>'New',
    2=>'Repeat',
    3=>'VIP',
]);
define('CALL_TYPE',[
    1=>'Inbound',
    2=>'Outbound',
    3=>'Telesales',
    4=>'Sales Followup',
    5=>'Complain Followup',
    6=>'Query Followup',
    7=>'Others',
]);
define('QUERY_TYPE',[
    1=>'Sales Query',
    2=>'Complain',
    3=>'Order',
    4=>'Interested for Future Order',
    5=>'Others',
]);
define('LOYALTY',[
    1=>'Loyal',
    2=>'Risk',
]);
define('CALL_STATUS',[
    1=>'Sucessfull',
    2=>'Unsucessfull',
    3=>'Phone Off',
    4=>'No Answer',
    5=>'Busy',
    6=>'Prank Call',
    7=>'Invalid Number',
]);

define('LOCATION_WITH_AREA',[
    1=>'Inside Dhaka City',
    2=>'Outside Dhaka City',
]);
define('SOURCE',[
    1=>'Customer Reference',
    2=>'Website',
    3=>'Facebook',
    4=>'Instagram',
    5=>'Whatsapp',
    6=>'Ecommerce',
]);

define('ORDER_STATUS',[
    1=>'Pending',
    2=>'Processing',
    3=>'Delivered',
    4=>'Cancelled',
    5=>'Returned',
    6=>'Completed',
    7=>'Refunded',
]);

if (!function_exists('patient_id')) {
    function patient_id(){
        $time = substr(time(),4,6);
        $rand = substr(rand(),0,6);
        return $time.$rand;
    }
}

if (!function_exists('customer_id')) {
    function customer_id()
    {
        $random   = strtoupper(substr(uniqid(), -6));

        return 'FF-' . $random;
    }
}


if (!function_exists('set_page_data')) {
    function set_page_data($site_title,$title){
        return view()->share(['site_title'=>$site_title,'title'=>$title]);
    }
}

if (!function_exists('table_checkbox')) {
    function table_checkbox($row_id){
        return '<div class="form-checkbox">
            <input type="checkbox" class="form-check-input select_data" id="checkbox-'.$row_id.'" value="'.$row_id.'" onClick="select_single_item('.$row_id.')">
            <label class="form-check-label" for="checkbox-'.$row_id.'"></label>
        </div>';
    }
}

if (!function_exists('table_image')) {
    function table_image($path,$image,$name){
        return $image ? "<img src='".asset('/')."uploads/".$path.$image."' alt='".$name."' style='width:40px;'/>"
        : "<img src='".asset('/')."img/default.svg' alt='Default Image' style='width:40px;'/>";
    }
}

if (!function_exists('user_image')) {
    function user_image($gender,$path,$image,$name,$class = null){
        if ($image){
            return '<img src="'.asset('/').'uploads/'.$path.'/'.$image.'" alt="'.$name.'" style="width:50px" class="'.$class.'">';
        }else{
            $img = $gender == '1' ? 'male' : 'female';
            return '<img src="'.asset('/').'img/'.$img.'.svg" alt="'.$name.'" style="width:50px;">';
        }
    }
}

if (!function_exists('change_status')) {
    function change_status(int $id,int $status,string $name = null){
        return $status == 1 ? '<span class="badge badge-success change_status" data-id="' . $id . '" data-name="' . $name . '" data-status="2" style="cursor:pointer;">Active</span>' :
        '<span class="badge badge-danger change_status" data-id="' . $id . '" data-name="' . $name . '" data-status="1" style="cursor:pointer;">Inactive</span>';
    }
}

if (!function_exists('tooltip')) {
    function tooltip($title,$direction = 'top'){
        return 'data-toggle="tooltip" data-placement="'.$direction.'" title="'.$title.'"';
    }
}


if (!function_exists('relation_data')) {
    function relation_data($query,$data){
        return $query ? $data : 'N/A';
    }
}

if (!function_exists('validPhoneNumber')) {
    function validPhoneNumber($phoneNumber){
        // Remove all non-digits
        $data = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Remove country code 88 from beginning
        if (strpos($data, '88') === 0) {
            $data = substr($data, 2);
        }

        // If number does not start with 0, add 0
        if (strpos($data, '0') !== 0) {
            $data = '0' . $data;
        }

        return $data;
    }
}

