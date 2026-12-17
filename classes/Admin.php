<?php
// Спільна частина сторінки адміністрування (користувачі та заводи)
class Admin extends App {

	function getRoleNames()
	{
		return array('superadmin'=>'Супер-адмін', 'admin'=>'Адмін заводу', 'user'=>'Користувач');
	}

	// Користувачі, якими може керувати поточний користувач: супер-адмін - усіма, адмін заводу - користувачами свого заводу (крім супер-адмінів)
	function getUsers()
	{
		$sql = "SELECT u.`id`, u.`name`, u.`is_group`, u.`role`, u.`plant_id`, p.`name` AS plant_name,
				(SELECT GROUP_CONCAT(p2.`name` ORDER BY p2.`name` SEPARATOR ', ') FROM `user_plants` up JOIN `plants` p2 ON p2.`id` = up.`plant_id` WHERE up.`user_id` = u.`id`) AS extra_plants
			FROM `users` u LEFT JOIN `plants` p ON p.`id` = u.`plant_id`";
		if($this->isSuper())
			return (array)$this->db->getArray($sql." ORDER BY u.`is_group`, u.`name`");
		$me = $this->getUser();
		if(!$me['edit_plants'])
			return array();
		$in = implode(',', array_fill(0, count($me['edit_plants']), '?'));
		return (array)$this->db->getArray($sql." WHERE u.`plant_id` IN ($in) AND u.`role` <> 'superadmin' ORDER BY u.`is_group`, u.`name`", $me['edit_plants']);
	}

	function getPlantsAdmin()
	{
		return (array)$this->db->getArray("SELECT p.`id`, p.`name`,
				(SELECT COUNT(*) FROM `floors` f WHERE f.`plant_id` = p.`id`) AS floors,
				(SELECT COUNT(*) FROM `device` d JOIN `floors` f ON f.`id` = d.`floor` WHERE f.`plant_id` = p.`id`) AS devices,
				(SELECT COUNT(*) FROM `users` u WHERE u.`plant_id` = p.`id`) AS users
			FROM `plants` p ORDER BY p.`name`");
	}

	// Користувача може змінювати супер-адмін, а адмін заводу - лише не-супер-адмінів свого заводу
	function canManageUser($u)
	{
		if($this->isSuper())
			return true;
		$me = $this->getUser();
		return $u['role'] !== 'superadmin' && in_array((int)$u['plant_id'], $me['edit_plants'], true);
	}

	function assignAdmin($tpl)
	{
		$tpl->assign("users", $this->getUsers());
		$tpl->assign("plantsAdmin", $this->isSuper() ? $this->getPlantsAdmin() : array());
		$tpl->assign("roleNames", $this->getRoleNames());
		$tpl->assign("isSuper", $this->isSuper());
		$me = $this->getUser();
		$tpl->assign("meIds", $me['row_ids']);
		$tpl->assign("ldapOn", Ldap::enabled());
		$tpl->assign("myGroups", Ldap::enabled() ? Ldap::groupsOf(USER) : array());
	}

	// Відповідь AJAX-дії: повідомлення та оновлена сторінка адміністрування
	protected function respondAdmin($message)
	{
		$this->assignAdmin($this->tpl);
		echo json_encode(array("message"=>$message, "main"=>$this->tpl->fetch('include/admin.tpl')));
	}
}
