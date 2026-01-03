<?php


class Auth
{
    protected static $role;
    protected static $initialized = false;

    public static function boot()
    {

        if (!self::$initialized) {
            self::$role = $_SESSION['role'] ?? null;
            self::$initialized = true;
        }
    }


    public static function handle()
    {
        self::boot();
        return Session::get('role') ?? false;
    }

    public static function id()
    {
        self::boot();
        return Session::get('id') ?? false;
    }

    public static function admin()
    {
        self::boot();
        return self::$role === 'admin';
    }

    public static function super_admin()
    {
        self::boot();
        return self::$role === 'super_admin';
    }

    public static function login($email, $password)
    {
        $builder = new QueryBuilder('users', 'u');

        $user = $builder->select('users', 'u')
            ->where('email', '=', $email)
            ->andWhere('password', '=', trim($password))
            ->get();

        Session::put('role', $user['role'] ?? null);
        Session::put('name', $user['name'] ?? null);
        Session::put('id', $user['id'] ?? null);

        return $user ? true : false;
    }

    public static function isAllowed(array $permissions = [])
    {
        $data = (new QueryBuilder('permissions', 'p'))->select('permissions', 'p', 'create_p,read_p,update_p,delete_p')
            ->where('user_id', '=', self::id() ?? 0)
            ->limit(1)
            ->get();
            
        if(!$data){
            return false;
        }

        foreach ($permissions as $permission) {
            if (! in_array($permission, ['create_p', 'read_p', 'update_p', 'delete_p'])) { 
                throw new InvalidArgumentException("Invalid permission. {$permission}");
            }

            if ($data) {
                if (!$data[$permission] == 'on') {
                    return false;
                }
            }
        }

        return true;
    }
}
