<?php
// Групи Active Directory для поточного користувача (через PHP LDAP).
//
// Налаштування (константи в include/init.php або іншому підключеному файлі конфігурації):
//   LDAP_HOST  - сервер, напр. 'ldap://dc.example.local' або 'ldaps://dc.example.local'
//   LDAP_PORT  - порт (необов'язково, типово 389 / 636 для ldaps)
//   LDAP_BASE  - корінь пошуку, напр. 'DC=example,DC=local'
//   LDAP_USER  - службовий обліковий запис для читання AD (UPN або DN)
//   LDAP_PASS  - його пароль
// Якщо LDAP_HOST не задано або розширення ldap відсутнє - групи просто не використовуються.
class Ldap {
	public static $mock = null;			// лише для тестів: підміна списку груп
	public static $lastError = '';

	public static function enabled()
	{
		return self::$mock !== null || (defined('LDAP_HOST') && LDAP_HOST != '' && function_exists('ldap_connect'));
	}

	// Логін без домену: DOMAIN\user і user@domain -> user
	public static function shortLogin($login)
	{
		$login = (string)$login;
		if(($p = strrpos($login, '\\')) !== false)
			$login = substr($login, $p + 1);
		if(($p = strpos($login, '@')) !== false)
			$login = substr($login, 0, $p);
		return trim($login);
	}

	// Імена груп користувача (з урахуванням вкладених груп), у нижньому регістрі
	public static function groupsOf($login)
	{
		if(self::$mock !== null)
			return array_map('mb_strtolower', self::$mock);
		if(!self::enabled() || $login === '')
			return array();

		// кеш у сесії на 10 хвилин, щоб не ходити в AD на кожен запит
		$key = 'leomap_groups_'.md5($login);
		if(session_status() === PHP_SESSION_NONE && !headers_sent())
			@session_start();
		if(session_status() === PHP_SESSION_ACTIVE){
			if(isset($_SESSION[$key]) && $_SESSION[$key]['t'] > time() - 600){
				$cached = $_SESSION[$key]['g'];
				session_write_close();
				return $cached;
			}
		}
		$groups = self::query($login);
		if(session_status() === PHP_SESSION_ACTIVE){
			if($groups !== false)
				$_SESSION[$key] = array('t'=>time(), 'g'=>$groups);
			session_write_close();
		}
		return $groups === false ? array() : $groups;
	}

	// false - помилка зв'язку з AD
	protected static function query($login)
	{
		self::$lastError = '';
		$port = defined('LDAP_PORT') ? (int)LDAP_PORT : (stripos(LDAP_HOST, 'ldaps') === 0 ? 636 : 389);
		$c = @ldap_connect(LDAP_HOST, $port);
		if(!$c){ self::$lastError = 'ldap_connect'; return false; }
		ldap_set_option($c, LDAP_OPT_PROTOCOL_VERSION, 3);
		ldap_set_option($c, LDAP_OPT_REFERRALS, 0);
		ldap_set_option($c, LDAP_OPT_NETWORK_TIMEOUT, 5);
		$user = defined('LDAP_USER') ? LDAP_USER : null;
		$pass = defined('LDAP_PASS') ? LDAP_PASS : null;
		if(!@ldap_bind($c, $user, $pass)){ self::$lastError = ldap_error($c); return false; }

		$base = defined('LDAP_BASE') ? LDAP_BASE : '';
		$short = self::shortLogin($login);
		$r = @ldap_search($c, $base, '(&(objectCategory=person)(objectClass=user)(sAMAccountName='.ldap_escape($short, '', LDAP_ESCAPE_FILTER).'))', array('distinguishedName'));
		$e = $r ? ldap_get_entries($c, $r) : array('count'=>0);
		if(!$e['count']){ self::$lastError = $r ? 'user not found' : ldap_error($c); return $r ? array() : false; }
		$dn = $e[0]['distinguishedname'][0];

		// 1.2.840.113556.1.4.1941 - рекурсивне членство (вкладені групи)
		$r = @ldap_search($c, $base, '(&(objectClass=group)(member:1.2.840.113556.1.4.1941:='.ldap_escape($dn, '', LDAP_ESCAPE_FILTER).'))', array('cn', 'samaccountname'));
		if(!$r){ self::$lastError = ldap_error($c); return false; }
		$groups = array();
		$e = ldap_get_entries($c, $r);
		for($i = 0; $i < $e['count']; $i++){
			if(isset($e[$i]['cn'][0]))
				$groups[] = mb_strtolower($e[$i]['cn'][0]);
			if(isset($e[$i]['samaccountname'][0]))
				$groups[] = mb_strtolower($e[$i]['samaccountname'][0]);
		}
		@ldap_unbind($c);
		return array_values(array_unique($groups));
	}
}
