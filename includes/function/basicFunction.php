<?php 

	function convertRole($role){
		if ($role == '1*0#0*') {
			# this is for the admin
			echo "System Administrator";
		}
		elseif ($role == '0*#33#') {
			# this is for the staffs
			echo "Revenue";
		}
		elseif ($role == '0*#*1#') {
			# this is for the staffs
			echo "cashier";
		}
		elseif ($role == '0*##1#') {
			# this is for the staffs
			echo "Finance";
		}
		elseif ($role == '0*#44#') {
			# this is for the staffs
			echo "Works";
		}
		elseif ($role == '0*#00#') {
			# this is for the staffs
			echo "Staff";
		}
		elseif ($role == '0*0*1#') {
			# this is for the staffs
			echo "Audit";
		}
		else{
			# this is for students
			echo "Staff";
		}
	}


	function encryptPassword($password){
		if ($password != '') {
			# this will replace the actual password with this *****
			echo "**********";
		}
	}

?>