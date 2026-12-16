<?php
class AppHome {
	protected $db = null;
	public $debug = false;		// Debug mode	
	protected $tpl = null;

	public function __construct()
	{
		if ($this->db === null) 
			$this->ConnectDB(s,u,p,b);	
		if ($this->tpl === null) 
			$this->ConnectTPL();	
	}
	
	public function DB()
	{	
		if ($this->db == null) return $this->ConnectDB();	
		else return $this->db;
	}
	public function ConnectDB($s=false,$u=false,$p=false,$b=false)
	{
		$this->db = ADONewConnection('mysql');

		if ($this->db->Connect(base64_decode($s),base64_decode($u),base64_decode($p),base64_decode($b))) {
		  	$this->db->SetFetchMode(ADODB_FETCH_ASSOC);
		  	$this->db->Execute ("SET NAMES 'UTF8'");
		  	$this->db->Execute ("SET CHARACTER SET UTF8");
			$this->db->debug = $this->debug;
			
			return $this->db;
		} 
		else 
			return false;
	}
	public function ConnectTPL()
	{
		$this->tpl = new Smarty;
		$this->tpl->debugging = false;
		$this->tpl->template_dir = 'templates';
		$this->tpl->compile_dir = 'templates_c';
		$this->tpl->assign('templates', 'templates');

		return $this->tpl;
	}
	
	function login()
	{
		if(USER !='' && in_array(USER,array('hyya5002','pevi5001'))) {
			return true;
		}else 
			return false;
	}
	
	function validInputData($data=false, $type=false) // n number/v varchar /d date /fd formatted date
	{
		if($type =='v')
			$data = trim( addslashes(stripslashes( strip_tags($data)) ) );
		elseif($type =='d'){
			$data = preg_replace("/[^\d-:. ]/", '', $data);
			$data = date('Y-m-d H:i:s',strtotime($data));
		}elseif($type =='df'){
			$data = preg_replace("/[^\d-:. ]/", '', $data);
			$data = date('Y-m-d',strtotime($data));
		}else
			$data = preg_replace("/[^,.\-0-9]/", '', $data);

		return $data;
	}
	function getSites(){
		echo "Hello";
	}
}
?>