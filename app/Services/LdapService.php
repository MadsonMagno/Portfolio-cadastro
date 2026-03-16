<?php

namespace App\Services;

use Adldap\Laravel\Facades\Adldap;
use Illuminate\Support\Str;

class LdapService
{
    public function authenticate($username, $password)
    {

        return Adldap::auth()->attempt($username, $password);
    }

    public function search($email)
    {

        //$email = 'sueliane.silva@hospitaldaher.com.br';


        $baseTI = 'OU=Usuarios,OU=Hospital Daher Lago Sul (PRD),DC=hdls,DC=home';


        $users =  Adldap::search()->users()->in($baseTI)->where('UserPrincipalName', '=', $email)->get();



        //dd($users);

        if ($users->count() > 0) {
            // Iterar sobre os resultados da pesquisa
            foreach ($users as $user) {
                // Acessar os atributos do usuário
                $name = $user->getCommonName();
                $principal = $user->getUserPrincipalName();

                if(Str::lower($email) == Str::lower($principal)){
                    //dd($user);
                    return $user;
                }
            }
        } else {
            return false;
        }



    }
}
