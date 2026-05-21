<?php

namespace App\Controller;

use App\Entity\Profile;
use App\Form\PermissionType;
use App\Form\ProfileType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ProfileRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/permissions")
 */
class PermissionsController extends AbstractController
{
    private GetApplicationsByProfileMethod $applicationsByProfile;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile)
    {
        $this->applicationsByProfile = $applicationsByProfile;
    }

    public function setPermissions ()
    {
        $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->applicationsByProfile->getAllModulesAvailableForUser();
    }

    /**
     * @Route("/", name="app_permissions_index", methods={"GET"})
     */
    public function index(ProfileRepository $profileRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permisos")) {
                return $this->render('permissions/index.html.twig', [
                    'profiles' => $profileRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }

    }

    /**
     * @Route("/{id}/edit", name="app_permissions_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Profile $profile, ProfileRepository $profileRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permisos Editar")) {
                $form = $this->createForm(PermissionType::class, $profile);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $profileRepository->add($profile, true);

                    return $this->redirectToRoute('app_permissions_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('permissions/edit.html.twig', [
                    'profile' => $profile,
                    'form' => $form,
                ]);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
}
