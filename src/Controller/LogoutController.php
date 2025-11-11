<?php

// Logout feature disabled. The routes and template for logout were removed
// to simplify the application. This file remains to avoid accidental
// autoloading/class-not-found issues in environments that expect the
// controller file to exist. Do NOT add routes here.

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class LogoutController extends AbstractController
{
    // Intentionally left empty. Logout functionality removed.
}

