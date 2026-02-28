<?php
if(!function_exists('activeMenu')){
	
	function activeMenu($route)
	{

	return
	service('uri')->getSegment(1) == $route ? 'active' : '';
	}
}

?>