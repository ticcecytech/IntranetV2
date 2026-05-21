<?php

namespace App\Controller;

use App\Methods\GetApplicationsByProfileMethod;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    private $applicationsByProfile;
    private $applicationsAvailable;
    private $modulesAvailable;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile)
    {
        $this->applicationsByProfile = $applicationsByProfile;
    }

    public function setPermissions ()
    {
        $this->applicationsAvailable = $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->modulesAvailable = $this->applicationsByProfile->getAllModulesAvailableForUser($this->applicationsAvailable);
    }

    /**
     * @Route("/dashboard", name="app_dashboard")
     */
    public function index(): Response
    {
        try {
            if ($this->getUser()->isVerified()) {
                $this->setPermissions();
                if ($this->applicationsByProfile->getApplicationPermission("Dashboard")) {
                    return $this->render('dashboard/index.html.twig', [
                        'currentUser' => $this->getUser(),
                    ]);
                } else {
                    return $this->render('exceptions/without_permission.html.twig', []);
                }
            } else {
                return $this->render('exceptions/not_verified.html.twig', []);
            }

        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
}
