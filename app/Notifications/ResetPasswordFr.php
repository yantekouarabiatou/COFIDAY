<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

/**
 * Mail de réinitialisation avec un sujet en français : le sujet anglais par
 * défaut ("Reset Password Notification") est filtré par l'antispam OVH.
 */
class ResetPasswordFr extends ResetPassword
{
    protected function buildMailMessage($url)
    {
        return parent::buildMailMessage($url)
            ->subject('Réinitialisation de votre mot de passe COFIDAY');
    }
}
