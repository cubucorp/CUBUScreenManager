<?php
/**
 * Copyright (C) 2021 CUBU Signage Ltd
 *
 * CUBU - Digital Signage - http://www.CUBU.org.uk
 *
 * This file is part of CUBU.
 *
 * CUBU is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * CUBU is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with CUBU.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace CUBU\Helper;

use Slim\Http\ServerRequest as Request;
use CUBU\Entity\User;
use CUBU\Service\LogServiceInterface;

trait LogoutTrait
{
    public function completeLogoutFlow(User $user, Session $session, LogServiceInterface $log, Request $request)
    {
        $user->touch();
        $session->setIsExpired(1);

        $log->audit('User', $user->userId, 'User logout', [
            'UserAgent' => $request->getHeader('User-Agent')
        ]);

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        // Commit immediately - don't leave it to request shutdown, where a request already
        // mid-flight for this session id could still overwrite the row with its own pre-logout
        // in-memory state. See Session::persist().
        $session->persist();
    }
}
